<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Logger;
use App\Models\User;

/**
 * 认证控制器
 * 处理用户登录、登出及会话管理
 */
class AuthController extends Controller
{
    /**
     * 显示登录表单
     */
    public function loginForm(): void
    {
        if ($this->session('user')) {
            $this->redirect('/');
            return;
        }
        
        $this->view('auth.login');
    }

    /**
     * 处理用户登录
     * 验证凭据、创建会话并记录审计日志
     */
    public function login(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/login');
            return;
        }

        if (!$this->verifyCsrf()) {
            $this->view('auth.login', ['error' => '安全验证失败，请重试']);
            return;
        }

        $username = trim($this->input('username', ''));
        $password = $this->input('password', '');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

        if (empty($username) || empty($password)) {
            $this->view('auth.login', ['error' => '请输入用户名和密码']);
            return;
        }

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            Logger::getInstance()->warning('登录失败：用户名或密码错误', [
                'username' => $username,
                'ip' => $ip
            ]);
            $this->view('auth.login', ['error' => '用户名或密码错误']);
            return;
        }

        if ($user['status'] != 1) {
            Logger::getInstance()->warning('登录失败：账户已禁用', [
                'username' => $username,
                'user_id' => $user['id']
            ]);
            $this->view('auth.login', ['error' => '账户已被禁用']);
            return;
        }

        unset($user['password']);
        $this->session('user', $user);
        
        session_regenerate_id(true);

        Logger::getInstance()->info('用户登录成功', [
            'user_id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ]);

        $_SESSION['flash_message'] = '登录成功，欢迎回来！';
        $_SESSION['flash_type'] = 'success';

        $this->redirect('/');
    }

    /**
     * 用户登出
     */
    public function logout(): void
    {
        $user = $this->session('user');
        
        if ($user) {
            Logger::getInstance()->info('用户登出', [
                'user_id' => $user['id'],
                'username' => $user['username']
            ]);
        }
        
        session_destroy();
        $this->redirect('/login');
    }
}
