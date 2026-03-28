<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Logger;
use App\Core\Validator;
use App\Models\Employee;
use App\Models\Course;

/**
 * 排班管理控制器
 * 处理教师排班的增删改查、日历视图、课时统计等功能
 */
class ScheduleController extends Controller
{
    public function __construct()
    {
        $this->checkAuth();
    }

    /**
     * 排班列表
     */
    public function index(): void
    {
        $db = Database::getInstance();
        
        $employeeId = $this->input('employee_id', '');
        $dateFrom = $this->input('date_from', date('Y-m-01'));
        $dateTo = $this->input('date_to', date('Y-m-t'));
        
        $sql = "SELECT s.*, e.name as employee_name, c.name as course_name
                FROM schedules s
                LEFT JOIN employees e ON s.employee_id = e.id
                LEFT JOIN courses c ON s.course_id = c.id
                WHERE s.schedule_date BETWEEN ? AND ?";
        $params = [$dateFrom, $dateTo];

        if ($employeeId) {
            $sql .= " AND s.employee_id = ?";
            $params[] = $employeeId;
        }

        $sql .= " ORDER BY s.schedule_date DESC, s.start_time ASC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $schedules = $stmt->fetchAll();

        $employees = (new Employee())->getAllActive();

        $this->view('schedules.index', compact('schedules', 'employees', 'employeeId', 'dateFrom', 'dateTo'));
    }

    /**
     * 新增排班页面
     */
    public function create(): void
    {
        $employees = (new Employee())->getAllActive();
        $courses = (new Course())->getAllActive();
        $record = null;
        $this->view('schedules.form', compact('employees', 'courses', 'record'));
    }

    /**
     * 编辑排班页面
     */
    public function edit(string $id): void
    {
        $db = Database::getInstance();
        $record = $db->query("SELECT * FROM schedules WHERE id = ?", [(int)$id])->fetch();
        
        if (!$record) {
            $_SESSION['flash_message'] = '排班记录不存在';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/schedules');
            return;
        }
        
        $employees = (new Employee())->getAllActive();
        $courses = (new Course())->getAllActive();
        
        $this->view('schedules.form', compact('employees', 'courses', 'record'));
    }

    /**
     * 保存排班记录（新增/更新）
     */
    public function store(): void
    {
        if (!$this->validatePost('/schedules/create')) {
            return;
        }

        $db = Database::getInstance();
        $id = (int) $this->input('id', 0);

        $validator = Validator::make($_POST)
            ->positiveInt('employee_id', '教师')
            ->positiveInt('course_id', '课程')
            ->date('schedule_date', '日期')
            ->time('start_time', '开始时间')
            ->time('end_time', '结束时间')
            ->in('status', '状态', ['scheduled', 'completed', 'cancelled']);

        if ($validator->fails()) {
            $_SESSION['flash_message'] = $validator->firstError();
            $_SESSION['flash_type'] = 'error';
            $this->redirect($id ? "/schedules/edit/{$id}" : '/schedules/create');
            return;
        }

        $startTime = $this->input('start_time');
        $endTime = $this->input('end_time');
        
        $start = strtotime($startTime);
        $end = strtotime($endTime);
        
        if ($end <= $start) {
            $_SESSION['flash_message'] = '结束时间必须晚于开始时间';
            $_SESSION['flash_type'] = 'error';
            $this->redirect($id ? "/schedules/edit/{$id}" : '/schedules/create');
            return;
        }
        
        $hours = ($end - $start) / 3600;

        $data = [
            'employee_id' => (int) $this->input('employee_id'),
            'course_id' => (int) $this->input('course_id'),
            'schedule_date' => $this->input('schedule_date') ?: date('Y-m-d'),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'hours' => round($hours, 2),
            'status' => $this->input('status', 'scheduled'),
            'remark' => trim($this->input('remark', '')),
        ];

        if ($id > 0) {
            $set = implode(' = ?, ', array_keys($data)) . ' = ?';
            $sql = "UPDATE schedules SET {$set} WHERE id = ?";
            $db->prepare($sql)->execute([...array_values($data), $id]);

            Logger::getInstance()->audit('UPDATE_SCHEDULE', "schedules:{$id}", $data);
            $_SESSION['flash_message'] = '排班记录更新成功';
        } else {
            $columns = implode(', ', array_keys($data));
            $placeholders = implode(', ', array_fill(0, count($data), '?'));
            $sql = "INSERT INTO schedules ({$columns}) VALUES ({$placeholders})";
            $db->prepare($sql)->execute(array_values($data));

            $newId = $db->lastInsertId();
            Logger::getInstance()->audit('CREATE_SCHEDULE', "schedules:{$newId}", $data);
            $_SESSION['flash_message'] = '排班记录添加成功';
        }

        $_SESSION['flash_type'] = 'success';
        $this->redirect('/schedules');
    }

