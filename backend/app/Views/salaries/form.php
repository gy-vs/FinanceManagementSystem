<?php 
$title = '录入工资';
$breadcrumb = ['财务管理', '工资管理', '录入工资'];
ob_start(); 
?>

<div class="flex items-center gap-4 mb-6">
    <a href="/salaries" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold text-slate-900">录入工资</h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 max-w-2xl">
    <form method="POST" action="/salaries/store">
        <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">员工 <span class="text-red-500">*</span></label>
                    <select name="employee_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="">请选择员工</option>
                        <?php foreach ($employees as $e): ?>
                        <option value="<?= $e['id'] ?>" data-base="<?= $e['base_salary'] ?>"><?= htmlspecialchars($e['name']) ?> (基本: ¥<?= number_format($e['base_salary'], 0) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">工资月份 <span class="text-red-500">*</span></label>
                    <input type="month" name="year_month" value="<?= htmlspecialchars($yearMonth) ?>" required
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">基本工资</label>
                    <input type="number" name="base_salary" step="0.01" value="0"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">课时费单价 (元/小时)</label>
                    <input type="number" name="hourly_rate" step="0.01" value="50"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">奖金/绩效</label>
                    <input type="number" name="bonus" step="0.01" value="0"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">扣款</label>
                    <input type="number" name="deduction" step="0.01" min="0" value="0"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <p class="text-xs text-slate-500 mt-1">扣款金额不能超过应发工资</p>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">备注</label>
                <textarea name="remark" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"></textarea>
            </div>
            <div class="p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-800">课时费将根据员工当月已完成的排班课时自动计算</p>
                <p class="text-xs text-blue-600 mt-1">实发工资 = 基本工资 + 奖金 + 课时费 - 扣款</p>
            </div>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 rounded-b-xl">
            <a href="/salaries" class="px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">取消</a>
            <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer">录入工资</button>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
