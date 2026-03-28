<?php
/**
 * 培训机构财务管理系统 - 入口文件
 * TFS (Training Finance System)
 */

declare(strict_types=1);

// 启动会话
session_start();

// 设置时区
date_default_timezone_set('Asia/Shanghai');

// 自动加载
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// 引入路由配置
$router = new App\Core\Router();

// 注册路由
require __DIR__ . '/../routes/web.php';

// 分发请求
$router->dispatch();
