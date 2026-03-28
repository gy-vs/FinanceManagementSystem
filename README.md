# TFS - 培训机构财务管理系统

一站式培训机构财务解决方案，涵盖学员收费、支出管理、排班统计、工资核算、财务报表等核心功能。

## 技术栈

- **后端**: PHP 8.2 + 自研 MVC 框架
- **数据库**: MySQL 8.0
- **前端**: Tailwind CSS + Alpine.js
- **容器化**: Docker Compose

## 快速启动

```bash
# 1. 复制环境配置文件（可选，使用默认配置可跳过）
cp backend/.env.example backend/.env

# 2. 启动服务
docker compose up -d --build

# 3. 查看启动日志确认成功
docker compose logs php
```

启动成功后会看到：
```
==============================================
  TFS - 培训机构财务管理系统
==============================================
  [✓] PHP-FPM 服务启动中...
  [✓] 环境: development
  [✓] 数据库: mysql:3306

  Startup Success!
==============================================
```

**访问地址**：http://localhost:8088

**默认账户**：
- 用户名: `admin`
- 密码: `admin123`

## 环境配置

项目使用 `.env` 文件管理环境变量，可根据需要修改：

| 变量名 | 默认值 | 说明 |
|--------|--------|------|
| APP_ENV | development | 应用环境 |
| DB_HOST | mysql | 数据库主机 |
| DB_PORT | 3306 | 数据库端口 |
| DB_DATABASE | tfs_db | 数据库名称 |
| DB_USERNAME | tfs_user | 数据库用户 |
| DB_PASSWORD | tfs_password | 数据库密码 |
| HTTP_PORT | 8088 | Web 服务端口 |
| MYSQL_PORT | 3307 | MySQL 外部映射端口 |

## 功能模块

### 基础数据管理
- 学员管理：学员信息录入、查询、状态管理
- 员工管理：员工信息、职位、基本工资设置
- 课程管理：课程信息、价格、课时设置

### 财务管理
- 收费管理：学员缴费登记、收费类型管理
- 支出管理：日常支出录入、支出类型管理
- 工资管理：工资录入、课时费核算、发放管理

### 排班统计
- 排班管理：教师课程排班、日历视图
- 课时统计：教师授课课时汇总

### 报表中心
- 财务报表：年度/月度收支统计
- 收入明细：按类型统计收入
- 支出明细：按类型统计支出
- 利润分析：收支对比、利润率计算

## 项目结构

```
├── docker-compose.yml          # Docker 编排配置
├── docker/
│   ├── nginx/
│   │   └── default.conf        # Nginx 站点配置
│   ├── php/
│   │   └── Dockerfile          # PHP 镜像构建
│   └── mysql/
│       └── init.sql            # 数据库初始化脚本
├── backend/
│   ├── .env.example            # 环境变量模板
│   ├── public/
│   │   └── index.php           # 应用入口
│   ├── app/
│   │   ├── Controllers/        # 控制器层
│   │   │   ├── AuthController.php
│   │   │   ├── HomeController.php
│   │   │   ├── StudentController.php
│   │   │   ├── EmployeeController.php
│   │   │   ├── CourseController.php
│   │   │   ├── FeeController.php
│   │   │   ├── ExpenseController.php
│   │   │   ├── ScheduleController.php
│   │   │   ├── SalaryController.php
│   │   │   └── ReportController.php
│   │   ├── Models/             # 数据模型层
│   │   │   ├── User.php
│   │   │   ├── Student.php
│   │   │   ├── Employee.php
│   │   │   └── Course.php
│   │   ├── Views/              # 视图模板层
│   │   │   ├── layouts/        # 布局模板
│   │   │   ├── components/     # 通用组件
│   │   │   ├── auth/           # 认证页面
│   │   │   ├── students/       # 学员管理
│   │   │   ├── employees/      # 员工管理
│   │   │   ├── courses/        # 课程管理
│   │   │   ├── fees/           # 收费管理
│   │   │   ├── expenses/       # 支出管理
│   │   │   ├── schedules/      # 排班管理
│   │   │   ├── salaries/       # 工资管理
│   │   │   └── reports/        # 报表中心
│   │   └── Core/               # 框架核心
│   │       ├── Controller.php  # 基础控制器
│   │       ├── Model.php       # 基础模型
│   │       ├── Router.php      # 路由器
│   │       ├── Database.php    # 数据库连接
│   │       ├── Validator.php   # 表单验证
│   │       └── Logger.php      # 日志记录
│   ├── config/
│   │   ├── app.php             # 应用配置
│   │   └── database.php        # 数据库配置
│   └── routes/
│       └── web.php             # 路由定义
└── docs/
    ├── Requirements.md         # 需求文档
    ├── Roadmap.md              # 开发路线图
    ├── DesignSpec.md           # 设计规范
    └── SelfTestReport.md       # 自测报告
```

## 容器管理

```bash
# 查看运行状态
docker compose ps

# 查看日志
docker compose logs -f

# 停止服务
docker compose down

# 重建服务
docker compose up -d --build
```

## 数据库访问

```bash
# 连接数据库
mysql -h 127.0.0.1 -P 3307 -u tfs_user -p tfs_db
# 密码: tfs_password
```

## License

MIT
