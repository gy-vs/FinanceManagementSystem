<?php 
$isEdit = isset($student) && $student;
$title = $isEdit ? '编辑学员' : '新增学员';
$breadcrumb = ['基础数据', '学员管理', $title];
ob_start(); 
?>

<!-- 页面标题 -->
<div class="flex items-center gap-4 mb-6">
    <a href="/students" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-slate-900"><?= $title ?></h1>
        <p class="text-slate-500 mt-1"><?= $isEdit ? '修改学员基本信息' : '录入新学员信息' ?></p>
    </div>
</div>

<!-- 表单卡片 -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 max-w-4xl">
    <form method="POST" action="<?= $isEdit ? '/students/update/' . $student['id'] : '/students/store' ?>">
        <div class="p-6 space-y-6">
            <!-- 基本信息 -->
            <div>
                <h3 class="text-lg font-semibold text-slate-900 mb-4">基本信息</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">
                            姓名 <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" required
                               value="<?= htmlspecialchars($student['name'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               placeholder="请输入学员姓名">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">性别</label>
                        <select name="gender" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                            <option value="other" <?= ($student['gender'] ?? '') === 'other' ? 'selected' : '' ?>>未知</option>
                            <option value="male" <?= ($student['gender'] ?? '') === 'male' ? 'selected' : '' ?>>男</option>
                            <option value="female" <?= ($student['gender'] ?? '') === 'female' ? 'selected' : '' ?>>女</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">手机号码</label>
                        <input type="tel" name="phone"
                               value="<?= htmlspecialchars($student['phone'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               placeholder="请输入手机号码">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">电子邮箱</label>
                        <input type="email" name="email"
                               value="<?= htmlspecialchars($student['email'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               placeholder="请输入电子邮箱">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">出生日期</label>
                        <input type="date" name="birthday"
                               value="<?= htmlspecialchars($student['birthday'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>
                </div>
            </div>

            <!-- 课程信息 -->
            <div class="border-t border-slate-200 pt-6">
                <h3 class="text-lg font-semibold text-slate-900 mb-4">课程信息</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">报读课程</label>
                        <select name="course_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                            <option value="">请选择课程</option>
                            <?php foreach ($courses as $course): ?>
                            <option value="<?= $course['id'] ?>" <?= ($student['course_id'] ?? '') == $course['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($course['name']) ?> (¥<?= number_format($course['price'], 0) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">入学日期</label>
                        <input type="date" name="enroll_date"
                               value="<?= htmlspecialchars($student['enroll_date'] ?? date('Y-m-d')) ?>"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">剩余课时</label>
                        <input type="number" name="remaining_hours" step="0.5" min="0"
                               value="<?= htmlspecialchars($student['remaining_hours'] ?? '0') ?>"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               placeholder="0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">学员状态</label>
                        <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white cursor-pointer">
                            <option value="active" <?= ($student['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>在读</option>
                            <option value="suspended" <?= ($student['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>休学</option>
                            <option value="graduated" <?= ($student['status'] ?? '') === 'graduated' ? 'selected' : '' ?>>结业</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 备注 -->
            <div class="border-t border-slate-200 pt-6">
                <h3 class="text-lg font-semibold text-slate-900 mb-4">其他信息</h3>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">备注</label>
                    <textarea name="remark" rows="3"
                              class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"
                              placeholder="可填写学员的其他信息或特殊说明"><?= htmlspecialchars($student['remark'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- 操作按钮 -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-3 rounded-b-xl">
            <a href="/students" class="px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">
                取消
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors cursor-pointer">
                <?= $isEdit ? '保存修改' : '添加学员' ?>
            </button>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
