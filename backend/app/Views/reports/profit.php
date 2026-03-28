<?php 
$title = '利润分析';
$breadcrumb = ['报表中心', '利润分析'];
ob_start(); 
?>

<div class="flex items-center gap-4 mb-6">
    <a href="/reports" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold text-slate-900">利润分析</h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row gap-4">
        <input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>" class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <input type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>" class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">查询</button>
    </form>
</div>

<!-- 核心指标 -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">总收入</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1">¥<?= number_format($totalIncome, 0) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">总成本</p>
        <p class="text-2xl font-bold text-red-600 mt-1">¥<?= number_format($totalCost, 0) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">净利润</p>
        <p class="text-2xl font-bold <?= $profit >= 0 ? 'text-blue-600' : 'text-red-600' ?> mt-1">
            <?= $profit >= 0 ? '+' : '' ?>¥<?= number_format($profit, 0) ?>
        </p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">利润率</p>
        <p class="text-2xl font-bold <?= $profitRate >= 0 ? 'text-blue-600' : 'text-red-600' ?> mt-1">
            <?= number_format($profitRate, 1) ?>%
        </p>
    </div>
</div>

<!-- 详细分析 -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-6">收支构成</h3>
    
    <div class="space-y-6">
        <!-- 收入 -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-700">收入</span>
                <span class="text-emerald-600 font-semibold">¥<?= number_format($totalIncome, 0) ?></span>
            </div>
            <div class="h-4 bg-emerald-100 rounded-full overflow-hidden">
                <div class="h-full bg-emerald-500 rounded-full" style="width: 100%"></div>
            </div>
        </div>
        
        <!-- 日常支出 -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-700">日常支出</span>
                <span class="text-red-600 font-semibold">¥<?= number_format($totalExpense, 0) ?></span>
            </div>
            <div class="h-4 bg-red-100 rounded-full overflow-hidden">
                <div class="h-full bg-red-500 rounded-full" style="width: <?= $totalIncome > 0 ? min($totalExpense / $totalIncome * 100, 100) : 0 ?>%"></div>
            </div>
        </div>
        
        <!-- 工资支出 -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-700">工资支出</span>
                <span class="text-amber-600 font-semibold">¥<?= number_format($totalSalary, 0) ?></span>
            </div>
            <div class="h-4 bg-amber-100 rounded-full overflow-hidden">
                <div class="h-full bg-amber-500 rounded-full" style="width: <?= $totalIncome > 0 ? min($totalSalary / $totalIncome * 100, 100) : 0 ?>%"></div>
            </div>
        </div>
        
        <!-- 净利润 -->
        <div class="pt-4 border-t border-slate-200">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-700">净利润</span>
                <span class="<?= $profit >= 0 ? 'text-blue-600' : 'text-red-600' ?> font-semibold">
                    <?= $profit >= 0 ? '+' : '' ?>¥<?= number_format($profit, 0) ?>
                </span>
            </div>
            <div class="h-4 bg-blue-100 rounded-full overflow-hidden">
                <div class="h-full <?= $profit >= 0 ? 'bg-blue-500' : 'bg-red-500' ?> rounded-full" 
                     style="width: <?= $totalIncome > 0 ? min(abs($profit) / $totalIncome * 100, 100) : 0 ?>%"></div>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
