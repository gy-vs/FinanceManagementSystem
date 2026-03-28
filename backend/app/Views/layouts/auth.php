<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? '登录' ?> - TFS 财务管理系统</title>
    
    <!-- DNS 预解析 + 预连接 -->
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- 本地样式 -->
    <link rel="stylesheet" href="/assets/css/app.css">
    
    <!-- 系统字体栈 -->
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "PingFang SC", "Hiragino Sans GB", "Microsoft YaHei", "Helvetica Neue", Helvetica, Arial, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen font-sans antialiased">
    <?= $content ?? '' ?>
</body>
</html>
