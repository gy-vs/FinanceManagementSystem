<?php 
$title = '课程管理';
$breadcrumb = ['基础数据', '课程管理'];
ob_start(); 
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">课程管理</h1>
        <p class="text-slate-500 mt-1">管理培训机构的课程信息</p>
    </div>
    <a href="/courses/create" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        新增课程
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if (empty($courses)): ?>
    <div class="col-span-full text-center py-12 bg-white rounded-xl border border-slate-200">
        <p class="text-slate-500">暂无课程数据</p>
        <a href="/courses/create" class="inline-block mt-3 text-blue-500 hover:text-blue-600 font-medium">添加第一个课程</a>
    </div>
    <?php else: foreach ($courses as $course): ?>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between mb-4">
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                </svg>
            </div>
            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full <?= $course['status'] ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                <?= $course['status'] ? '在售' : '停售' ?>
            </span>
        </div>
        <h3 class="text-lg font-semibold text-slate-900 mb-2"><?= htmlspecialchars($course['name']) ?></h3>
        <p class="text-sm text-slate-500 mb-4 line-clamp-2"><?= htmlspecialchars($course['description'] ?: '暂无描述') ?></p>
        <div class="flex items-center justify-between text-sm">
            <span class="text-slate-500"><?= $course['duration'] ?> 课时</span>
            <span class="text-lg font-bold text-blue-600">¥<?= number_format($course['price'], 0) ?></span>
        </div>
        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
            <a href="/courses/edit/<?= $course['id'] ?>" class="px-3 py-1.5 text-sm text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer">编辑</a>
            <form method="POST" action="/courses/delete/<?= $course['id'] ?>" class="inline" onsubmit="return showConfirm(this, {title: '删除课程', message: '确定要删除该课程吗？此操作不可恢复。', type: 'danger', confirmText: '删除'})">
                <button type="submit" class="px-3 py-1.5 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer">删除</button>
            </form>
        </div>
    </div>
    <?php endforeach; endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
