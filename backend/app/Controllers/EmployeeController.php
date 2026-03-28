<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Employee;

class EmployeeController extends Controller
{
    private Employee $model;

    public function __construct()
    {
        $this->checkAuth();
        $this->model = new Employee();
    }

    public function index(): void
    {
        $employees = $this->model->all([], 'id DESC');
        $this->view('employees.index', compact('employees'));
    }

    public function create(): void
    {
        $this->view('employees.form', ['employee' => null]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/employees');
            return;
        }

        $data = [
            'name' => trim($this->input('name', '')),
            'phone' => trim($this->input('phone', '')),
            'email' => trim($this->input('email', '')),
            'position' => trim($this->input('position', '')),
            'base_salary' => (float) $this->input('base_salary', 0),
            'hire_date' => $this->input('hire_date') ?: date('Y-m-d'),
            'status' => (int) $this->input('status', 1),
        ];

        if (empty($data['name'])) {
            $_SESSION['flash_message'] = '员工姓名不能为空';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/employees/create');
            return;
        }

        $this->model->create($data);
        $_SESSION['flash_message'] = '员工添加成功';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/employees');
    }

    public function edit(string $id): void
    {
        $employee = $this->model->find((int) $id);
        if (!$employee) {
            $this->redirect('/employees');
            return;
        }
        $this->view('employees.form', compact('employee'));
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/employees');
            return;
        }

        $data = [
            'name' => trim($this->input('name', '')),
            'phone' => trim($this->input('phone', '')),
            'email' => trim($this->input('email', '')),
            'position' => trim($this->input('position', '')),
            'base_salary' => (float) $this->input('base_salary', 0),
            'hire_date' => $this->input('hire_date') ?: null,
            'status' => (int) $this->input('status', 1),
        ];

        $this->model->update((int) $id, $data);
        $_SESSION['flash_message'] = '员工信息更新成功';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/employees');
    }

    public function delete(string $id): void
    {
        $this->model->delete((int) $id);
        $_SESSION['flash_message'] = '员工已删除';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/employees');
    }
}
