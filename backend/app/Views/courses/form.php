<?php 
$isEdit = isset($course) && $course;
$title = $isEdit ? '编辑课程' : '新增课程';
$breadcrumb = ['基础数据', '课程管理', $title];
ob_start(); 
?>

<div class="flex items-center gap-4 mb-6">
    <a href="/courses" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <h1 class="text-2xl font-bold text-slate-900"><?= $title ?></h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 max-w-2xl">
    <form method="POST" action="<?= $isEdit ? '/courses/update/' . $course['id'] : '/courses/store' ?>">
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">课程名称 <span class="text-red-500">*</span></label>
                <input type="text" name="name" required value="<?= htmlspecialchars($course['name'] ?? '') ?>"
                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">课程描述</label>
                <textarea name="description" rows="3"
                          class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"><?= htmlspecialchars($course['description'] ?? '') ?></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">课程价格</label>
                    <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($course['price'] ?? '0') ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">总课时</label>
                    <input type="number" name="duration" value="<?= htmlspecialchars($course['duration'] ?? '0') ?>"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">状态</label>
                    <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                        <option value="1" <?= ($course['status'] ?? 1) == 1 ? 'selected' : '' ?>>在售</option>
                        <option value="0" <?= ($course['status'] ?? 1) == 0 ? 'selected' : '' ?>>停售</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 rounded-b-xl">
            <a href="/courses" class="px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">取消</a>
            <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer"><?= $isEdit ? '保存' : '添加' ?></button>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
