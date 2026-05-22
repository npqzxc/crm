<?php
/**
 * 用户登录 API
 * POST /api/login.php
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

$identifier = trim($input['identifier'] ?? ''); // 用户名或邮箱
$password = $input['password'] ?? '';

if (empty($identifier) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '用户名/邮箱和密码不能为空']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();

    // 查询用户（支持用户名或邮箱登录）
    $stmt = $db->prepare('SELECT id, username, email, password, status, is_admin FROM users WHERE username = ? OR email = ?');
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if (!$user) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => '用户名/邮箱或密码错误']);
        exit;
    }

    // 验证密码
    if (!password_verify($password, $user['password'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => '用户名/邮箱或密码错误']);
        exit;
    }

    // 检查账号状态
    if ($user['status'] == 0) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => '账号已被禁用，请联系管理员']);
        exit;
    }

    // 生成 JWT Token
    $token = Auth::generateToken($user['id'], $user['username'], (bool) $user['is_admin']);

    echo json_encode([
        'success' => true,
        'message' => '登录成功',
        'data' => [
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'is_admin' => (bool) $user['is_admin']
            ]
        ]
    ]);

} catch (PDOException $e) {
    error_log("Login error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '登录失败，请稍后重试']);
}
