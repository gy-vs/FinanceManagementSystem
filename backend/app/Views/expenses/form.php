<?php 
$isEdit = !empty($record);
$title = $isEdit ? '编辑支出' : '支出登记';
$breadcrumb = ['财务管理', '支出管理', $title];
ob_start(); 
?>

<div class="flex items-center gap-4 mb-6">
    <a href="/expenses" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold text-slate-900"><?= $title ?></h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 max-w-2xl">
    <form method="POST" action="/expenses/store">
        <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $record['id'] ?>">
        <?php endif; ?>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">支出类型 <span class="text-red-500">*</span></label>
                    <select name="expense_type_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="">请选择类型</option>
                        <?php foreach ($expenseTypes as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= ($isEdit && $record['expense_type_id'] == $t['id']) ? 'selected' : '' ?>><?= htmlspecialchars($t['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">金额 <span class="text-red-500">*</span></label>
                    <input type="number" name="amount" step="0.01" min="0.01" max="9999999.99" required
                           value="<?= $isEdit ? htmlspecialchars($record['amount']) : '' ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">支出日期</label>
                    <input type="date" name="expense_date" value="<?= $isEdit ? htmlspecialchars($record['expense_date']) : date('Y-m-d') ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">说明</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none" placeholder="支出用途说明"><?= $isEdit ? htmlspecialchars($record['description']) : '' ?></textarea>
            </div>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 rounded-b-xl">
            <a href="/expenses" class="px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">取消</a>
            <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg transition-colors cursor-pointer"><?= $isEdit ? '保存修改' : '确认支出' ?></button>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
