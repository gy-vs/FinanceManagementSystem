<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Logger;
use App\Core\Validator;
use App\Models\Student;

/**
 * 收费管理控制器
 * 处理收费记录的增删改查、类型管理、收费单打印等功能
 */
class FeeController extends Controller
{
    public function __construct()
    {
        $this->checkAuth();
    }

    /**
     * 收费记录列表
     */
    public function index(): void
    {
        $db = Database::getInstance();
        
        $search = $this->input('search', '');
        $dateFrom = $this->input('date_from', '');
        $dateTo = $this->input('date_to', '');
        
        $sql = "SELECT f.*, s.name as student_name, ft.name as fee_type_name, u.real_name as created_by_name
                FROM fee_records f
                LEFT JOIN students s ON f.student_id = s.id
                LEFT JOIN fee_types ft ON f.fee_type_id = ft.id
                LEFT JOIN users u ON f.created_by = u.id
                WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND s.name LIKE ?";
            $params[] = "%{$search}%";
        }
        if ($dateFrom) {
            $sql .= " AND f.payment_date >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $sql .= " AND f.payment_date <= ?";
            $params[] = $dateTo;
        }

        $sql .= " ORDER BY f.id DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $records = $stmt->fetchAll();

        $totalAmount = array_sum(array_column($records, 'amount'));

        $this->view('fees.index', compact('records', 'totalAmount', 'search', 'dateFrom', 'dateTo'));
    }

    /**
     * 新增收费页面
     */
    public function create(): void
    {
        $db = Database::getInstance();
        
        $students = (new Student())->all(['status' => 'active'], 'name ASC');
        $feeTypes = $db->query("SELECT * FROM fee_types ORDER BY id")->fetchAll();
        $record = null;
        
        $this->view('fees.form', compact('students', 'feeTypes', 'record'));
    }

    /**
     * 编辑收费页面
     */
    public function edit(string $id): void
    {
        $this->checkRole(['admin', 'finance']);
        
        $db = Database::getInstance();
        $record = $db->query("SELECT * FROM fee_records WHERE id = ?", [(int)$id])->fetch();
        
        if (!$record) {
            $_SESSION['flash_message'] = '收费记录不存在';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/fees');
            return;
        }
        
        $students = (new Student())->all(['status' => 'active'], 'name ASC');
        $feeTypes = $db->query("SELECT * FROM fee_types ORDER BY id")->fetchAll();
        
        $this->view('fees.form', compact('students', 'feeTypes', 'record'));
    }

    /**
     * 保存收费记录（新增/更新）
     */
    public function store(): void
    {
        if (!$this->validatePost('/fees/create')) {
            return;
        }

        $db = Database::getInstance();
        $id = (int) $this->input('id', 0);

        $validator = Validator::make($_POST)
            ->positiveInt('student_id', '学员')
            ->positiveInt('fee_type_id', '收费类型')
            ->amount('amount', '金额', 0.01, 9999999.99)
            ->date('payment_date', '支付日期')
            ->in('payment_method', '支付方式', ['cash', 'wechat', 'alipay', 'bank', 'other']);

        if ($validator->fails()) {
            $_SESSION['flash_message'] = $validator->firstError();
            $_SESSION['flash_type'] = 'error';
            $this->redirect($id ? "/fees/edit/{$id}" : '/fees/create');
            return;
        }

        $data = [
            'student_id' => (int) $this->input('student_id'),
            'fee_type_id' => (int) $this->input('fee_type_id'),
            'amount' => (float) $this->input('amount', 0),
            'payment_method' => $this->input('payment_method', 'cash'),
            'payment_date' => $this->input('payment_date') ?: date('Y-m-d'),
            'remark' => trim($this->input('remark', '')),
        ];

        if ($id > 0) {
            $this->checkRole(['admin', 'finance']);
            
            $set = implode(' = ?, ', array_keys($data)) . ' = ?';
            $sql = "UPDATE fee_records SET {$set} WHERE id = ?";
            $db->prepare($sql)->execute([...array_values($data), $id]);

            Logger::getInstance()->audit('UPDATE_FEE', "fee_records:{$id}", $data);
            $_SESSION['flash_message'] = '收费记录更新成功';
        } else {
            $data['created_by'] = $_SESSION['user']['id'] ?? null;
            
            $columns = implode(', ', array_keys($data));
            $placeholders = implode(', ', array_fill(0, count($data), '?'));
            $sql = "INSERT INTO fee_records ({$columns}) VALUES ({$placeholders})";
            $db->prepare($sql)->execute(array_values($data));

            $newId = $db->lastInsertId();
            Logger::getInstance()->audit('CREATE_FEE', "fee_records:{$newId}", $data);
            $_SESSION['flash_message'] = '收费记录添加成功';
        }

        $_SESSION['flash_type'] = 'success';
        $this->redirect('/fees');
    }

    /**
     * 删除收费记录
     */
    public function delete(string $id): void
    {
        $this->checkRole(['admin', 'finance']);
        
        if (!$this->validatePost('/fees')) {
            return;
        }
        
        $db = Database::getInstance();
        $record = $db->query("SELECT * FROM fee_records WHERE id = ?", [(int)$id])->fetch();
        
        if ($record) {
            $db->prepare("DELETE FROM fee_records WHERE id = ?")->execute([(int) $id]);
            Logger::getInstance()->audit('DELETE_FEE', "fee_records:{$id}", $record);
        }
        
        $_SESSION['flash_message'] = '收费记录已删除';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/fees');
    }

    /**
     * 打印收费凭证
     */
    public function print(string $id): void
    {
        $db = Database::getInstance();
        
        $record = $db->query(
            "SELECT f.*, s.name as student_name, s.phone as student_phone,
                    ft.name as fee_type_name, u.real_name as created_by_name,
                    c.name as course_name
             FROM fee_records f
             LEFT JOIN students s ON f.student_id = s.id
             LEFT JOIN fee_types ft ON f.fee_type_id = ft.id
             LEFT JOIN users u ON f.created_by = u.id
             LEFT JOIN courses c ON s.course_id = c.id
             WHERE f.id = ?",
            [(int)$id]
        )->fetch();
        
        if (!$record) {
            $_SESSION['flash_message'] = '收费记录不存在';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/fees');
            return;
        }

        Logger::getInstance()->info('打印收费凭证', ['fee_id' => $id]);
        
        $this->view('fees.print', compact('record'));
    }

    /**
     * 收费类型管理
     */
    public function types(): void
    {
        $db = Database::getInstance();
        $types = $db->query("SELECT * FROM fee_types ORDER BY id")->fetchAll();
        $this->view('fees.types', compact('types'));
    }

    /**
     * 添加收费类型
     */
    public function storeType(): void
    {
        if (!$this->validatePost('/fees/types')) {
            return;
        }

        $validator = Validator::make($_POST)
            ->required('name', '类型名称')
            ->length('name', '类型名称', 1, 50);

        if ($validator->fails()) {
            $_SESSION['flash_message'] = $validator->firstError();
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/fees/types');
            return;
        }

        $name = trim($this->input('name', ''));
        $description = trim($this->input('description', ''));

        $db = Database::getInstance();
        $db->prepare("INSERT INTO fee_types (name, description) VALUES (?, ?)")->execute([$name, $description]);

        Logger::getInstance()->audit('CREATE_FEE_TYPE', 'fee_types', ['name' => $name]);
        
        $_SESSION['flash_message'] = '收费类型添加成功';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/fees/types');
    }
}
