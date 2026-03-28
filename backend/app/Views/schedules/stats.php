<?php 
$title = '课时统计';
$breadcrumb = ['排班统计', '课时统计'];
ob_start(); 
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">课时统计</h1>
        <p class="text-slate-500 mt-1">教师授课课时汇总</p>
    </div>
    <form method="GET" class="flex gap-3">
        <input type="month" name="month" value="<?= htmlspecialchars($yearMonth) ?>"
               class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">查询</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">教师</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">职位</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">排班次数</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">已完成课时</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">总排班课时</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">完成率</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($stats)): ?>
                <tr><td colspan="6" class="px-4 py-12 text-center text-slate-500">暂无数据</td></tr>
                <?php else: foreach ($stats as $s): ?>
                <?php $rate = $s['total_hours'] > 0 ? ($s['completed_hours'] / $s['total_hours'] * 100) : 0; ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-indigo-600"><?= mb_substr($s['name'], 0, 1) ?></span>
                            </div>
                            <span class="text-sm font-medium text-slate-900"><?= htmlspecialchars($s['name']) ?></span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?= htmlspecialchars($s['position'] ?: '-') ?></td>
                    <td class="px-4 py-3 text-sm text-slate-900"><?= $s['schedule_count'] ?> 次</td>
                    <td class="px-4 py-3 text-sm font-semibold text-emerald-600"><?= number_format($s['completed_hours'], 1) ?> h</td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?= number_format($s['total_hours'], 1) ?> h</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="flex-1 h-2 bg-slate-200 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: <?= min($rate, 100) ?>%"></div>
                            </div>
                            <span class="text-sm text-slate-600"><?= number_format($rate, 0) ?>%</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
