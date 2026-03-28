<?php 
$title = '支出管理';
$breadcrumb = ['财务管理', '支出管理'];
ob_start(); 
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">支出管理</h1>
        <p class="text-slate-500 mt-1">日常开支记录管理</p>
    </div>
    <div class="flex gap-3">
        <a href="/expenses/types" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors cursor-pointer">支出类型</a>
        <a href="/expenses/create" class="inline-flex items-center gap-2 px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            支出登记
        </a>
    </div>
</div>

<div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-5 mb-6 text-white">
    <p class="text-red-100 text-sm">筛选范围内支出合计</p>
    <p class="text-3xl font-bold mt-1">¥<?= number_format($totalAmount, 2) ?></p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row gap-4">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="搜索..."
               class="flex-1 px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>"
               class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <input type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>"
               class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">筛选</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">支出类型</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">金额</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">说明</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">日期</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">经办人</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600 uppercase">操作</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($records)): ?>
                <tr><td colspan="6" class="px-4 py-12 text-center text-slate-500">暂无支出记录</td></tr>
                <?php else: foreach ($records as $r): ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3 text-sm font-medium text-slate-900"><?= htmlspecialchars($r['expense_type_name'] ?? '-') ?></td>
                    <td class="px-4 py-3 text-sm font-semibold text-red-600">-¥<?= number_format($r['amount'], 2) ?></td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?= htmlspecialchars($r['description'] ?: '-') ?></td>
                    <td class="px-4 py-3 text-sm text-slate-500"><?= $r['expense_date'] ?></td>
                    <td class="px-4 py-3 text-sm text-slate-500"><?= htmlspecialchars($r['created_by_name'] ?? '-') ?></td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="/expenses/edit/<?= $r['id'] ?>" class="p-1.5 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded transition-colors cursor-pointer" title="编辑">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                            </a>
                            <form method="POST" action="/expenses/delete/<?= $r['id'] ?>" class="inline" onsubmit="return showConfirm(this, {title: '删除支出记录', message: '确定要删除该支出记录吗？此操作不可恢复。', type: 'danger', confirmText: '删除'})">
                                <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded transition-colors cursor-pointer" title="删除">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
