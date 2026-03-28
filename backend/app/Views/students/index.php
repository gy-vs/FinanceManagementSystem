<?php 
$title = '学员管理';
$breadcrumb = ['基础数据', '学员管理'];
ob_start(); 
?>

<!-- 页面标题 -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">学员管理</h1>
        <p class="text-slate-500 mt-1">管理培训机构的学员信息</p>
    </div>
    <a href="/students/create" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        新增学员
    </a>
</div>

<!-- 统计卡片 -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg border border-slate-200 p-4">
        <p class="text-sm text-slate-500">全部学员</p>
        <p class="text-2xl font-bold text-slate-900"><?= $stats['total'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg border border-slate-200 p-4">
        <p class="text-sm text-slate-500">在读</p>
        <p class="text-2xl font-bold text-emerald-600"><?= $stats['active'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg border border-slate-200 p-4">
        <p class="text-sm text-slate-500">休学</p>
        <p class="text-2xl font-bold text-amber-600"><?= $stats['suspended'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg border border-slate-200 p-4">
        <p class="text-sm text-slate-500">结业</p>
        <p class="text-2xl font-bold text-slate-600"><?= $stats['graduated'] ?? 0 ?></p>
    </div>
</div>

<!-- 筛选区域 -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <div class="relative">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
                       placeholder="搜索学员姓名或手机号..."
                       class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
        </div>
        <select name="status" class="px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
            <option value="">全部状态</option>
            <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>在读</option>
            <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>>休学</option>
            <option value="graduated" <?= $status === 'graduated' ? 'selected' : '' ?>>结业</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">
            筛选
        </button>
    </form>
</div>

<!-- 数据表格 -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">学员信息</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">联系方式</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">报读课程</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">剩余课时</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">状态</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">入学日期</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">操作</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($students)): ?>
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                        <p class="text-slate-500">暂无学员数据</p>
                        <a href="/students/create" class="inline-block mt-3 text-blue-500 hover:text-blue-600 font-medium">添加第一个学员</a>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($students as $student): ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-blue-600"><?= mb_substr($student['name'], 0, 1) ?></span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-900"><?= htmlspecialchars($student['name']) ?></p>
                                <p class="text-xs text-slate-500">
                                    <?php
                                    $genders = ['male' => '男', 'female' => '女', 'other' => '未知'];
                                    echo $genders[$student['gender']] ?? '未知';
                                    ?>
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <p class="text-sm text-slate-900"><?= htmlspecialchars($student['phone'] ?: '-') ?></p>
                        <p class="text-xs text-slate-500"><?= htmlspecialchars($student['email'] ?: '-') ?></p>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-sm text-slate-900"><?= htmlspecialchars($student['course_name'] ?: '未分配') ?></span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-sm font-medium <?= $student['remaining_hours'] > 0 ? 'text-emerald-600' : 'text-red-600' ?>">
                            <?= number_format($student['remaining_hours'], 1) ?> 课时
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <?php
                        $statusClasses = [
                            'active' => 'bg-emerald-100 text-emerald-700',
                            'suspended' => 'bg-amber-100 text-amber-700',
                            'graduated' => 'bg-slate-100 text-slate-700',
                        ];
                        $statusLabels = [
                            'active' => '在读',
                            'suspended' => '休学',
                            'graduated' => '结业',
                        ];
                        $class = $statusClasses[$student['status']] ?? 'bg-slate-100 text-slate-700';
                        $label = $statusLabels[$student['status']] ?? '未知';
                        ?>
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full <?= $class ?>"><?= $label ?></span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-sm text-slate-500"><?= $student['enroll_date'] ?: '-' ?></span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="/students/edit/<?= $student['id'] ?>" class="p-1.5 text-slate-400 hover:text-blue-500 hover:bg-blue-50 rounded transition-colors cursor-pointer" title="编辑">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </a>
                            <form method="POST" action="/students/delete/<?= $student['id'] ?>" class="inline" onsubmit="return showConfirm(this, {title: '删除学员', message: '确定要删除该学员吗？此操作不可恢复。', type: 'danger', confirmText: '删除'})">
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded transition-colors cursor-pointer" title="删除">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
