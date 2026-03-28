-- 培训机构财务管理系统 - 数据库初始化脚本
-- TFS (Training Finance System)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- 系统用户表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `real_name` VARCHAR(50) NOT NULL,
    `role` ENUM('admin', 'finance', 'teacher') DEFAULT 'teacher',
    `status` TINYINT(1) DEFAULT 1 COMMENT '1:启用 0:禁用',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 课程表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `courses` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) DEFAULT 0.00,
    `duration` INT DEFAULT 0 COMMENT '课时数',
    `status` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 学员表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `students` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `gender` ENUM('male', 'female', 'other') DEFAULT 'other',
    `birthday` DATE,
    `course_id` INT UNSIGNED,
    `enroll_date` DATE,
    `status` ENUM('active', 'suspended', 'graduated') DEFAULT 'active',
    `remaining_hours` DECIMAL(8,2) DEFAULT 0.00 COMMENT '剩余课时',
    `remark` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 员工表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `employees` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `position` VARCHAR(50) COMMENT '职位',
    `base_salary` DECIMAL(10,2) DEFAULT 0.00 COMMENT '基本工资',
    `hire_date` DATE,
    `status` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 收费类型表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `fee_types` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `description` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 收费记录表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `fee_records` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT UNSIGNED NOT NULL,
    `fee_type_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `payment_method` ENUM('cash', 'wechat', 'alipay', 'bank', 'other') DEFAULT 'cash',
    `payment_date` DATETIME NOT NULL,
    `remark` TEXT,
    `created_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`fee_type_id`) REFERENCES `fee_types`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 支出类型表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `expense_types` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `description` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 支出记录表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `expenses` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `expense_type_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `expense_date` DATE NOT NULL,
    `description` TEXT,
    `created_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`expense_type_id`) REFERENCES `expense_types`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 排班表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `schedules` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `employee_id` INT UNSIGNED NOT NULL,
    `course_id` INT UNSIGNED NOT NULL,
    `schedule_date` DATE NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `hours` DECIMAL(4,2) COMMENT '课时数',
    `status` ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    `remark` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 工资表
