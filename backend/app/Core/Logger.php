<?php
namespace App\Core;

/**
 * 日志记录类
 * 提供分级日志记录功能，支持按日期分文件存储
 * 日志级别：DEBUG < INFO < WARNING < ERROR
 */
class Logger
{
    private static ?Logger $instance = null;
    private string $logPath;
    
    /** 日志级别常量 */
    public const DEBUG = 'DEBUG';
    public const INFO = 'INFO';
    public const WARNING = 'WARNING';
    public const ERROR = 'ERROR';

    private function __construct()
    {
        $this->logPath = __DIR__ . '/../../storage/logs/';
        
        if (!is_dir($this->logPath)) {
            mkdir($this->logPath, 0755, true);
        }
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * 记录日志
     * @param string $level 日志级别
     * @param string $message 日志消息
     * @param array $context 上下文数据
     */
    public function log(string $level, string $message, array $context = []): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $fileName = date('Y-m-d') . '.log';
        $filePath = $this->logPath . $fileName;
        
        $userId = $_SESSION['user']['id'] ?? 'guest';
        $username = $_SESSION['user']['username'] ?? 'guest';
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        
        $contextStr = !empty($context) ? ' ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';
        
        $logEntry = sprintf(
            "[%s] [%s] [User:%s(%s)] [IP:%s] [URI:%s] %s%s\n",
            $timestamp,
            $level,
            $username,
            $userId,
            $ip,
            $uri,
            $message,
            $contextStr
        );
        
        file_put_contents($filePath, $logEntry, FILE_APPEND | LOCK_EX);
    }

    /**
     * 记录调试信息
     */
    public function debug(string $message, array $context = []): void
    {
        $this->log(self::DEBUG, $message, $context);
    }

    /**
     * 记录一般信息（如用户登录、关键操作）
     */
    public function info(string $message, array $context = []): void
    {
        $this->log(self::INFO, $message, $context);
    }

    /**
     * 记录警告信息
     */
    public function warning(string $message, array $context = []): void
    {
        $this->log(self::WARNING, $message, $context);
    }

    /**
     * 记录错误信息
     */
    public function error(string $message, array $context = []): void
    {
        $this->log(self::ERROR, $message, $context);
    }

    /**
     * 记录审计日志（用于财务操作等重要记录）
     * @param string $action 操作类型
     * @param string $target 操作对象
     * @param array $details 详细信息
     */
    public function audit(string $action, string $target, array $details = []): void
    {
        $auditFile = $this->logPath . 'audit-' . date('Y-m') . '.log';
        
        $timestamp = date('Y-m-d H:i:s');
        $userId = $_SESSION['user']['id'] ?? 'guest';
        $username = $_SESSION['user']['username'] ?? 'guest';
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        $entry = sprintf(
            "[%s] [AUDIT] User:%s(%s) IP:%s Action:%s Target:%s Details:%s\n",
            $timestamp,
            $username,
            $userId,
            $ip,
            $action,
            $target,
            json_encode($details, JSON_UNESCAPED_UNICODE)
        );
        
        file_put_contents($auditFile, $entry, FILE_APPEND | LOCK_EX);
    }
}
