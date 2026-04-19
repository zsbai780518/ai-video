# AI 视频生成后端服务

基于 lump PHP 轻量框架的后端服务，负责用户管理、任务调度、happyhorse 模型接口对接。

## 目录结构

```
backend/
├── app/
│   ├── controller/     # 控制器
│   ├── model/         # 数据模型
│   ├── service/       # 业务逻辑
│   └── middleware/    # 中间件
├── config/            # 配置文件
├── public/            # 入口文件
└── runtime/           # 运行时目录
```

## 快速开始

### 环境要求

- PHP 7.4+
- MySQL 5.7+
- Redis 5.0+
- Composer

### 安装

```bash
cd backend
composer install
cp .env.example .env
# 修改 .env 配置数据库和 Redis
php public/index.php
```

## API 接口

### 视频生成

```
POST /api/v1/video/generate
Content-Type: application/json

{
  "type": "text|image|template",
  "content": "文本内容或图片 URL 数组",
  "duration": 10,
  "style": "写实",
  "resolution": "1080P"
}

Response:
{
  "code": 200,
  "msg": "success",
  "data": {
    "task_id": "xxx",
    "status": "processing",
    "progress": 0,
    "video_url": null
  }
}
```

### 任务查询

```
GET /api/v1/video/task/{task_id}

Response:
{
  "code": 200,
  "data": {
    "task_id": "xxx",
    "status": "completed",
    "progress": 100,
    "video_url": "https://..."
  }
}
```

### 用户登录

```
POST /api/v1/user/login
{
  "phone": "13800138000",
  "code": "123456"
}
```

## 配置说明

### 数据库配置 (.env)

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_video
DB_USERNAME=root
DB_PASSWORD=
```

### Redis 配置

```env
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_PASSWORD=
```

### happyhorse 模型配置

```env
HAPPYHORSE_API_URL=http://localhost:8080
HAPPYHORSE_API_KEY=your_api_key
```

## 部署

### Docker 部署

```bash
docker-compose up -d
```

### 生产环境

1. 配置 Nginx/Apache
2. 设置 HTTPS
3. 配置负载均衡（可选）
4. 配置对象存储（OSS/COS）

## 许可证

MIT License
