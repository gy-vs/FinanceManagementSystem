<?php 
$isEdit = !empty($record);
$title = $isEdit ? '编辑收费' : '收费登记';
$breadcrumb = ['财务管理', '收费管理', $title];
ob_start(); 
?>

<div class="flex items-center gap-4 mb-6">
    <a href="/fees" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold text-slate-900"><?= $title ?></h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 max-w-2xl">
    <form method="POST" action="/fees/store">
        <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $record['id'] ?>">
        <?php endif; ?>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">学员 <span class="text-red-500">*</span></label>
                    <select name="student_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="">请选择学员</option>
                        <?php foreach ($students as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= ($isEdit && $record['student_id'] == $s['id']) ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">收费类型 <span class="text-red-500">*</span></label>
                    <select name="fee_type_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="">请选择类型</option>
                        <?php foreach ($feeTypes as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= ($isEdit && $record['fee_type_id'] == $t['id']) ? 'selected' : '' ?>><?= htmlspecialchars($t['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">金额 <span class="text-red-500">*</span></label>
                    <input type="number" name="amount" step="0.01" min="0.01" max="9999999.99" required
                           value="<?= $isEdit ? htmlspecialchars($record['amount']) : '' ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">支付方式</label>
                    <select name="payment_method" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="cash" <?= ($isEdit && $record['payment_method'] == 'cash') ? 'selected' : '' ?>>现金</option>
                        <option value="wechat" <?= ($isEdit && $record['payment_method'] == 'wechat') ? 'selected' : '' ?>>微信</option>
                        <option value="alipay" <?= ($isEdit && $record['payment_method'] == 'alipay') ? 'selected' : '' ?>>支付宝</option>
                        <option value="bank" <?= ($isEdit && $record['payment_method'] == 'bank') ? 'selected' : '' ?>>银行转账</option>
                        <option value="other" <?= ($isEdit && $record['payment_method'] == 'other') ? 'selected' : '' ?>>其他</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">缴费日期</label>
                    <input type="date" name="payment_date" value="<?= $isEdit ? htmlspecialchars($record['payment_date']) : date('Y-m-d') ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">备注</label>
                <textarea name="remark" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"><?= $isEdit ? htmlspecialchars($record['remark']) : '' ?></textarea>
            </div>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 rounded-b-xl">
            <a href="/fees" class="px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">取消</a>
            <button type="submit" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-lg transition-colors cursor-pointer"><?= $isEdit ? '保存修改' : '确认收费' ?></button>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
