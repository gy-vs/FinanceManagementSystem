-- 修复外键约束，将 ON DELETE CASCADE 改为 ON DELETE SET NULL
-- 以保护历史数据不被级联删除

SET FOREIGN_KEY_CHECKS = 0;

-- 1. 修改 fee_records 表的外键 (学员删除时保留缴费记录)
-- 先检查约束是否存在
SET @constraint_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'fee_records' 
    AND COLUMN_NAME = 'student_id'
    AND REFERENCED_TABLE_NAME = 'students'
);

SET @sql = IF(@constraint_exists > 0, 
    'ALTER TABLE fee_records DROP FOREIGN KEY fee_records_ibfk_1', 
    'SELECT ''Constraint fee_records_ibfk_1 does not exist'' AS message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 修改列允许NULL
ALTER TABLE fee_records MODIFY COLUMN student_id INT UNSIGNED NULL;

-- 添加新的外键约束
ALTER TABLE fee_records ADD CONSTRAINT fee_records_student_id_foreign 
FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE SET NULL;

-- 2. 修改 schedules 表的外键 (员工删除时保留排班记录)
SET @constraint_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'schedules' 
    AND COLUMN_NAME = 'employee_id'
    AND REFERENCED_TABLE_NAME = 'employees'
);

SET @sql = IF(@constraint_exists > 0, 
    'ALTER TABLE schedules DROP FOREIGN KEY schedules_ibfk_1', 
    'SELECT ''Constraint schedules_ibfk_1 does not exist'' AS message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

ALTER TABLE schedules MODIFY COLUMN employee_id INT UNSIGNED NULL;

ALTER TABLE schedules ADD CONSTRAINT schedules_employee_id_foreign 
FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE SET NULL;

-- 3. 修改 schedules 表的外键 (课程删除时保留排班记录)
SET @constraint_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'schedules' 
    AND COLUMN_NAME = 'course_id'
    AND REFERENCED_TABLE_NAME = 'courses'
);

SET @sql = IF(@constraint_exists > 0, 
    'ALTER TABLE schedules DROP FOREIGN KEY schedules_ibfk_2', 
    'SELECT ''Constraint schedules_ibfk_2 does not exist'' AS message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

ALTER TABLE schedules MODIFY COLUMN course_id INT UNSIGNED NULL;

ALTER TABLE schedules ADD CONSTRAINT schedules_course_id_foreign 
FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL;

-- 4. 修改 salaries 表的外键 (员工删除时保留工资记录)
SET @constraint_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'salaries' 
    AND COLUMN_NAME = 'employee_id'
    AND REFERENCED_TABLE_NAME = 'employees'
);

SET @sql = IF(@constraint_exists > 0, 
    'ALTER TABLE salaries DROP FOREIGN KEY salaries_ibfk_1', 
    'SELECT ''Constraint salaries_ibfk_1 does not exist'' AS message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

ALTER TABLE salaries MODIFY COLUMN employee_id INT UNSIGNED NULL;

ALTER TABLE salaries ADD CONSTRAINT salaries_employee_id_foreign 
FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE SET NULL;

SET FOREIGN_KEY_CHECKS = 1;

SELECT 'Foreign key constraints fixed successfully!' AS result;
