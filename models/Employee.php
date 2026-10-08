<?php
/**
 * App\Models\Employee
 * Employee-specific CRUD (HR).
 */
namespace App\Models;

class Employee extends User
{
    /**
     * Create an employee. Generates employee id + password hash.
     * Returns [employee => row, password => plain].
     */
    public static function create(array $data): array
    {
        $employeeId = $data['employee_id'] ?: self::nextEmployeeNumber();
        $plain = $data['password'] ?: substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 10);
        $hash = password_hash($plain, PASSWORD_BCRYPT);

        db()->prepare(
            'INSERT INTO users (employee_id, name, email, password, role, department_id, designation,
             manager_id, joining_date, dob, gender, phone, address, status, salary, profile_pic)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
        )->execute([
            $employeeId, $data['name'], $data['email'], $hash, 'employee', $data['department_id'] ?: null,
            $data['designation'], $data['manager_id'] ?: null, $data['joining_date'] ?: null,
            $data['dob'] ?: null, $data['gender'] ?? null, $data['phone'] ?? null, $data['address'] ?? null,
            $data['status'] ?: 'Active', $data['salary'] ?: 0, $data['profile_pic'] ?? null,
        ]);

        $id = (int)db()->lastInsertId();
        ensure_leave_balance($id, (int)date('Y'));

        return ['employee' => self::find($id), 'password' => $plain];
    }

    public static function update(int $id, array $data): void
    {
        db()->prepare(
            'UPDATE users SET name=?, email=?, department_id=?, designation=?, manager_id=?,
             joining_date=?, dob=?, gender=?, phone=?, address=?, status=?, salary=?
             WHERE id=?'
        )->execute([
            $data['name'], $data['email'], $data['department_id'] ?: null, $data['designation'],
            $data['manager_id'] ?: null, $data['joining_date'] ?: null, $data['dob'] ?: null,
            $data['gender'] ?? null, $data['phone'] ?? null, $data['address'] ?? null,
            $data['status'] ?: 'Active', $data['salary'] ?: 0, $id,
        ]);
    }

    /** Offboard = deactivate (status). */
    public static function offboard(int $id, string $status = 'Resigned'): void
    {
        db()->prepare('UPDATE users SET status = ? WHERE id = ? AND role = ?')
            ->execute([$status, $id, 'employee']);
    }
}