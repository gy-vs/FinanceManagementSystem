<?php 
$title = '支出明细';
$breadcrumb = ['报表中心', '支出明细'];
ob_start(); 
?>

<div class="flex items-center gap-4 mb-6">
    <a href="/reports" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold text-slate-900">支出明细</h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row gap-4">
        <input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>" class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <input type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>" class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">查询</button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-5 text-white">
        <p class="text-red-100 text-sm">日常支出</p>
        <p class="text-3xl font-bold mt-1">¥<?= number_format($totalExpense, 2) ?></p>
    </div>
    <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-xl p-5 text-white">
        <p class="text-amber-100 text-sm">工资支出</p>
        <p class="text-3xl font-bold mt-1">¥<?= number_format($totalSalary, 2) ?></p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-200">
        <h3 class="text-lg font-semibold text-slate-900">按类型统计</h3>
    </div>
    <div class="p-5">
        <?php if (empty($expenseByType)): ?>
        <p class="text-center text-slate-500 py-8">暂无数据</p>
        <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($expenseByType as $item): 
                $percent = $totalExpense > 0 ? ($item['total'] / $totalExpense * 100) : 0;
            ?>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="font-medium text-slate-900"><?= htmlspecialchars($item['type_name']) ?></span>
                    <span class="text-red-600 font-semibold">¥<?= number_format($item['total'], 2) ?></span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex-1 h-3 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-red-500 rounded-full" style="width: <?= $percent ?>%"></div>
                    </div>
                    <span class="text-sm text-slate-500 w-16 text-right"><?= number_format($percent, 1) ?>%</span>
                </div>
                <p class="text-xs text-slate-400 mt-1"><?= $item['count'] ?> 笔支出</p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
