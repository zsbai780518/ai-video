<?php
/**
 * AI 视频生成后端 - 入口文件
 */

// 加载 Composer
require __DIR__ . '/../vendor/autoload.php';

// 加载环境变量
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $env = parse_ini_file($envFile);
    foreach ($env as $key => $value) {
        putenv("$key=$value");
    }
}

// 简单路由
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// API 路由
$routes = [
    'POST' => [
        '/api/v1/video/generate' => 'VideoController@generate',
        '/api/v1/user/login' => 'UserController@login',
        '/api/v1/user/register' => 'UserController@register',
    ],
    'GET' => [
        '/api/v1/video/task/{id}' => 'VideoController@getTask',
        '/api/v1/user/profile' => 'UserController@profile',
        '/api/v1/templates' => 'TemplateController@index',
    ]
];

// 处理请求
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($method === 'OPTIONS') {
    exit;
}

$response = [
    'code' => 200,
    'msg' => 'success',
    'data' => [
        'message' => 'AI Video Backend API',
        'version' => '1.0.0',
        'endpoints' => [
            'POST /api/v1/video/generate' => '生成视频',
            'GET /api/v1/video/task/{id}' => '查询任务状态',
            'POST /api/v1/user/login' => '用户登录',
            'GET /api/v1/templates' => '获取模板列表'
        ]
    ]
];

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
