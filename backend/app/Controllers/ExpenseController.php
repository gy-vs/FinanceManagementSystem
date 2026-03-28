<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Logger;
use App\Core\Validator;

/**
 * 支出管理控制器
 * 处理支出记录的增删改查及类型管理
 */
class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->checkAuth();
    }

    /**
     * 支出记录列表
     */
    public function index(): void
    {
        $db = Database::getInstance();
        
        $search = $this->input('search', '');
        $dateFrom = $this->input('date_from', '');
        $dateTo = $this->input('date_to', '');
        
        $sql = "SELECT e.*, et.name as expense_type_name, u.real_name as created_by_name
                FROM expenses e
                LEFT JOIN expense_types et ON e.expense_type_id = et.id
                LEFT JOIN users u ON e.created_by = u.id
                WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (et.name LIKE ? OR e.description LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        if ($dateFrom) {
            $sql .= " AND e.expense_date >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $sql .= " AND e.expense_date <= ?";
            $params[] = $dateTo;
        }

        $sql .= " ORDER BY e.id DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $records = $stmt->fetchAll();

        $totalAmount = array_sum(array_column($records, 'amount'));

        $this->view('expenses.index', compact('records', 'totalAmount', 'search', 'dateFrom', 'dateTo'));
    }

    /**
     * 新增支出页面
     */
    public function create(): void
    {
        $db = Database::getInstance();
        $expenseTypes = $db->query("SELECT * FROM expense_types ORDER BY id")->fetchAll();
        $record = null;
        $this->view('expenses.form', compact('expenseTypes', 'record'));
    }

    /**
     * 编辑支出页面
     */
    public function edit(string $id): void
    {
        $this->checkRole(['admin', 'finance']);
        
        $db = Database::getInstance();
        $record = $db->query("SELECT * FROM expenses WHERE id = ?", [(int)$id])->fetch();
        
        if (!$record) {
            $_SESSION['flash_message'] = '支出记录不存在';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/expenses');
            return;
        }
        
        $expenseTypes = $db->query("SELECT * FROM expense_types ORDER BY id")->fetchAll();
        
        $this->view('expenses.form', compact('expenseTypes', 'record'));
    }

    /**
     * 保存支出记录（新增/更新）
     */
    public function store(): void
    {
        if (!$this->validatePost('/expenses/create')) {
            return;
        }

        $db = Database::getInstance();
        $id = (int) $this->input('id', 0);

        $validator = Validator::make($_POST)
            ->positiveInt('expense_type_id', '支出类型')
            ->amount('amount', '金额', 0.01, 9999999.99)
            ->date('expense_date', '支出日期');

        if ($validator->fails()) {
            $_SESSION['flash_message'] = $validator->firstError();
            $_SESSION['flash_type'] = 'error';
            $this->redirect($id ? "/expenses/edit/{$id}" : '/expenses/create');
            return;
        }

        $data = [
            'expense_type_id' => (int) $this->input('expense_type_id'),
            'amount' => (float) $this->input('amount', 0),
            'expense_date' => $this->input('expense_date') ?: date('Y-m-d'),
            'description' => trim($this->input('description', '')),
        ];

        if ($id > 0) {
            $this->checkRole(['admin', 'finance']);
            
            $set = implode(' = ?, ', array_keys($data)) . ' = ?';
            $sql = "UPDATE expenses SET {$set} WHERE id = ?";
            $db->prepare($sql)->execute([...array_values($data), $id]);

            Logger::getInstance()->audit('UPDATE_EXPENSE', "expenses:{$id}", $data);
            $_SESSION['flash_message'] = '支出记录更新成功';
        } else {
            $data['created_by'] = $_SESSION['user']['id'] ?? null;
            
            $columns = implode(', ', array_keys($data));
            $placeholders = implode(', ', array_fill(0, count($data), '?'));
            $sql = "INSERT INTO expenses ({$columns}) VALUES ({$placeholders})";
            $db->prepare($sql)->execute(array_values($data));

            $newId = $db->lastInsertId();
            Logger::getInstance()->audit('CREATE_EXPENSE', "expenses:{$newId}", $data);
            $_SESSION['flash_message'] = '支出记录添加成功';
        }

        $_SESSION['flash_type'] = 'success';
        $this->redirect('/expenses');
    }

    /**
     * 删除支出记录
     */
    public function delete(string $id): void
    {
        $this->checkRole(['admin', 'finance']);
        
        if (!$this->validatePost('/expenses')) {
            return;
        }
        
        $db = Database::getInstance();
        $record = $db->query("SELECT * FROM expenses WHERE id = ?", [(int)$id])->fetch();
        
        if ($record) {
            $db->prepare("DELETE FROM expenses WHERE id = ?")->execute([(int) $id]);
            Logger::getInstance()->audit('DELETE_EXPENSE', "expenses:{$id}", $record);
        }
        
        $_SESSION['flash_message'] = '支出记录已删除';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/expenses');
    }

    /**
     * 支出类型管理
     */
    public function types(): void
    {
        $db = Database::getInstance();
        $types = $db->query("SELECT * FROM expense_types ORDER BY id")->fetchAll();
        $this->view('expenses.types', compact('types'));
    }

    /**
     * 添加支出类型
     */
    public function storeType(): void
    {
        if (!$this->validatePost('/expenses/types')) {
            return;
        }

        $validator = Validator::make($_POST)
            ->required('name', '类型名称')
            ->length('name', '类型名称', 1, 50);

        if ($validator->fails()) {
            $_SESSION['flash_message'] = $validator->firstError();
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/expenses/types');
            return;
        }

        $name = trim($this->input('name', ''));
        $description = trim($this->input('description', ''));

        $db = Database::getInstance();
        $db->prepare("INSERT INTO expense_types (name, description) VALUES (?, ?)")->execute([$name, $description]);

        Logger::getInstance()->audit('CREATE_EXPENSE_TYPE', 'expense_types', ['name' => $name]);
        
        $_SESSION['flash_message'] = '支出类型添加成功';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/expenses/types');
    }
}
