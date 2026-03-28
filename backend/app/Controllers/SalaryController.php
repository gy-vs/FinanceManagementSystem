<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Logger;
use App\Core\Validator;
use App\Models\Employee;

/**
 * 工资管理控制器
 * 处理员工工资录入、发放、课时核算等功能
 * 工资计算公式: 实发工资 = 基本工资 + 奖金 + 课时费 - 扣款
 */
class SalaryController extends Controller
{
    public function __construct()
    {
        $this->checkAuth();
    }

    public function index(): void
    {
        $db = Database::getInstance();
        
        $yearMonth = $this->input('month', date('Y-m'));
        
        $sql = "SELECT s.*, e.name as employee_name, e.position
                FROM salaries s
                LEFT JOIN employees e ON s.employee_id = e.id
                WHERE s.`year_month` = ?
                ORDER BY e.name";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$yearMonth]);
        $salaries = $stmt->fetchAll();

        $totalSalary = array_sum(array_column($salaries, 'actual_salary'));
        $paidCount = count(array_filter($salaries, fn($s) => $s['status'] === 'paid'));

        $this->view('salaries.index', compact('salaries', 'yearMonth', 'totalSalary', 'paidCount'));
    }

    public function create(): void
    {
        $employees = (new Employee())->getAllActive();
        $yearMonth = $this->input('month', date('Y-m'));
        $this->view('salaries.form', compact('employees', 'yearMonth'));
    }

    /**
     * 保存工资记录
     * 自动计算课时费并汇总应发/实发金额
     */
    public function store(): void
    {
        if (!$this->validatePost('/salaries/create')) {
            return;
        }

        $db = Database::getInstance();

        $validator = Validator::make($_POST)
            ->positiveInt('employee_id', '员工')
            ->amount('base_salary', '基本工资', 0, 999999.99)
            ->amount('bonus', '奖金', 0, 999999.99)
            ->amount('deduction', '扣款', 0, 999999.99)
            ->amount('hourly_rate', '课时费单价', 0, 9999.99);

        if ($validator->fails()) {
            $_SESSION['flash_message'] = $validator->firstError();
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/salaries/create');
            return;
        }

        $employeeId = (int) $this->input('employee_id');
        $yearMonth = $this->input('year_month') ?: date('Y-m');
        
        $employee = (new Employee())->find($employeeId);
        if (!$employee) {
            $_SESSION['flash_message'] = '员工不存在';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/salaries/create');
            return;
        }

        $teachingHours = (new Employee())->getTeachingHours($employeeId, $yearMonth);
        $hourlyRate = (float) $this->input('hourly_rate', 50);
        $teachingFee = $teachingHours * $hourlyRate;

        $baseSalary = (float) $this->input('base_salary', $employee['base_salary']);
        $bonus = (float) $this->input('bonus', 0);
        $deduction = (float) $this->input('deduction', 0);
        
        $totalSalary = $baseSalary + $bonus + $teachingFee;
        $actualSalary = $totalSalary - $deduction;

        // 业务校验：扣款不能超过应发工资
        if ($deduction > $totalSalary) {
            $_SESSION['flash_message'] = '扣款金额不能超过应发工资（¥' . number_format($totalSalary, 2) . '）';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/salaries/create?month=' . $yearMonth);
            return;
        }

        // 业务校验：实发工资不能为负数
        if ($actualSalary < 0) {
            $_SESSION['flash_message'] = '实发工资不能为负数';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/salaries/create?month=' . $yearMonth);
            return;
        }

        $data = [
            'employee_id' => $employeeId,
            'year_month' => $yearMonth,
            'base_salary' => $baseSalary,
            'bonus' => $bonus,
            'deduction' => $deduction,
            'teaching_hours' => $teachingHours,
            'hourly_rate' => $hourlyRate,
            'teaching_fee' => $teachingFee,
            'total_salary' => $totalSalary,
            'actual_salary' => $actualSalary,
            'status' => 'pending',
            'remark' => trim($this->input('remark', '')),
            'created_by' => $_SESSION['user']['id'] ?? null,
        ];

        $existing = $db->prepare("SELECT id FROM salaries WHERE employee_id = ? AND `year_month` = ?");
        $existing->execute([$employeeId, $yearMonth]);
        if ($existing->fetch()) {
            $_SESSION['flash_message'] = '该员工本月工资已录入';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/salaries/create');
            return;
        }

        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO salaries ({$columns}) VALUES ({$placeholders})";
        $db->prepare($sql)->execute(array_values($data));

        $newId = $db->lastInsertId();
        Logger::getInstance()->audit('CREATE_SALARY', "salaries:{$newId}", [
            'employee_id' => $employeeId,
            'year_month' => $yearMonth,
            'actual_salary' => $actualSalary
        ]);

        $_SESSION['flash_message'] = '工资记录添加成功';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/salaries?month=' . $yearMonth);
    }

    /**
     * 发放工资
     * 将工资状态标记为已发放并记录发放日期
     */
    public function pay(string $id): void
    {
        $this->checkRole(['admin', 'finance']);
        
        if (!$this->validatePost('/salaries')) {
            return;
        }
        
        $db = Database::getInstance();
        $salary = $db->query("SELECT * FROM salaries WHERE id = ?", [(int)$id])->fetch();
        
        if ($salary) {
            $db->prepare("UPDATE salaries SET status = 'paid', paid_date = ? WHERE id = ?")
               ->execute([date('Y-m-d'), (int) $id]);
               
            Logger::getInstance()->audit('PAY_SALARY', "salaries:{$id}", [
                'employee_id' => $salary['employee_id'],
                'actual_salary' => $salary['actual_salary']
            ]);
        }

        $_SESSION['flash_message'] = '工资已标记为已发放';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/salaries');
    }

    public function calculate(): void
    {
        $db = Database::getInstance();
        $employees = (new Employee())->getAllActive();
        $yearMonth = $this->input('month', date('Y-m'));
        
        $calculations = [];
        foreach ($employees as $emp) {
            $hours = (new Employee())->getTeachingHours($emp['id'], $yearMonth);
            $calculations[] = [
                'employee' => $emp,
                'teaching_hours' => $hours,
            ];
        }

        $this->view('salaries.calculate', compact('calculations', 'yearMonth'));
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/salaries');
            return;
        }

        $db = Database::getInstance();
        
        $bonus = (float) $this->input('bonus', 0);
        $deduction = (float) $this->input('deduction', 0);
        $remark = trim($this->input('remark', ''));

        $salary = $db->prepare("SELECT * FROM salaries WHERE id = ?")->execute([(int) $id])->fetch();
        
        $totalSalary = $salary['base_salary'] + $bonus + $salary['teaching_fee'];
        $actualSalary = $totalSalary - $deduction;

        $db->prepare("UPDATE salaries SET bonus = ?, deduction = ?, total_salary = ?, actual_salary = ?, remark = ? WHERE id = ?")
           ->execute([$bonus, $deduction, $totalSalary, $actualSalary, $remark, (int) $id]);

        $_SESSION['flash_message'] = '工资记录已更新';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/salaries');
    }
}
