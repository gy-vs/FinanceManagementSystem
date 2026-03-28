<?php
/**
 * Web 路由配置
 */

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\StudentController;
use App\Controllers\EmployeeController;
use App\Controllers\CourseController;
use App\Controllers\FeeController;
use App\Controllers\ExpenseController;
use App\Controllers\ScheduleController;
use App\Controllers\SalaryController;
use App\Controllers\ReportController;

// 首页
$router->get('/', [HomeController::class, 'index']);

// 认证
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

// 学员管理
$router->get('/students', [StudentController::class, 'index']);
$router->get('/students/create', [StudentController::class, 'create']);
$router->post('/students/store', [StudentController::class, 'store']);
$router->get('/students/edit/{id}', [StudentController::class, 'edit']);
$router->post('/students/update/{id}', [StudentController::class, 'update']);
$router->post('/students/delete/{id}', [StudentController::class, 'delete']);

// 员工管理
$router->get('/employees', [EmployeeController::class, 'index']);
$router->get('/employees/create', [EmployeeController::class, 'create']);
$router->post('/employees/store', [EmployeeController::class, 'store']);
$router->get('/employees/edit/{id}', [EmployeeController::class, 'edit']);
$router->post('/employees/update/{id}', [EmployeeController::class, 'update']);
$router->post('/employees/delete/{id}', [EmployeeController::class, 'delete']);

// 课程管理
$router->get('/courses', [CourseController::class, 'index']);
$router->get('/courses/create', [CourseController::class, 'create']);
$router->post('/courses/store', [CourseController::class, 'store']);
$router->get('/courses/edit/{id}', [CourseController::class, 'edit']);
$router->post('/courses/update/{id}', [CourseController::class, 'update']);
$router->post('/courses/delete/{id}', [CourseController::class, 'delete']);

// 收费管理
$router->get('/fees', [FeeController::class, 'index']);
$router->get('/fees/create', [FeeController::class, 'create']);
$router->get('/fees/edit/{id}', [FeeController::class, 'edit']);
$router->post('/fees/store', [FeeController::class, 'store']);
$router->get('/fees/print/{id}', [FeeController::class, 'print']);
$router->get('/fees/types', [FeeController::class, 'types']);
$router->post('/fees/types/store', [FeeController::class, 'storeType']);
$router->post('/fees/delete/{id}', [FeeController::class, 'delete']);

// 支出管理
$router->get('/expenses', [ExpenseController::class, 'index']);
$router->get('/expenses/create', [ExpenseController::class, 'create']);
$router->get('/expenses/edit/{id}', [ExpenseController::class, 'edit']);
$router->post('/expenses/store', [ExpenseController::class, 'store']);
$router->get('/expenses/types', [ExpenseController::class, 'types']);
$router->post('/expenses/types/store', [ExpenseController::class, 'storeType']);
$router->post('/expenses/delete/{id}', [ExpenseController::class, 'delete']);

// 排班管理
$router->get('/schedules', [ScheduleController::class, 'index']);
$router->get('/schedules/create', [ScheduleController::class, 'create']);
$router->get('/schedules/edit/{id}', [ScheduleController::class, 'edit']);
$router->post('/schedules/store', [ScheduleController::class, 'store']);
$router->get('/schedules/calendar', [ScheduleController::class, 'calendar']);
$router->get('/schedules/stats', [ScheduleController::class, 'stats']);
$router->post('/schedules/update/{id}', [ScheduleController::class, 'update']);
$router->post('/schedules/delete/{id}', [ScheduleController::class, 'delete']);

// 工资管理
$router->get('/salaries', [SalaryController::class, 'index']);
$router->get('/salaries/create', [SalaryController::class, 'create']);
$router->post('/salaries/store', [SalaryController::class, 'store']);
$router->get('/salaries/calculate', [SalaryController::class, 'calculate']);
$router->post('/salaries/update/{id}', [SalaryController::class, 'update']);
$router->post('/salaries/pay/{id}', [SalaryController::class, 'pay']);

// 财务报表
$router->get('/reports', [ReportController::class, 'index']);
$router->get('/reports/income', [ReportController::class, 'income']);
$router->get('/reports/expense', [ReportController::class, 'expense']);
$router->get('/reports/profit', [ReportController::class, 'profit']);
$router->get('/reports/export', [ReportController::class, 'export']);
