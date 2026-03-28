<?php 
$title = '课时核算';
$breadcrumb = ['财务管理', '工资管理', '课时核算'];
ob_start(); 
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">课时核算</h1>
        <p class="text-slate-500 mt-1">查看员工授课时数，便于工资计算</p>
    </div>
    <a href="/salaries" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" /></svg>
        返回工资管理
    </a>
</div>

<!-- 月份选择 -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
    <form method="GET" class="flex items-center gap-4">
        <label class="text-sm font-medium text-slate-700">选择月份：</label>
        <input type="month" name="month" value="<?= htmlspecialchars($yearMonth) ?>"
               class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">查询</button>
    </form>
</div>

<!-- 统计卡片 -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">员工总数</p>
        <p class="text-2xl font-bold text-slate-900 mt-1"><?= count($calculations) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">总授课时数</p>
        <p class="text-2xl font-bold text-blue-600 mt-1"><?= number_format(array_sum(array_column($calculations, 'teaching_hours')), 1) ?> 小时</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">有授课的员工</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1"><?= count(array_filter($calculations, fn($c) => $c['teaching_hours'] > 0)) ?> 人</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">员工姓名</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">职位</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">基本工资</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">本月课时</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600 uppercase">操作</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($calculations)): ?>
                <tr><td colspan="5" class="px-4 py-12 text-center text-slate-500">暂无员工数据</td></tr>
                <?php else: foreach ($calculations as $calc): ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3">
                        <p class="text-sm font-medium text-slate-900"><?= htmlspecialchars($calc['employee']['name']) ?></p>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?= htmlspecialchars($calc['employee']['position'] ?: '-') ?></td>
                    <td class="px-4 py-3 text-sm text-slate-600">¥<?= number_format($calc['employee']['base_salary'], 0) ?></td>
                    <td class="px-4 py-3">
                        <?php if ($calc['teaching_hours'] > 0): ?>
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-700 text-sm font-medium rounded-full">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <?= number_format($calc['teaching_hours'], 1) ?> 小时
                        </span>
                        <?php else: ?>
                        <span class="text-sm text-slate-400">无授课</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="/salaries/create?month=<?= $yearMonth ?>&employee_id=<?= $calc['employee']['id'] ?>" 
                           class="px-3 py-1.5 text-sm bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors cursor-pointer inline-block">
                            录入工资
                        </a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
