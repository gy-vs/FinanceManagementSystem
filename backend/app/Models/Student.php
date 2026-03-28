<?php
namespace App\Models;

use App\Core\Model;

class Student extends Model
{
    protected string $table = 'students';

    public function getAllWithCourse(string $search = '', string $status = ''): array
    {
        $sql = "SELECT s.*, c.name as course_name 
                FROM {$this->table} s 
                LEFT JOIN courses c ON s.course_id = c.id 
                WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (s.name LIKE ? OR s.phone LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($status) {
            $sql .= " AND s.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY s.id DESC";
        
        return $this->query($sql, $params);
    }

    public function getStats(): array
    {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active,
                    SUM(CASE WHEN status = 'suspended' THEN 1 ELSE 0 END) as suspended,
                    SUM(CASE WHEN status = 'graduated' THEN 1 ELSE 0 END) as graduated
                FROM {$this->table}";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}
