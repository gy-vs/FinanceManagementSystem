<?php 
$isEdit = !empty($record);
$title = $isEdit ? '编辑排班' : '新增排班';
$breadcrumb = ['排班统计', '排班管理', $title];
ob_start(); 
?>

<div class="flex items-center gap-4 mb-6">
    <a href="/schedules" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold text-slate-900"><?= $title ?></h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 max-w-2xl">
    <form method="POST" action="/schedules/store">
        <input type="hidden" name="_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= $record['id'] ?>">
        <?php endif; ?>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">教师 <span class="text-red-500">*</span></label>
                    <select name="employee_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="">请选择教师</option>
                        <?php foreach ($employees as $e): ?>
                        <option value="<?= $e['id'] ?>" <?= ($isEdit && $record['employee_id'] == $e['id']) ? 'selected' : '' ?>><?= htmlspecialchars($e['name']) ?> (<?= htmlspecialchars($e['position'] ?: '教师') ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">课程 <span class="text-red-500">*</span></label>
                    <select name="course_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="">请选择课程</option>
                        <?php foreach ($courses as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($isEdit && $record['course_id'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">日期 <span class="text-red-500">*</span></label>
                    <input type="date" name="schedule_date" value="<?= $isEdit ? htmlspecialchars($record['schedule_date']) : date('Y-m-d') ?>" required
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">状态</label>
                    <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="scheduled" <?= ($isEdit && $record['status'] == 'scheduled') ? 'selected' : '' ?>>待上课</option>
                        <option value="completed" <?= ($isEdit && $record['status'] == 'completed') ? 'selected' : '' ?>>已完成</option>
                        <option value="cancelled" <?= ($isEdit && $record['status'] == 'cancelled') ? 'selected' : '' ?>>已取消</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">开始时间 <span class="text-red-500">*</span></label>
                    <input type="time" name="start_time" value="<?= $isEdit ? substr($record['start_time'], 0, 5) : '09:00' ?>" required
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">结束时间 <span class="text-red-500">*</span></label>
                    <input type="time" name="end_time" value="<?= $isEdit ? substr($record['end_time'], 0, 5) : '11:00' ?>" required
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">备注</label>
                <textarea name="remark" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"><?= $isEdit ? htmlspecialchars($record['remark']) : '' ?></textarea>
            </div>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 rounded-b-xl">
            <a href="/schedules" class="px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">取消</a>
            <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer"><?= $isEdit ? '保存修改' : '添加排班' ?></button>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
