<?php $title = '登录'; ob_start(); ?>

<div class="min-h-screen flex">
    <!-- 左侧品牌区 -->
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 relative overflow-hidden">
        <!-- 装饰背景 -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-20 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-20 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl"></div>
        </div>
        
        <!-- 内容 -->
        <div class="relative z-10 flex flex-col justify-center px-16">
            <!-- Logo -->
            <div class="flex items-center gap-4 mb-12">
                <div class="w-14 h-14 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-white">TFS</h1>
                    <p class="text-blue-200 text-sm">培训机构财务管理系统</p>
                </div>
            </div>
            
            <!-- 标语 -->
            <h2 class="text-4xl font-bold text-white leading-tight mb-6">
                高效管理<br>
                <span class="text-blue-200">财务无忧</span>
            </h2>
            <p class="text-blue-100 text-lg max-w-md leading-relaxed">
                一站式培训机构财务解决方案，涵盖学员收费、支出管理、工资核算、财务报表等核心功能。
            </p>
            
            <!-- 特性列表 -->
            <div class="mt-12 space-y-4">
                <div class="flex items-center gap-3 text-blue-100">
                    <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <span>学员收费管理与统计</span>
                </div>
                <div class="flex items-center gap-3 text-blue-100">
                    <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <span>排班与课时自动统计</span>
                </div>
                <div class="flex items-center gap-3 text-blue-100">
                    <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <span>智能工资核算系统</span>
                </div>
                <div class="flex items-center gap-3 text-blue-100">
                    <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <span>多维度财务报表分析</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 右侧登录表单 -->
    <div class="flex-1 flex items-center justify-center p-8 bg-slate-50">
        <div class="w-full max-w-md">
            <!-- 移动端 Logo -->
            <div class="lg:hidden text-center mb-8">
                <div class="inline-flex items-center gap-3">
                    <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-slate-900">TFS</span>
                </div>
            </div>
            
            <!-- 登录卡片 -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-8">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">欢迎回来</h2>
                    <p class="text-slate-500 mt-2">请登录您的账户</p>
                </div>
                
                <!-- 错误提示 -->
                <?php if (isset($error)): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center gap-2 text-red-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                        <span class="text-sm font-medium"><?= htmlspecialchars($error) ?></span>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- 登录表单 -->
                <form method="POST" action="/login" class="space-y-5">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">用户名</label>
                        <div class="relative">
                            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <input type="text" name="username" required autocomplete="username"
                                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                                   class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow"
                                   placeholder="请输入用户名">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">密码</label>
                        <div class="relative">
                            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <input type="password" name="password" required autocomplete="current-password"
                                   class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow"
                                   placeholder="请输入密码">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-blue-500 focus:ring-blue-500">
                            <span class="text-sm text-slate-600">记住我</span>
                        </label>
                    </div>
                    
                    <button type="submit" 
                            class="w-full py-2.5 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors duration-200 cursor-pointer">
                        登 录
                    </button>
                </form>
                
            </div>
            
            <!-- 底部版权 -->
            <p class="text-center text-sm text-slate-400 mt-8">
                © 2026 TFS 财务管理系统. All rights reserved.
            </p>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/auth.php'; ?>
