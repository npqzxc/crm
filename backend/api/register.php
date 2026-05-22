<?php
/**
 * 用户注册 API
 * POST /api/register.php
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '仅支持 POST 请求']);
    exit;
}

// 获取 JSON 输入
$input = json_decode(file_get_contents('php://input'), true);

// 数据验证
$username = trim($input['username'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
$confirmPassword = $input['confirmPassword'] ?? '';

$errors = [];

if (empty($username)) {
    $errors[] = '用户名不能为空';
} elseif (strlen($username) < 3 || strlen($username) > 20) {
    $errors[] = '用户名长度必须在 3-20 个字符之间';
} elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    $errors[] = '用户名只能包含字母、数字和下划线';
}

if (empty($email)) {
    $errors[] = '邮箱不能为空';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = '邮箱格式不正确';
}

if (empty($password)) {
    $errors[] = '密码不能为空';
} elseif (strlen($password) < 6) {
    $errors[] = '密码长度至少 6 个字符';
}

if ($password !== $confirmPassword) {
    $errors[] = '两次输入的密码不一致';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => implode('；', $errors)]);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();

    // 检查用户名是否已存在
    $stmt = $db->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => '用户名已被注册']);
        exit;
    }

    // 检查邮箱是否已存在
    $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => '邮箱已被注册']);
        exit;
    }

    // 密码加密
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // 插入新用户
    $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
    $stmt->execute([$username, $email, $hashedPassword]);

    echo json_encode([
        'success' => true,
        'message' => '注册成功！请登录'
    ]);

} catch (PDOException $e) {
    error_log("Register error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '注册失败，请稍后重试']);
}
