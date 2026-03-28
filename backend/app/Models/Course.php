<?php
namespace App\Models;

use App\Core\Model;

class Course extends Model
{
    protected string $table = 'courses';

    public function getAllActive(): array
    {
        return $this->all(['status' => 1], 'name ASC');
    }

    public function getStudentCount(int $courseId): int
    {
        $sql = "SELECT COUNT(*) FROM students WHERE course_id = ? AND status = 'active'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$courseId]);
        return (int) $stmt->fetchColumn();
    }
}
