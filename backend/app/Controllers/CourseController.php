<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;

class CourseController extends Controller
{
    private Course $model;

    public function __construct()
    {
        $this->checkAuth();
        $this->model = new Course();
    }

    public function index(): void
    {
        $courses = $this->model->all([], 'id DESC');
        $this->view('courses.index', compact('courses'));
    }

    public function create(): void
    {
        $this->view('courses.form', ['course' => null]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/courses');
            return;
        }

        $data = [
            'name' => trim($this->input('name', '')),
            'description' => trim($this->input('description', '')),
            'price' => (float) $this->input('price', 0),
            'duration' => (int) $this->input('duration', 0),
            'status' => (int) $this->input('status', 1),
        ];

        if (empty($data['name'])) {
            $_SESSION['flash_message'] = '课程名称不能为空';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/courses/create');
            return;
        }

        $this->model->create($data);
        $_SESSION['flash_message'] = '课程添加成功';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/courses');
    }

    public function edit(string $id): void
    {
        $course = $this->model->find((int) $id);
        if (!$course) {
            $this->redirect('/courses');
            return;
        }
        $this->view('courses.form', compact('course'));
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/courses');
            return;
        }

        $data = [
            'name' => trim($this->input('name', '')),
            'description' => trim($this->input('description', '')),
            'price' => (float) $this->input('price', 0),
            'duration' => (int) $this->input('duration', 0),
            'status' => (int) $this->input('status', 1),
        ];

        $this->model->update((int) $id, $data);
        $_SESSION['flash_message'] = '课程信息更新成功';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/courses');
    }

    public function delete(string $id): void
    {
        $this->model->delete((int) $id);
        $_SESSION['flash_message'] = '课程已删除';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/courses');
    }
}
