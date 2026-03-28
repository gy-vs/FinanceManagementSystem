<?php 
$title = '财务报表';
$breadcrumb = ['报表中心', '财务报表'];
ob_start(); 
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">财务报表</h1>
        <p class="text-slate-500 mt-1">年度收支汇总与分析</p>
    </div>
    <div class="flex gap-3">
        <form method="GET" class="flex gap-3">
            <select name="year" class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?>年</option>
                <?php endfor; ?>
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">查询</button>
        </form>
        <a href="/reports/export?year=<?= $year ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-lg transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
            导出 CSV
        </a>
    </div>
</div>

<!-- 年度汇总 -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl p-5 text-white">
        <p class="text-emerald-100 text-sm">年度总收入</p>
        <p class="text-3xl font-bold mt-1">¥<?= number_format($totalIncome, 2) ?></p>
    </div>
    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-5 text-white">
        <p class="text-red-100 text-sm">年度总支出</p>
        <p class="text-3xl font-bold mt-1">¥<?= number_format($totalExpense, 2) ?></p>
    </div>
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-5 text-white">
        <p class="text-blue-100 text-sm">年度利润</p>
        <p class="text-3xl font-bold mt-1">¥<?= number_format($totalProfit, 2) ?></p>
    </div>
</div>

<!-- 月度数据表格 -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-6">
    <div class="p-5 border-b border-slate-200">
        <h3 class="text-lg font-semibold text-slate-900"><?= $year ?>年月度数据</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">月份</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600 uppercase">收入</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600 uppercase">支出</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600 uppercase">工资</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600 uppercase">利润</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">收支对比</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php 
                $maxValue = max(array_merge(array_column($monthlyData, 'income'), array_column($monthlyData, 'expense')));
                foreach ($monthlyData as $m): 
                    $incomePercent = $maxValue > 0 ? ($m['income'] / $maxValue * 100) : 0;
                    $expensePercent = $maxValue > 0 ? ($m['expense'] / $maxValue * 100) : 0;
                ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3 text-sm font-medium text-slate-900"><?= $m['label'] ?></td>
                    <td class="px-4 py-3 text-sm text-right text-emerald-600">¥<?= number_format($m['income'], 0) ?></td>
                    <td class="px-4 py-3 text-sm text-right text-red-600">¥<?= number_format($m['expense'], 0) ?></td>
                    <td class="px-4 py-3 text-sm text-right text-slate-500">¥<?= number_format($m['salary'], 0) ?></td>
                    <td class="px-4 py-3 text-sm text-right font-semibold <?= $m['profit'] >= 0 ? 'text-emerald-600' : 'text-red-600' ?>">
                        <?= $m['profit'] >= 0 ? '+' : '' ?>¥<?= number_format($m['profit'], 0) ?>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-slate-400 w-8">收</span>
                                <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full" style="width: <?= $incomePercent ?>%"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-slate-400 w-8">支</span>
                                <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-red-500 rounded-full" style="width: <?= $expensePercent ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="bg-slate-50 border-t-2 border-slate-300">
                <tr class="font-semibold">
                    <td class="px-4 py-3 text-sm text-slate-900">合计</td>
                    <td class="px-4 py-3 text-sm text-right text-emerald-600">¥<?= number_format($totalIncome, 0) ?></td>
                    <td class="px-4 py-3 text-sm text-right text-red-600">¥<?= number_format($totalExpense, 0) ?></td>
                    <td class="px-4 py-3 text-sm text-right text-slate-500">¥<?= number_format(array_sum(array_column($monthlyData, 'salary')), 0) ?></td>
                    <td class="px-4 py-3 text-sm text-right <?= $totalProfit >= 0 ? 'text-emerald-600' : 'text-red-600' ?>">
                        <?= $totalProfit >= 0 ? '+' : '' ?>¥<?= number_format($totalProfit, 0) ?>
                    </td>
                    <td class="px-4 py-3"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- 快捷入口 -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <a href="/reports/income" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition-shadow cursor-pointer">
        <h4 class="font-semibold text-slate-900">收入明细</h4>
        <p class="text-sm text-slate-500 mt-1">按类型查看收入详情</p>
    </a>
    <a href="/reports/expense" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition-shadow cursor-pointer">
        <h4 class="font-semibold text-slate-900">支出明细</h4>
        <p class="text-sm text-slate-500 mt-1">按类型查看支出详情</p>
    </a>
    <a href="/reports/profit" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition-shadow cursor-pointer">
        <h4 class="font-semibold text-slate-900">利润分析</h4>
        <p class="text-sm text-slate-500 mt-1">收支对比与利润率</p>
    </a>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
