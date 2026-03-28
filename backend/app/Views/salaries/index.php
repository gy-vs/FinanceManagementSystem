<?php 
$title = '工资管理';
$breadcrumb = ['财务管理', '工资管理'];
ob_start(); 
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">工资管理</h1>
        <p class="text-slate-500 mt-1">员工工资录入与发放管理</p>
    </div>
    <div class="flex gap-3">
        <a href="/salaries/calculate" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors cursor-pointer">课时核算</a>
        <a href="/salaries/create?month=<?= $yearMonth ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            录入工资
        </a>
    </div>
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

<!-- 汇总卡片 -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">本月工资总额</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">¥<?= number_format($totalSalary, 2) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">已发放人数</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1"><?= $paidCount ?> / <?= count($salaries) ?></p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-sm text-slate-500">待发放金额</p>
        <p class="text-2xl font-bold text-amber-600 mt-1">¥<?= number_format(array_sum(array_map(fn($s) => $s['status'] === 'pending' ? $s['actual_salary'] : 0, $salaries)), 2) ?></p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">员工</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">基本工资</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">课时费</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">奖金</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">扣款</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">实发工资</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">状态</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600 uppercase">操作</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($salaries)): ?>
                <tr><td colspan="8" class="px-4 py-12 text-center text-slate-500">本月暂无工资记录</td></tr>
                <?php else: foreach ($salaries as $s): ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900"><?= htmlspecialchars($s['employee_name']) ?></p>
                            <p class="text-xs text-slate-500"><?= htmlspecialchars($s['position'] ?: '-') ?></p>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-600">¥<?= number_format($s['base_salary'], 0) ?></td>
                    <td class="px-4 py-3 text-sm text-slate-600">
                        ¥<?= number_format($s['teaching_fee'], 0) ?>
                        <span class="text-xs text-slate-400">(<?= $s['teaching_hours'] ?>h)</span>
                    </td>
                    <td class="px-4 py-3 text-sm text-emerald-600">+¥<?= number_format($s['bonus'], 0) ?></td>
                    <td class="px-4 py-3 text-sm text-red-600">-¥<?= number_format($s['deduction'], 0) ?></td>
                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">¥<?= number_format($s['actual_salary'], 2) ?></td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full <?= $s['status'] === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                            <?= $s['status'] === 'paid' ? '已发放' : '待发放' ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <?php if ($s['status'] === 'pending'): ?>
                        <form method="POST" action="/salaries/pay/<?= $s['id'] ?>" class="inline" onsubmit="return showConfirm(this, {title: '发放工资', message: '确认发放该员工工资？发放后无法撤销。', type: 'warning', confirmText: '确认发放'})">
                            <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
                            <button type="submit" class="px-3 py-1.5 text-sm bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg transition-colors cursor-pointer">发放</button>
                        </form>
                        <?php else: ?>
                        <span class="text-xs text-slate-400"><?= $s['paid_date'] ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
