<?php
namespace App\Models;

use App\Core\Model;

class Employee extends Model
{
    protected string $table = 'employees';

    public function getAllActive(): array
    {
        return $this->all(['status' => 1], 'name ASC');
    }

    public function getTeachingHours(int $employeeId, string $yearMonth): float
    {
        $sql = "SELECT hours 
                FROM schedules 
                WHERE employee_id = ? 
                AND DATE_FORMAT(schedule_date, '%Y-%m') = ?
                AND status = 'completed'
                ORDER BY schedule_date DESC, id DESC
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$employeeId, $yearMonth]);
        $row = $stmt->fetch();
        return $row ? (float) $row['hours'] : 0.0;
    }
}
