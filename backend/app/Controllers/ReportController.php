<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->checkAuth();
    }

    public function index(): void
    {
        $db = Database::getInstance();
        
        $year = $this->input('year', date('Y'));

        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $yearMonth = $year . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
            $monthStart = $yearMonth . '-01';
            $monthEnd = date('Y-m-t', strtotime($monthStart));
            $monthEndDateTime = $monthEnd . ' 23:59:59';

            $income = $db->prepare("SELECT COALESCE(SUM(amount), 0) FROM fee_records WHERE payment_date BETWEEN ? AND ?");
            $income->execute([$monthStart, $monthEndDateTime]);
            $incomeAmount = $income->fetchColumn();

            $expense = $db->prepare("SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE expense_date BETWEEN ? AND ?");
            $expense->execute([$monthStart, $monthEnd]);
            $expenseAmount = $expense->fetchColumn();

            $salary = $db->prepare("SELECT COALESCE(SUM(actual_salary), 0) FROM salaries WHERE `year_month` = ? AND status = 'paid'");
            $salary->execute([$yearMonth]);
            $salaryAmount = $salary->fetchColumn();

            $monthlyData[] = [
                'month' => $m,
                'label' => $m . '月',
                'income' => (float) $incomeAmount,
                'expense' => (float) $expenseAmount + (float) $salaryAmount,
                'salary' => (float) $salaryAmount,
                'profit' => (float) $incomeAmount - (float) $expenseAmount - (float) $salaryAmount,
            ];
        }

        $totalIncome = array_sum(array_column($monthlyData, 'income'));
        $totalExpense = array_sum(array_column($monthlyData, 'expense'));
        $totalProfit = array_sum(array_column($monthlyData, 'profit'));

        $this->view('reports.index', compact('monthlyData', 'year', 'totalIncome', 'totalExpense', 'totalProfit'));
    }

    public function income(): void
    {
        $db = Database::getInstance();
        
        $dateFrom = $this->input('date_from', date('Y-m-01'));
        $dateTo = $this->input('date_to', date('Y-m-d'));
        $dateToDateTime = $dateTo . ' 23:59:59';

        $sql = "SELECT ft.name as type_name, 
                       COUNT(f.id) as count,
                       SUM(f.amount) as total
                FROM fee_records f
                LEFT JOIN fee_types ft ON f.fee_type_id = ft.id
                WHERE f.payment_date BETWEEN ? AND ?
                GROUP BY ft.id, ft.name
                ORDER BY total DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$dateFrom, $dateToDateTime]);
        $incomeByType = $stmt->fetchAll();

        $totalIncome = array_sum(array_column($incomeByType, 'total'));

        $this->view('reports.income', compact('incomeByType', 'totalIncome', 'dateFrom', 'dateTo'));
    }

    public function expense(): void
    {
        $db = Database::getInstance();
        
        $dateFrom = $this->input('date_from', date('Y-m-01'));
        $dateTo = $this->input('date_to', date('Y-m-d'));

        $sql = "SELECT et.name as type_name,
                       COUNT(e.id) as count,
                       SUM(e.amount) as total
                FROM expenses e
                LEFT JOIN expense_types et ON e.expense_type_id = et.id
                WHERE e.expense_date BETWEEN ? AND ?
                GROUP BY et.id, et.name
                ORDER BY total DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$dateFrom, $dateTo]);
        $expenseByType = $stmt->fetchAll();

        $totalExpense = array_sum(array_column($expenseByType, 'total'));

        $yearMonth = date('Y-m', strtotime($dateFrom));
        $salary = $db->prepare("SELECT COALESCE(SUM(actual_salary), 0) FROM salaries WHERE `year_month` = ? AND status = 'paid'");
        $salary->execute([$yearMonth]);
        $totalSalary = $salary->fetchColumn();

        $this->view('reports.expense', compact('expenseByType', 'totalExpense', 'totalSalary', 'dateFrom', 'dateTo'));
    }

    public function profit(): void
    {
        $db = Database::getInstance();
        
        $dateFrom = $this->input('date_from', date('Y-01-01'));
        $dateTo = $this->input('date_to', date('Y-m-d'));
        $dateToDateTime = $dateTo . ' 23:59:59';

        $income = $db->prepare("SELECT COALESCE(SUM(amount), 0) FROM fee_records WHERE payment_date BETWEEN ? AND ?");
        $income->execute([$dateFrom, $dateToDateTime]);
        $totalIncome = (float) $income->fetchColumn();

        $expense = $db->prepare("SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE expense_date BETWEEN ? AND ?");
        $expense->execute([$dateFrom, $dateTo]);
        $totalExpense = (float) $expense->fetchColumn();

        $startMonth = date('Y-m', strtotime($dateFrom));
        $endMonth = date('Y-m', strtotime($dateTo));
        
        $salary = $db->prepare("SELECT COALESCE(SUM(actual_salary), 0) FROM salaries WHERE `year_month` BETWEEN ? AND ? AND status = 'paid'");
        $salary->execute([$startMonth, $endMonth]);
        $totalSalary = (float) $salary->fetchColumn();

        $totalCost = $totalExpense + $totalSalary;
        $profit = $totalIncome - $totalCost;
        $profitRate = $totalIncome > 0 ? $profit / $totalIncome * 100 : 0;

        $this->view('reports.profit', compact('totalIncome', 'totalExpense', 'totalSalary', 'totalCost', 'profit', 'profitRate', 'dateFrom', 'dateTo'));
    }

    public function export(): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=financial_report_' . date('Y-m-d') . '.csv');
        
        echo "\xEF\xBB\xBF";

        $db = Database::getInstance();
        $year = date('Y');

        echo "月份,收入,支出,工资,利润\n";

        for ($m = 1; $m <= 12; $m++) {
            $yearMonth = $year . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
            $monthStart = $yearMonth . '-01';
            $monthEnd = date('Y-m-t', strtotime($monthStart));
            $monthEndDateTime = $monthEnd . ' 23:59:59';

            $income = $db->prepare("SELECT COALESCE(SUM(amount), 0) FROM fee_records WHERE payment_date BETWEEN ? AND ?");
            $income->execute([$monthStart, $monthEndDateTime]);
            $incomeAmount = $income->fetchColumn();

            $expense = $db->prepare("SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE expense_date BETWEEN ? AND ?");
            $expense->execute([$monthStart, $monthEnd]);
            $expenseAmount = $expense->fetchColumn();

            $salary = $db->prepare("SELECT COALESCE(SUM(actual_salary), 0) FROM salaries WHERE `year_month` = ? AND status = 'paid'");
            $salary->execute([$yearMonth]);
            $salaryAmount = $salary->fetchColumn();

            $profit = $incomeAmount - $expenseAmount - $salaryAmount;

            echo "{$m}月,{$incomeAmount},{$expenseAmount},{$salaryAmount},{$profit}\n";
        }

        exit;
    }
}
