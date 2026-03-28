<?php
namespace App\Core;

/**
 * 基础控制器类
 * 提供视图渲染、请求处理、CSRF保护、权限验证等基础功能
 */
class Controller
{
    /**
     * 渲染视图模板
     * @param string $name 视图名称，使用点号分隔目录（如 'fees.index'）
     * @param array $data 传递给视图的数据
     */
    protected function view(string $name, array $data = []): void
    {
        $data['csrfToken'] = $this->csrfToken();
        extract($data);
        $viewPath = __DIR__ . '/../Views/' . str_replace('.', '/', $name) . '.php';
        
        if (!file_exists($viewPath)) {
            throw new \RuntimeException("视图文件不存在: {$name}");
        }
        
        require $viewPath;
    }

    /**
     * 返回 JSON 响应
     */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * 重定向到指定 URL
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * 判断是否为 POST 请求
     */
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * 获取请求参数（POST 优先，其次 GET）
     */
    protected function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    /**
     * Session 读写操作
     */
    protected function session(string $key, $value = null)
    {
        if ($value !== null) {
            $_SESSION[$key] = $value;
            return $value;
        }
        return $_SESSION[$key] ?? null;
    }

    /**
     * 生成或获取 CSRF Token
     * 用于防止跨站请求伪造攻击
     */
    protected function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * 验证 CSRF Token
     * @return bool 验证是否通过
     */
    protected function verifyCsrf(): bool
    {
        $token = $this->input('_token', '');
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    /**
     * 验证 POST 请求并检查 CSRF Token
     * 验证失败时自动返回错误并重定向
     */
    protected function validatePost(string $redirectUrl): bool
    {
        if (!$this->isPost()) {
            $this->redirect($redirectUrl);
            return false;
        }
        
        if (!$this->verifyCsrf()) {
            $_SESSION['flash_message'] = '安全验证失败，请重试';
            $_SESSION['flash_type'] = 'error';
            $this->redirect($redirectUrl);
            return false;
        }
        
        return true;
    }

    /**
     * 检查用户是否已登录
     */
    protected function checkAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('/login');
            exit;
        }
    }

    /**
     * 检查用户角色权限
     * @param array $allowedRoles 允许访问的角色列表
     */
    protected function checkRole(array $allowedRoles): void
    {
        $this->checkAuth();
        $userRole = $_SESSION['user']['role'] ?? '';
        
        if (!in_array($userRole, $allowedRoles)) {
            $_SESSION['flash_message'] = '您没有权限执行此操作';
            $_SESSION['flash_type'] = 'error';
            $this->redirect('/');
            exit;
        }
    }

    /**
     * 获取当前登录用户信息
     */
    protected function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * 检查当前用户是否为管理员
     */
    protected function isAdmin(): bool
    {
        return ($this->currentUser()['role'] ?? '') === 'admin';
    }
}
