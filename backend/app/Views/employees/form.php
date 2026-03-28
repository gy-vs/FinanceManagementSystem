<?php 
$isEdit = isset($employee) && $employee;
$title = $isEdit ? '编辑员工' : '新增员工';
$breadcrumb = ['基础数据', '员工管理', $title];
ob_start(); 
?>

<div class="flex items-center gap-4 mb-6">
    <a href="/employees" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold text-slate-900"><?= $title ?></h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 max-w-2xl">
    <form method="POST" action="<?= $isEdit ? '/employees/update/' . $employee['id'] : '/employees/store' ?>">
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">姓名 <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="<?= htmlspecialchars($employee['name'] ?? '') ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">手机号码</label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($employee['phone'] ?? '') ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">电子邮箱</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($employee['email'] ?? '') ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">职位</label>
                    <input type="text" name="position" value="<?= htmlspecialchars($employee['position'] ?? '') ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                           placeholder="如：教师、行政、财务">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">基本工资</label>
                    <input type="number" name="base_salary" step="0.01" value="<?= htmlspecialchars($employee['base_salary'] ?? '0') ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">入职日期</label>
                    <input type="date" name="hire_date" value="<?= htmlspecialchars($employee['hire_date'] ?? date('Y-m-d')) ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">状态</label>
                    <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="1" <?= ($employee['status'] ?? 1) == 1 ? 'selected' : '' ?>>在职</option>
                        <option value="0" <?= ($employee['status'] ?? 1) == 0 ? 'selected' : '' ?>>离职</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 rounded-b-xl">
            <a href="/employees" class="px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">取消</a>
            <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer"><?= $isEdit ? '保存' : '添加' ?></button>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