-- ----------------------------
CREATE TABLE IF NOT EXISTS `salaries` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `employee_id` INT UNSIGNED NOT NULL,
    `year_month` VARCHAR(7) NOT NULL COMMENT '年月 YYYY-MM',
    `base_salary` DECIMAL(10,2) DEFAULT 0.00 COMMENT '基本工资',
    `bonus` DECIMAL(10,2) DEFAULT 0.00 COMMENT '奖金/绩效',
    `deduction` DECIMAL(10,2) DEFAULT 0.00 COMMENT '扣款',
    `teaching_hours` DECIMAL(8,2) DEFAULT 0.00 COMMENT '授课课时',
    `hourly_rate` DECIMAL(8,2) DEFAULT 0.00 COMMENT '课时费单价',
    `teaching_fee` DECIMAL(10,2) DEFAULT 0.00 COMMENT '课时费总计',
    `total_salary` DECIMAL(10,2) DEFAULT 0.00 COMMENT '应发工资',
    `actual_salary` DECIMAL(10,2) DEFAULT 0.00 COMMENT '实发工资',
    `status` ENUM('pending', 'paid') DEFAULT 'pending',
    `paid_date` DATE,
    `remark` TEXT,
    `created_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    UNIQUE KEY `unique_employee_month` (`employee_id`, `year_month`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 初始数据
-- ----------------------------

-- 管理员账户 (密码: admin123)
INSERT INTO `users` (`username`, `password`, `real_name`, `role`) VALUES
('admin', '$2y$12$d.E6IS2u1hKFChdFw3.vReitUR7qjcaG.RZguTqvaLEz5rAFq6sRu', '系统管理员', 'admin');

-- 收费类型
INSERT INTO `fee_types` (`name`, `description`) VALUES
('学费', '课程学费'),
('教材费', '教材资料费用'),
('报名费', '报名注册费'),
('其他', '其他收费项目');

-- 支出类型
INSERT INTO `expense_types` (`name`, `description`) VALUES
('房租', '场地租金'),
('水电', '水电费用'),
('办公用品', '办公耗材'),
('设备采购', '教学设备'),
('市场推广', '广告宣传费用'),
('其他', '其他支出');

-- 示例课程
INSERT INTO `courses` (`name`, `description`, `price`, `duration`) VALUES
('初级英语', '零基础英语入门课程', 3000.00, 48),
('中级英语', '英语进阶提升课程', 4500.00, 60),
('高级英语', '英语高级强化课程', 6000.00, 72),
('少儿英语', '3-12岁儿童英语启蒙', 2500.00, 36),
('商务英语', '职场商务英语沟通', 5500.00, 48);

-- 示例员工
INSERT INTO `employees` (`name`, `phone`, `email`, `position`, `base_salary`, `hire_date`, `status`) VALUES
('张明', '13800138001', 'zhangming@example.com', '英语教师', 6000.00, '2024-01-15', 1),
('李华', '13800138002', 'lihua@example.com', '英语教师', 5500.00, '2024-03-01', 1),
('王芳', '13800138003', 'wangfang@example.com', '课程顾问', 4500.00, '2024-02-20', 1),
('陈强', '13800138004', 'chenqiang@example.com', '英语教师', 6500.00, '2023-09-01', 1),
('刘洋', '13800138005', 'liuyang@example.com', '前台接待', 4000.00, '2024-06-01', 1),
('赵雪', '13800138006', 'zhaoxue@example.com', '市场专员', 4500.00, '2024-04-15', 1),
('周杰', '13800138007', 'zhoujie@example.com', '英语教师', 5800.00, '2024-05-10', 1),
('吴敏', '13800138008', 'wumin@example.com', '教务主管', 7000.00, '2023-06-01', 1);

-- 示例学员
INSERT INTO `students` (`name`, `phone`, `email`, `gender`, `birthday`, `course_id`, `enroll_date`, `status`, `remaining_hours`, `remark`) VALUES
('小明', '13900139001', 'xiaoming@example.com', 'male', '2015-03-15', 4, '2026-01-10', 'active', 28.00, '活泼好动，喜欢互动教学'),
('小红', '13900139002', 'xiaohong@example.com', 'female', '2014-08-22', 4, '2026-01-15', 'active', 32.00, '学习认真'),
('张伟', '13900139003', 'zhangwei@example.com', 'male', '1995-05-10', 1, '2026-02-01', 'active', 40.00, '零基础学员'),
('李娜', '13900139004', 'lina@example.com', 'female', '1992-11-28', 2, '2025-11-20', 'active', 35.00, '有一定基础'),
('王磊', '13900139005', 'wanglei@example.com', 'male', '1988-07-03', 5, '2026-01-05', 'active', 42.00, '外企员工，需要商务英语'),
('陈婷', '13900139006', 'chenting@example.com', 'female', '2016-01-20', 4, '2026-02-10', 'active', 30.00, '家长希望培养英语兴趣'),
('刘强', '13900139007', 'liuqiang@example.com', 'male', '1990-09-15', 3, '2025-10-01', 'active', 50.00, '准备出国留学'),
('赵敏', '13900139008', 'zhaomin@example.com', 'female', '1993-04-08', 2, '2025-12-15', 'active', 25.00, ''),
('周洋', '13900139009', 'zhouyang@example.com', 'male', '2013-12-25', 4, '2026-01-20', 'active', 20.00, ''),
('吴静', '13900139010', 'wujing@example.com', 'female', '1991-06-18', 1, '2026-02-15', 'active', 45.00, '想提升口语能力');

-- 示例收费记录
INSERT INTO `fee_records` (`student_id`, `fee_type_id`, `amount`, `payment_method`, `payment_date`, `remark`, `created_by`) VALUES
(1, 1, 2500.00, 'wechat', '2026-01-10 09:30:00', '少儿英语学费', 1),
(2, 1, 2500.00, 'alipay', '2026-01-15 14:20:00', '少儿英语学费', 1),
(3, 1, 3000.00, 'bank', '2026-02-01 10:15:00', '初级英语学费', 1),
(4, 1, 4500.00, 'wechat', '2025-11-20 16:45:00', '中级英语学费', 1),
(5, 1, 5500.00, 'bank', '2026-01-05 11:00:00', '商务英语学费', 1),
(6, 1, 2500.00, 'cash', '2026-02-10 09:00:00', '少儿英语学费', 1),
(7, 1, 6000.00, 'bank', '2025-10-01 15:30:00', '高级英语学费', 1),
(1, 2, 200.00, 'wechat', '2026-01-10 09:35:00', '教材费', 1),
(3, 2, 150.00, 'cash', '2026-02-01 10:20:00', '教材费', 1),
(5, 2, 300.00, 'alipay', '2026-01-05 11:10:00', '商务英语教材', 1),
(8, 1, 4500.00, 'wechat', '2025-12-15 13:50:00', '中级英语学费', 1),
(10, 1, 3000.00, 'alipay', '2026-02-15 17:30:00', '初级英语学费', 1);

-- 示例支出记录
INSERT INTO `expenses` (`expense_type_id`, `amount`, `expense_date`, `description`, `created_by`) VALUES
(1, 15000.00, '2026-01-01', '1月份场地租金', 1),
(2, 1200.00, '2026-01-15', '1月份水电费', 1),
(3, 500.00, '2026-01-20', '办公用品采购', 1),
(5, 3000.00, '2026-01-25', '线上广告投放', 1),
(1, 15000.00, '2026-02-01', '2月份场地租金', 1),
(2, 1100.00, '2026-02-15', '2月份水电费', 1),
(4, 8000.00, '2026-02-20', '投影仪设备采购', 1),
(3, 350.00, '2026-02-25', '打印纸、笔等耗材', 1),
(5, 2000.00, '2026-03-01', '地推活动费用', 1),
(6, 600.00, '2026-02-28', '员工团建餐费', 1);

-- 示例排班记录
INSERT INTO `schedules` (`employee_id`, `course_id`, `schedule_date`, `start_time`, `end_time`, `hours`, `status`, `remark`) VALUES
(1, 1, '2026-03-01', '09:00:00', '11:00:00', 2.00, 'completed', '初级英语上午班'),
(1, 2, '2026-03-01', '14:00:00', '16:00:00', 2.00, 'completed', '中级英语下午班'),
(2, 4, '2026-03-01', '10:00:00', '11:30:00', 1.50, 'completed', '少儿英语'),
(4, 3, '2026-03-01', '19:00:00', '21:00:00', 2.00, 'completed', '高级英语晚班'),
(7, 5, '2026-03-02', '09:00:00', '11:00:00', 2.00, 'completed', '商务英语'),
(1, 1, '2026-03-02', '14:00:00', '16:00:00', 2.00, 'completed', ''),
(2, 4, '2026-03-02', '10:00:00', '11:30:00', 1.50, 'completed', ''),
(4, 2, '2026-03-03', '09:00:00', '11:00:00', 2.00, 'scheduled', ''),
(7, 5, '2026-03-03', '14:00:00', '16:00:00', 2.00, 'scheduled', ''),
(1, 3, '2026-03-03', '19:00:00', '21:00:00', 2.00, 'scheduled', '');

-- 示例工资记录 (2026年2月)
INSERT INTO `salaries` (`employee_id`, `year_month`, `base_salary`, `bonus`, `deduction`, `teaching_hours`, `hourly_rate`, `teaching_fee`, `total_salary`, `actual_salary`, `status`, `paid_date`, `remark`, `created_by`) VALUES
(1, '2026-02', 6000.00, 500.00, 0.00, 40.00, 80.00, 3200.00, 9700.00, 9700.00, 'paid', '2026-03-01', '2月工资', 1),
(2, '2026-02', 5500.00, 300.00, 0.00, 32.00, 70.00, 2240.00, 8040.00, 8040.00, 'paid', '2026-03-01', '2月工资', 1),
(4, '2026-02', 6500.00, 600.00, 0.00, 48.00, 85.00, 4080.00, 11180.00, 11180.00, 'paid', '2026-03-01', '2月工资', 1),
(7, '2026-02', 5800.00, 200.00, 0.00, 36.00, 75.00, 2700.00, 8700.00, 8700.00, 'paid', '2026-03-01', '2月工资', 1),
(3, '2026-02', 4500.00, 800.00, 0.00, 0.00, 0.00, 0.00, 5300.00, 5300.00, 'paid', '2026-03-01', '课程顾问绩效奖金', 1),
(5, '2026-02', 4000.00, 100.00, 0.00, 0.00, 0.00, 0.00, 4100.00, 4100.00, 'paid', '2026-03-01', '', 1),
(6, '2026-02', 4500.00, 500.00, 0.00, 0.00, 0.00, 0.00, 5000.00, 5000.00, 'paid', '2026-03-01', '招生奖金', 1),
(8, '2026-02', 7000.00, 300.00, 0.00, 0.00, 0.00, 0.00, 7300.00, 7300.00, 'paid', '2026-03-01', '', 1);

SET FOREIGN_KEY_CHECKS = 1;
