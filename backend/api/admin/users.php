<?php
/**
 * 管理员 API
 * GET /api/admin/users.php - 获取会员列表
 * PUT /api/admin/users.php - 更新会员状态（启用/禁用）
 * DELETE /api/admin/users.php - 删除会员
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

// 验证管理员权限
$currentUser = Auth::requireAdmin();

try {
    $db = Database::getInstance()->getConnection();

    // GET - 获取会员列表
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $pageSize = isset($_GET['pageSize']) ? min(100, max(1, intval($_GET['pageSize']))) : 10;
        $offset = ($page - 1) * $pageSize;

        // 获取总数
        $stmt = $db->query('SELECT COUNT(*) as total FROM users WHERE is_admin = 0');
        $totalResult = $stmt->fetch();
        $total = $totalResult['total'];

        // 获取会员列表
        $stmt = $db->prepare('
            SELECT id, username, email, status, created_at, updated_at 
            FROM users 
            WHERE is_admin = 0 
            ORDER BY created_at DESC 
            LIMIT ? OFFSET ?
        ');
        $stmt->bindValue(1, $pageSize, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $users = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => [
                'users' => $users,
                'pagination' => [
                    'total' => (int) $total,
                    'page' => $page,
                    'pageSize' => $pageSize,
                    'totalPages' => ceil($total / $pageSize)
                ]
            ]
        ]);
        exit;
    }

    // PUT - 更新会员状态
    if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        $input = json_decode(file_get_contents('php://input'), true);
        $userId = intval($input['userId'] ?? 0);
        $status = intval($input['status'] ?? 1);

        if ($userId <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => '无效的用户 ID']);
            exit;
        }

        // 不能修改管理员账号
        $stmt = $db->prepare('SELECT is_admin FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => '用户不存在']);
            exit;
        }

        if ($user['is_admin']) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '不能修改管理员账号']);
            exit;
        }

        $stmt = $db->prepare('UPDATE users SET status = ? WHERE id = ?');
        $stmt->execute([$status, $userId]);

        echo json_encode([
            'success' => true,
            'message' => $status == 1 ? '账号已启用' : '账号已禁用'
        ]);
        exit;
    }

    // DELETE - 删除会员
    if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        $userId = intval($_GET['userId'] ?? 0);

        if ($userId <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => '无效的用户 ID']);
            exit;
        }

        // 不能删除管理员账号
        $stmt = $db->prepare('SELECT is_admin FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => '用户不存在']);
            exit;
        }

        if ($user['is_admin']) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '不能删除管理员账号']);
            exit;
        }

        $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$userId]);

        echo json_encode([
            'success' => true,
            'message' => '会员已删除'
        ]);
        exit;
    }

    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '不支持的请求方法']);

} catch (PDOException $e) {
    error_log("Admin API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '操作失败，请稍后重试']);
}
