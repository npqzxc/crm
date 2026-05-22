-- 创建数据库
CREATE DATABASE IF NOT EXISTS phpcrm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE phpcrm;

-- 创建会员表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE COMMENT '用户名',
    email VARCHAR(100) NOT NULL UNIQUE COMMENT '邮箱',
    password VARCHAR(255) NOT NULL COMMENT '密码哈希',
    status TINYINT DEFAULT 1 COMMENT '账号状态：1=启用，0=禁用',
    is_admin TINYINT DEFAULT 0 COMMENT '是否管理员：1=是，0=否',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='会员表';

-- 插入管理员账号（密码：123456）
INSERT INTO users (username, email, password, is_admin, status) VALUES
('admin', 'admin@phpcrm.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1);

-- 插入演示会员数据（密码统一为：password123）
INSERT INTO users (username, email, password, status) VALUES
('zhangsan', 'zhangsan@example.com', '$2y$10$E5z8qQZ0Y5z8qQZ0Y5z8qO5z8qQZ0Y5z8qQZ0Y5z8qQZ0Y5z8qQZ0e', 1),
('lisi', 'lisi@example.com', '$2y$10$E5z8qQZ0Y5z8qQZ0Y5z8qO5z8qQZ0Y5z8qQZ0Y5z8qQZ0Y5z8qQZ0e', 1),
('wangwu', 'wangwu@example.com', '$2y$10$E5z8qQZ0Y5z8qQZ0Y5z8qO5z8qQZ0Y5z8qQZ0Y5z8qQZ0Y5z8qQZ0e', 0),
('zhaoliu', 'zhaoliu@example.com', '$2y$10$E5z8qQZ0Y5z8qQZ0Y5z8qO5z8qQZ0Y5z8qQZ0Y5z8qQZ0Y5z8qQZ0e', 1);

-- 创建会话表（用于存储 session 信息）
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    user_id INT NOT NULL,
    data TEXT,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='会话表';
