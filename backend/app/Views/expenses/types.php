<?php 
$title = '支出类型管理';
$breadcrumb = ['财务管理', '支出管理', '支出类型'];
ob_start(); 
?>

<div class="flex items-center gap-4 mb-6">
    <a href="/expenses" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold text-slate-900">支出类型管理</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">添加支出类型</h3>
        <form method="POST" action="/expenses/types/store" class="space-y-4">
            <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">类型名称 <span class="text-red-500">*</span></label>
                <input type="text" name="name" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">描述</label>
                <input type="text" name="description" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <button type="submit" class="w-full px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer">添加</button>
        </form>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">已有类型</h3>
        <div class="space-y-3">
            <?php foreach ($types as $t): ?>
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                <div>
                    <p class="font-medium text-slate-900"><?= htmlspecialchars($t['name']) ?></p>
                    <p class="text-sm text-slate-500"><?= htmlspecialchars($t['description'] ?: '无描述') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
