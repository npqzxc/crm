<?php
/**
 * 个人资料 API
 * GET /api/profile.php - 获取个人信息
 * PUT /api/profile.php - 更新个人信息
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth.php';

// 验证登录
$currentUser = Auth::requireAuth();
$userId = $currentUser['user_id'];

try {
    $db = Database::getInstance()->getConnection();

    // GET - 获取个人信息
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $db->prepare('SELECT id, username, email, created_at, updated_at FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => '用户不存在']);
            exit;
        }

        echo json_encode([
            'success' => true,
            'data' => $user
        ]);
        exit;
    }

    // PUT - 更新个人信息
    if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        $input = json_decode(file_get_contents('php://input'), true);

        $email = trim($input['email'] ?? '');
        $newPassword = $input['newPassword'] ?? '';
        $currentPassword = $input['currentPassword'] ?? '';

        $errors = [];

        // 验证邮箱
        if (empty($email)) {
            $errors[] = '邮箱不能为空';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = '邮箱格式不正确';
        }

        // 如果要修改密码，需要验证当前密码
        if (!empty($newPassword)) {
            if (empty($currentPassword)) {
                $errors[] = '请输入当前密码';
            } elseif (strlen($newPassword) < 6) {
                $errors[] = '新密码长度至少 6 个字符';
            }
        }

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => implode('；', $errors)]);
            exit;
        }

        // 获取当前用户信息
        $stmt = $db->prepare('SELECT password, email FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        // 检查邮箱是否被其他用户占用
        if ($email !== $user['email']) {
            $stmt = $db->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $stmt->execute([$email, $userId]);
            if ($stmt->fetch()) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => '邮箱已被其他用户使用']);
                exit;
            }
        }

        // 如果修改密码，验证当前密码
        if (!empty($newPassword)) {
            if (!password_verify($currentPassword, $user['password'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => '当前密码错误']);
                exit;
            }

            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $stmt = $db->prepare('UPDATE users SET email = ?, password = ? WHERE id = ?');
            $stmt->execute([$email, $hashedPassword, $userId]);
        } else {
            $stmt = $db->prepare('UPDATE users SET email = ? WHERE id = ?');
            $stmt->execute([$email, $userId]);
        }

        echo json_encode([
            'success' => true,
            'message' => '个人资料更新成功'
        ]);
        exit;
    }

    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '不支持的请求方法']);

} catch (PDOException $e) {
    error_log("Profile error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '操作失败，请稍后重试']);
}
