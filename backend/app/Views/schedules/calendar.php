<?php 
$title = '排班日历';
$breadcrumb = ['排班统计', '排班日历'];
ob_start(); 

$firstDay = strtotime($dateFrom);
$daysInMonth = date('t', $firstDay);
$startWeekday = date('w', $firstDay);
?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">排班日历</h1>
        <p class="text-slate-500 mt-1"><?= date('Y年n月', $firstDay) ?></p>
    </div>
    <div class="flex gap-3">
        <a href="/schedules" class="px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors cursor-pointer">列表视图</a>
        <form method="GET" class="flex gap-3">
            <input type="month" name="month" value="<?= htmlspecialchars($month) ?>"
                   class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">查看</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <!-- 星期头部 -->
    <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200">
        <?php foreach (['日', '一', '二', '三', '四', '五', '六'] as $day): ?>
        <div class="px-2 py-3 text-center text-sm font-semibold text-slate-600"><?= $day ?></div>
        <?php endforeach; ?>
    </div>
    
    <!-- 日历网格 -->
    <div class="grid grid-cols-7">
        <?php
        for ($i = 0; $i < $startWeekday; $i++):
        ?>
        <div class="min-h-24 p-2 border-b border-r border-slate-100 bg-slate-50"></div>
        <?php endfor; ?>
        
        <?php for ($day = 1; $day <= $daysInMonth; $day++):
            $dateKey = $month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
            $daySchedules = $calendarData[$dateKey] ?? [];
            $isToday = $dateKey === date('Y-m-d');
        ?>
        <div class="min-h-24 p-2 border-b border-r border-slate-100 <?= $isToday ? 'bg-blue-50' : '' ?>">
            <div class="flex items-center justify-between mb-1">
                <span class="text-sm font-medium <?= $isToday ? 'text-blue-600' : 'text-slate-700' ?>"><?= $day ?></span>
                <?php if (count($daySchedules) > 0): ?>
                <span class="text-xs text-slate-400"><?= count($daySchedules) ?>课</span>
                <?php endif; ?>
            </div>
            <div class="space-y-1">
                <?php foreach (array_slice($daySchedules, 0, 3) as $s): ?>
                <div class="text-xs p-1 rounded <?= $s['status'] === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?> truncate">
                    <?= substr($s['start_time'], 0, 5) ?> <?= htmlspecialchars($s['employee_name']) ?>
                </div>
                <?php endforeach; ?>
                <?php if (count($daySchedules) > 3): ?>
                <div class="text-xs text-slate-400">+<?= count($daySchedules) - 3 ?>更多</div>
                <?php endif; ?>
            </div>
        </div>
        <?php endfor; ?>
        
        <?php
        $remaining = (7 - (($startWeekday + $daysInMonth) % 7)) % 7;
        for ($i = 0; $i < $remaining; $i++):
        ?>
        <div class="min-h-24 p-2 border-b border-r border-slate-100 bg-slate-50"></div>
        <?php endfor; ?>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/app.php'; ?>
