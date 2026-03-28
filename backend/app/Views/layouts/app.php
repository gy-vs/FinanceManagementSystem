<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? '培训机构财务管理系统' ?> - TFS</title>
    
    <!-- DNS 预解析 + 预连接（加速 CDN 资源加载） -->
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    
    <!-- Tailwind CSS（保持运行时编译以支持所有工具类） -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            },
            // 禁用不需要的变体，减少编译量
            corePlugins: {
                preflight: true,
            }
        }
    </script>
    
    <!-- 本地样式 -->
    <link rel="stylesheet" href="/assets/css/app.css">
    
    <!-- Alpine.js - 本地版本（避免 CDN 延迟） -->
    <script defer src="/assets/js/alpine.min.js"></script>
    
    <!-- 系统字体栈（替代 Google Fonts，无需网络请求） -->
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "PingFang SC", "Hiragino Sans GB", "Microsoft YaHei", "Helvetica Neue", Helvetica, Arial, sans-serif;
        }
    </style>
</head>
<body class="bg-slate-100 font-sans antialiased">
    <div class="flex min-h-screen" x-data="{ sidebarOpen: true }">
        <!-- 侧边栏 -->
        <?php include __DIR__ . '/../components/sidebar.php'; ?>
        
        <!-- 主内容区 -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- 顶部导航 -->
            <?php include __DIR__ . '/../components/header.php'; ?>
            
            <!-- 页面内容 -->
            <main class="flex-1 p-6 overflow-auto">
                <div class="max-w-7xl mx-auto">
                    <?= $content ?? '' ?>
                </div>
            </main>
        </div>
    </div>
    
    <!-- 确认弹窗组件 -->
    <?php include __DIR__ . '/../components/confirm-modal.php'; ?>

    <!-- Toast 通知 -->
    <?php if (isset($_SESSION['flash_message'])): ?>
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
         x-transition class="fixed bottom-4 right-4 z-50">
        <div class="px-4 py-3 rounded-lg shadow-lg <?= $_SESSION['flash_type'] === 'success' ? 'bg-emerald-500' : 'bg-red-500' ?> text-white">
            <?= $_SESSION['flash_message'] ?>
        </div>
    </div>
    <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); endif; ?>
</body>
</html>
