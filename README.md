# PHP CRM - 会员注册管理系统

现代化的全栈会员管理系统，基于 Vue 3 + Tailwind CSS + PHP 8.2 + MySQL 8.0 构建，100% 容器化部署。

## 🛠 技术栈

- **Frontend**: Vue 3 + Vite + Tailwind CSS + Element Plus
- **Backend**: PHP 8.2 + PDO + Apache
- **Database**: MySQL 8.0
- **DevOps**: Docker + Docker Compose

## ✨ 功能特性

### 用户端功能
- ✅ 会员注册（用户名、邮箱、密码校验）
- ✅ 会员登录（支持用户名或邮箱登录）
- ✅ 个人资料管理（修改邮箱、密码）
- ✅ JWT Token 认证
- ✅ 密码加密存储（password_hash）

### 管理端功能
- ✅ 会员列表查看（分页）
- ✅ 启用/禁用账号
- ✅ 删除会员
- ✅ 统计数据展示

### 安全特性
- ✅ SQL 注入防护（PDO 预处理）
- ✅ XSS 防护
- ✅ JWT 令牌认证
- ✅ 路由权限守卫
- ✅ 密码强度验证

## 🚀 启动指南

### 前置要求
- Docker Desktop 已安装并运行

### 一键启动
```bash
# 在项目根目录执行
docker compose up --build
```

等待容器启动完成（首次启动需要几分钟）...

## 🔗 服务地址

| 服务 | 地址 | 说明 |
|------|------|------|
| **前端** | http://localhost:3000 | Vue 3 + Tailwind CSS |
| **后端 API** | http://localhost:8080/api | PHP REST API |
| **数据库** | localhost:3306 | MySQL 8.0 |

## 🧪 测试账号

### 管理员账号
- 用户名：`admin`
- 密码：`123456`

### 演示会员账号
- 用户名：`zhangsan` / 邮箱：`zhangsan@example.com`
- 密码：`password123`

## 📁 项目结构

```
phpcrm/
├── backend/                # PHP 后端
│   ├── api/               # REST API 接口
│   │   ├── login.php      # 登录接口
│   │   ├── register.php   # 注册接口
│   │   ├── profile.php    # 个人资料接口
│   │   └── admin/         # 管理员接口
│   │       └── users.php  # 会员管理接口
│   ├── config/            # 配置文件
│   │   └── database.php   # 数据库连接
│   ├── middleware/        # 中间件
│   │   └── auth.php       # JWT 认证中间件
│   └── Dockerfile         # 后端镜像
├── frontend/              # Vue 前端
│   ├── src/
│   │   ├── views/         # 页面组件
│   │   │   ├── Home.vue   # 首页
│   │   │   ├── Login.vue  # 登录页
│   │   │   ├── Register.vue # 注册页
│   │   │   ├── Profile.vue  # 个人中心
│   │   │   └── Admin.vue    # 后台管理
│   │   ├── router/        # 路由配置
│   │   ├── utils/         # 工具类
│   │   └── main.js        # 入口文件
│   ├── Dockerfile         # 前端镜像
│   └── nginx.conf         # Nginx 配置
├── database/              # 数据库
│   └── init.sql          # 初始化 SQL
└── docker-compose.yml    # Docker 编排配置
```

## 📊 数据库表结构

### users 表（会员表）
| 字段 | 类型 | 说明 |
|------|------|------|
| id | INT | 主键 |
| username | VARCHAR(50) | 用户名（唯一） |
| email | VARCHAR(100) | 邮箱（唯一） |
| password | VARCHAR(255) | 密码哈希 |
| status | TINYINT | 状态（1=启用，0=禁用） |
| is_admin | TINYINT | 是否管理员 |
| created_at | TIMESTAMP | 创建时间 |
| updated_at | TIMESTAMP | 更新时间 |

## 🎨 界面预览

- **现代化设计**：玻璃态卡片、渐变按钮、流畅动画
- **响应式布局**：完美适配桌面端和移动端
- **优雅交互**：Hover 效果、加载状态、Toast 提示

## 🔧 开发说明

### 后端 API 规范
- 使用 RESTful API 设计
- 统一 JSON 响应格式
- 完善的错误处理
- CORS 跨域支持

### 前端开发规范
- Vue 3 Composition API
- Tailwind CSS 工具类优先
- Element Plus 组件库
- Axios 统一请求处理

## 📝 文件说明

### 核心文件

| 文件 | 作用 |
|------|------|
| `backend/config/database.php` | 数据库连接单例类（PDO） |
| `backend/middleware/auth.php` | JWT 认证中间件 |
| `backend/api/register.php` | 用户注册接口 |
| `backend/api/login.php` | 用户登录接口 |
| `backend/api/profile.php` | 个人资料接口 |
| `backend/api/admin/users.php` | 会员管理接口 |
| `frontend/src/utils/api.js` | Axios 请求封装 |
| `frontend/src/router/index.js` | Vue Router 配置 |
| `database/init.sql` | 数据库初始化脚本 |

## 🐳 Docker 配置说明

### 镜像源
- **Docker 镜像**：官方 Docker Hub
- **npm 依赖**：淘宝镜像源（https://registry.npmmirror.com）

### 服务依赖
1. **db** → MySQL 8.0（健康检查）
2. **backend** → 依赖 db 启动
3. **frontend** → 依赖 backend 启动

## 🛡️ 安全措施

1. **SQL 注入防护**：使用 PDO 预处理语句
2. **密码加密**：password_hash + password_verify
3. **JWT 认证**：无状态令牌认证
4. **输入验证**：前后端双重验证
5. **HTTPS 支持**：生产环境建议启用

## 📞 技术支持

如有问题，请查看：
- [Docker 官方文档](https://docs.docker.com/)
- [Vue 3 文档](https://vuejs.org/)
- [PHP 官方文档](https://www.php.net/)

---

**开发时间**: 2026-01  
**版本**: 1.0.0  
**许可证**: MIT