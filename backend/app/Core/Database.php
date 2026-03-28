<?php
namespace App\Core;

use PDO;
use PDOStatement;
use PDOException;

/**
 * 数据库连接管理类（单例模式）
 * 提供 PDO 连接封装和便捷查询方法
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $config = require __DIR__ . '/../../config/database.php';
        
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );

        try {
            $this->pdo = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            Logger::getInstance()->error('数据库连接失败', [
                'error' => $e->getMessage(),
                'host' => $config['host'],
                'database' => $config['database']
            ]);
            
            if ($this->isProduction()) {
                http_response_code(503);
                echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>服务暂时不可用</title></head>';
                echo '<body style="font-family:sans-serif;text-align:center;padding:50px;">';
                echo '<h1>服务暂时不可用</h1><p>系统正在维护中，请稍后再试。</p></body></html>';
                exit;
            }
            
            throw new \RuntimeException('数据库连接失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取数据库单例实例
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * 执行查询语句
     * @param string $sql SQL 语句，支持占位符
     * @param array $params 绑定参数
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        try {
            if (empty($params)) {
                return $this->pdo->query($sql);
            }
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            Logger::getInstance()->error('SQL 执行失败', [
                'sql' => $sql,
                'params' => $params,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * 准备 SQL 语句
     */
    public function prepare(string $sql): PDOStatement
    {
        return $this->pdo->prepare($sql);
    }

    /**
     * 获取原始 PDO 连接
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    /**
     * 获取最后插入的 ID
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * 开始事务
     */
    public function beginTransaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    /**
     * 提交事务
     */
    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    /**
     * 回滚事务
     */
    public function rollback(): bool
    {
        return $this->pdo->rollBack();
    }

    /**
     * 判断是否为生产环境
     */
    private function isProduction(): bool
    {
        return getenv('APP_ENV') === 'production';
    }

    private function __clone() {}
}
