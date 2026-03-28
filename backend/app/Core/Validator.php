<?php
namespace App\Core;

/**
 * 输入验证器类
 * 提供常用的数据验证方法
 */
class Validator
{
    private array $errors = [];
    private array $data = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * 验证必填字段
     */
    public function required(string $field, string $label): self
    {
        $value = $this->data[$field] ?? '';
        if (trim($value) === '') {
            $this->errors[$field] = "{$label}不能为空";
        }
        return $this;
    }

    /**
     * 验证金额（正数，可选最大值）
     */
    public function amount(string $field, string $label, float $min = 0.01, ?float $max = null): self
    {
        $value = $this->data[$field] ?? 0;
        
        if (!is_numeric($value)) {
            $this->errors[$field] = "{$label}必须是数字";
            return $this;
        }
        
        $value = (float) $value;
        
        if ($value < $min) {
            $this->errors[$field] = "{$label}不能小于 {$min}";
            return $this;
        }
        
        if ($max !== null && $value > $max) {
            $this->errors[$field] = "{$label}不能超过 {$max}";
        }
        
        return $this;
    }

    /**
     * 验证正整数
     */
    public function positiveInt(string $field, string $label): self
    {
        $value = $this->data[$field] ?? 0;
        
        if (!is_numeric($value) || (int) $value <= 0) {
            $this->errors[$field] = "{$label}必须是正整数";
        }
        
        return $this;
    }

    /**
     * 验证日期格式 (Y-m-d)
     */
    public function date(string $field, string $label): self
    {
        $value = $this->data[$field] ?? '';
        
        if (empty($value)) {
            return $this;
        }
        
        $date = \DateTime::createFromFormat('Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            $this->errors[$field] = "{$label}格式无效";
        }
        
        return $this;
    }

    /**
     * 验证时间格式 (H:i 或 H:i:s)
     */
    public function time(string $field, string $label): self
    {
        $value = $this->data[$field] ?? '';
        
        if (empty($value)) {
            return $this;
        }
        
        if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $value)) {
            $this->errors[$field] = "{$label}格式无效";
        }
        
        return $this;
    }

    /**
     * 验证手机号（中国大陆）
     */
    public function phone(string $field, string $label): self
    {
        $value = $this->data[$field] ?? '';
        
        if (empty($value)) {
            return $this;
        }
        
        if (!preg_match('/^1[3-9]\d{9}$/', $value)) {
            $this->errors[$field] = "{$label}格式无效";
        }
        
        return $this;
    }

    /**
     * 验证邮箱格式
     */
    public function email(string $field, string $label): self
    {
        $value = $this->data[$field] ?? '';
        
        if (empty($value)) {
            return $this;
        }
        
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "{$label}格式无效";
        }
        
        return $this;
    }

    /**
     * 验证字符串长度
     */
    public function length(string $field, string $label, int $min = 0, int $max = 255): self
    {
        $value = $this->data[$field] ?? '';
        $len = mb_strlen($value);
        
        if ($len < $min) {
            $this->errors[$field] = "{$label}至少需要 {$min} 个字符";
        } elseif ($len > $max) {
            $this->errors[$field] = "{$label}不能超过 {$max} 个字符";
        }
        
        return $this;
    }

    /**
     * 验证枚举值
     */
    public function in(string $field, string $label, array $allowed): self
    {
        $value = $this->data[$field] ?? '';
        
        if (!empty($value) && !in_array($value, $allowed)) {
            $this->errors[$field] = "{$label}值无效";
        }
        
        return $this;
    }

    /**
     * 检查是否通过验证
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * 检查是否验证失败
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /**
     * 获取所有错误信息
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * 获取第一个错误信息
     */
    public function firstError(): ?string
    {
        return !empty($this->errors) ? array_values($this->errors)[0] : null;
    }

    /**
     * 快速创建实例
     */
    public static function make(array $data): self
    {
        return new self($data);
    }
}
