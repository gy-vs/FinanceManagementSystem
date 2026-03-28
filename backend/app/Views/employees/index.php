<?php 
$title = '员工管理';
$breadcrumb = ['基础数据', '员工管理'];
ob_start(); 
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">员工管理</h1>
        <p class="text-slate-500 mt-1">管理培训机构的员工信息</p>
    </div>
    <a href="/employees/create" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        新增员工
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">员工信息</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">联系方式</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">职位</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">基本工资</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">入职日期</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">状态</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600 uppercase">操作</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($employees)): ?>
                <tr><td colspan="7" class="px-4 py-12 text-center text-slate-500">暂无员工数据</td></tr>
                <?php else: foreach ($employees as $emp): ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-indigo-600"><?= mb_substr($emp['name'], 0, 1) ?></span>
                            </div>
                            <span class="text-sm font-medium text-slate-900"><?= htmlspecialchars($emp['name']) ?></span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?= htmlspecialchars($emp['phone'] ?: '-') ?></td>
                    <td class="px-4 py-3 text-sm text-slate-600"><?= htmlspecialchars($emp['position'] ?: '-') ?></td>
                    <td class="px-4 py-3 text-sm font-medium text-slate-900">¥<?= number_format($emp['base_salary'], 0) ?></td>
                    <td class="px-4 py-3 text-sm text-slate-500"><?= $emp['hire_date'] ?: '-' ?></td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full <?= $emp['status'] ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                            <?= $emp['status'] ? '在职' : '离职' ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="/employees/edit/<?= $emp['id'] ?>" class="p-1.5 text-slate-400 hover:text-blue-500 hover:bg-blue-50 rounded transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                            </a>
                            <form method="POST" action="/employees/delete/<?= $emp['id'] ?>" class="inline" onsubmit="return showConfirm(this, {title: '删除员工', message: '确定要删除该员工吗？此操作不可恢复。', type: 'danger', confirmText: '删除'})">
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded transition-colors cursor-pointer">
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
