<?php
/**
 * 认证中间件
 * 处理 JWT token 验证和用户认证
 */

class Auth
{
    private static $secretKey = 'your-secret-key-change-in-production';

    /**
     * 生成 JWT Token
     */
    public static function generateToken($userId, $username, $isAdmin = false): string
    {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode([
            'user_id' => $userId,
            'username' => $username,
            'is_admin' => $isAdmin,
            'exp' => time() + (7 * 24 * 60 * 60) // 7天过期
        ]);

        $base64UrlHeader = self::base64UrlEncode($header);
        $base64UrlPayload = self::base64UrlEncode($payload);
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::$secretKey, true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    /**
     * 验证 JWT Token
     */
    public static function verifyToken($token)
    {
        if (!$token) {
            return null;
        }

        $tokenParts = explode('.', $token);
        if (count($tokenParts) !== 3) {
            return null;
        }

        $header = base64_decode($tokenParts[0]);
        $payload = base64_decode($tokenParts[1]);
        $signatureProvided = $tokenParts[2];

        $base64UrlHeader = self::base64UrlEncode($header);
        $base64UrlPayload = self::base64UrlEncode($payload);
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::$secretKey, true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        if ($base64UrlSignature !== $signatureProvided) {
            return null;
        }

        $data = json_decode($payload, true);

        // 检查是否过期
        if (isset($data['exp']) && $data['exp'] < time()) {
            return null;
        }

        return $data;
    }

    /**
     * 从请求头获取当前用户信息
     */
    public static function getCurrentUser()
    {
        $headers = getallheaders();
        $token = null;

        if (isset($headers['Authorization'])) {
            $authHeader = $headers['Authorization'];
            if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
                $token = $matches[1];
            }
        }

        return self::verifyToken($token);
    }

    /**
     * 要求用户已登录
     */
    public static function requireAuth()
    {
        $user = self::getCurrentUser();
        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => '未授权，请先登录']);
            exit;
        }
        return $user;
    }

    /**
     * 要求管理员权限
     */
    public static function requireAdmin()
    {
        $user = self::requireAuth();
        if (!$user['is_admin']) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => '需要管理员权限']);
            exit;
        }
        return $user;
    }

    private static function base64UrlEncode($data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
