<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Student;
use App\Models\Course;

class StudentController extends Controller
{
    private Student $studentModel;
    private Course $courseModel;

    public function __construct()
    {
        $this->checkAuth();
        $this->studentModel = new Student();
        $this->courseModel = new Course();
    }

    public function index(): void
    {
        $search = $this->input('search', '');
        $status = $this->input('status', '');
        
        $students = $this->studentModel->getAllWithCourse($search, $status);
        $stats = $this->studentModel->getStats();
        
        $this->view('students.index', compact('students', 'stats', 'search', 'status'));
    }

    public function create(): void
    {
        $courses = $this->courseModel->getAllActive();
        $this->view('students.form', ['courses' => $courses, 'student' => null]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/students');
            return;
        }

        $data = [
            'name' => trim($this->input('name', '')),
            'phone' => trim($this->input('phone', '')),
            'email' => trim($this->input('email', '')),
            'gender' => $this->input('gender', 'other'),
            'birthday' => $this->input('birthday') ?: null,
            'course_id' => $this->input('course_id') ?: null,
            'enroll_date' => $this->input('enroll_date') ?: date('Y-m-d'),
            'status' => $this->input('status', 'active'),
            'remaining_hours' => (float) $this->input('remaining_hours', 0),
            'remark' => trim($this->input('remark', '')),
        ];

        if (empty($data['name'])) {
            $_SESSION['flash_message'] = '学员姓名不能为空';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/students/create');
            return;
        }

        $this->studentModel->create($data);
        
        $_SESSION['flash_message'] = '学员添加成功';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/students');
    }

    public function edit(string $id): void
    {
        $student = $this->studentModel->find((int) $id);
        if (!$student) {
            $this->redirect('/students');
            return;
        }

        $courses = $this->courseModel->getAllActive();
        $this->view('students.form', compact('student', 'courses'));
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/students');
            return;
        }

        $data = [
            'name' => trim($this->input('name', '')),
            'phone' => trim($this->input('phone', '')),
            'email' => trim($this->input('email', '')),
            'gender' => $this->input('gender', 'other'),
            'birthday' => $this->input('birthday') ?: null,
            'course_id' => $this->input('course_id') ?: null,
            'enroll_date' => $this->input('enroll_date') ?: null,
            'status' => $this->input('status', 'active'),
            'remaining_hours' => (float) $this->input('remaining_hours', 0),
            'remark' => trim($this->input('remark', '')),
        ];

        $this->studentModel->update((int) $id, $data);
        
        $_SESSION['flash_message'] = '学员信息更新成功';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/students');
    }

    public function delete(string $id): void
    {
        $this->studentModel->delete((int) $id);
        
        $_SESSION['flash_message'] = '学员已删除';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/students');
    }
}
