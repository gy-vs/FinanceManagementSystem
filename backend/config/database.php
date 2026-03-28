<?php
/**
 * 数据库配置文件
 */

return [
    'host'     => getenv('DB_HOST') ?: 'localhost',
    'port'     => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_DATABASE') ?: 'tfs_db',
    'username' => getenv('DB_USERNAME') ?: 'tfs_user',
    'password' => getenv('DB_PASSWORD') ?: 'tfs_password',
    'charset'  => 'utf8mb4',
    'collation'=> 'utf8mb4_unicode_ci',
];