    /**
     * 更新排班状态（快捷操作）
     */
    public function update(string $id): void
    {
        if (!$this->validatePost('/schedules')) {
            return;
        }

        $db = Database::getInstance();
        $status = $this->input('status', 'scheduled');
        
        $allowedStatus = ['scheduled', 'completed', 'cancelled'];
        if (!in_array($status, $allowedStatus)) {
            $_SESSION['flash_message'] = '无效的状态值';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/schedules');
            return;
        }

        $db->prepare("UPDATE schedules SET status = ? WHERE id = ?")->execute([$status, (int) $id]);
        
        Logger::getInstance()->audit('UPDATE_SCHEDULE_STATUS', "schedules:{$id}", ['status' => $status]);

        $_SESSION['flash_message'] = '排班状态已更新';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/schedules');
    }

    /**
     * 删除排班记录
     */
    public function delete(string $id): void
    {
        if (!$this->validatePost('/schedules')) {
            return;
        }
        
        $db = Database::getInstance();
        $record = $db->query("SELECT * FROM schedules WHERE id = ?", [(int)$id])->fetch();
        
        if ($record) {
            $db->prepare("DELETE FROM schedules WHERE id = ?")->execute([(int) $id]);
            Logger::getInstance()->audit('DELETE_SCHEDULE', "schedules:{$id}", $record);
        }
        
        $_SESSION['flash_message'] = '排班记录已删除';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/schedules');
    }

    /**
     * 日历视图
     */
    public function calendar(): void
    {
        $db = Database::getInstance();
        
        $month = $this->input('month', date('Y-m'));
        $dateFrom = $month . '-01';
        $dateTo = date('Y-m-t', strtotime($dateFrom));

        $sql = "SELECT s.*, e.name as employee_name, c.name as course_name
                FROM schedules s
                LEFT JOIN employees e ON s.employee_id = e.id
                LEFT JOIN courses c ON s.course_id = c.id
                WHERE s.schedule_date BETWEEN ? AND ?
                ORDER BY s.schedule_date, s.start_time";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$dateFrom, $dateTo]);
        $schedules = $stmt->fetchAll();

        $calendarData = [];
        foreach ($schedules as $s) {
            $calendarData[$s['schedule_date']][] = $s;
        }

        $this->view('schedules.calendar', compact('calendarData', 'month', 'dateFrom', 'dateTo'));
    }

    /**
     * 课时统计
     */
    public function stats(): void
    {
        $db = Database::getInstance();
        
        $yearMonth = $this->input('month', date('Y-m'));

        $sql = "SELECT e.id, e.name, e.position,
                       COUNT(s.id) as schedule_count,
                       COALESCE(SUM(CASE WHEN s.status = 'completed' THEN s.hours ELSE 0 END), 0) as completed_hours,
                       COALESCE(SUM(s.hours), 0) as total_hours
                FROM employees e
                LEFT JOIN schedules s ON e.id = s.employee_id AND DATE_FORMAT(s.schedule_date, '%Y-%m') = ?
                WHERE e.status = 1
                GROUP BY e.id, e.name, e.position
                ORDER BY completed_hours DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$yearMonth]);
        $stats = $stmt->fetchAll();

        $this->view('schedules.stats', compact('stats', 'yearMonth'));
    }
}
