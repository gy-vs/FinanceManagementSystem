<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class HomeController extends Controller
{
    public function index(): void
    {
        if (!$this->session('user')) {
            $this->redirect('/login');
            return;
        }

        $db = Database::getInstance();
        
        // 统计数据
        $stats = [
            'students' => $db->query("SELECT COUNT(*) FROM students WHERE status = 'active'")->fetchColumn(),
            'employees' => $db->query("SELECT COUNT(*) FROM employees WHERE status = 1")->fetchColumn(),
            'courses' => $db->query("SELECT COUNT(*) FROM courses WHERE status = 1")->fetchColumn(),
        ];

        // 本月收入
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $stats['monthIncome'] = $db->query(
            "SELECT COALESCE(SUM(amount), 0) FROM fee_records WHERE payment_date BETWEEN ? AND ?",
            [$monthStart, $monthEnd]
        )->fetchColumn();

        // 本月支出
        $stats['monthExpense'] = $db->query(
            "SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE expense_date BETWEEN ? AND ?",
            [$monthStart, $monthEnd]
        )->fetchColumn();

        // 本月工资支出
        $currentMonth = date('Y-m');
        $stats['monthSalary'] = $db->query(
            "SELECT COALESCE(SUM(actual_salary), 0) FROM salaries WHERE `year_month` = ? AND status = 'paid'",
            [$currentMonth]
        )->fetchColumn();

        // 最近收费记录
        $recentFees = $db->query(
            "SELECT f.*, s.name as student_name, ft.name as fee_type_name 
             FROM fee_records f 
             LEFT JOIN students s ON f.student_id = s.id 
             LEFT JOIN fee_types ft ON f.fee_type_id = ft.id 
             ORDER BY f.created_at DESC LIMIT 5"
        )->fetchAll();

        // 最近支出
        $recentExpenses = $db->query(
            "SELECT e.*, et.name as expense_type_name 
             FROM expenses e 
             LEFT JOIN expense_types et ON e.expense_type_id = et.id 
             ORDER BY e.created_at DESC LIMIT 5"
        )->fetchAll();

        $this->view('dashboard', compact('stats', 'recentFees', 'recentExpenses'));
    }
}
