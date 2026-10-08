<?php
/**
 * App\Controllers\EmployeeController
 * Employee management (HR role).
 */
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Csrf;
use App\Helpers\Exporter;
use App\Models\Employee;
use App\Models\Notification;
use App\Models\User;

class EmployeeController extends BaseController
{
    public function index(): void
    {
        $this->requireRole(['hr', 'super_admin', 'boss']);
        $filters = ['q' => query('q'), 'role' => query('role', 'employee'),
            'department_id' => query('department_id'), 'status' => query('status', 'all')];
        $employees = User::all($filters);
        $departments = db()->query('SELECT * FROM departments ORDER BY name')->fetchAll();
        $this->view('hr/employees', compact('employees', 'filters', 'departments'));
    }

    public function create(): void
    {
        $this->requireRole(['hr', 'super_admin']);
        $departments = db()->query('SELECT * FROM departments ORDER BY name')->fetchAll();
        $managers = db()->query("SELECT id, name FROM users WHERE role IN ('hr','boss')")->fetchAll();
        $employeeId = User::nextEmployeeNumber();
        $this->view('hr/employee_form', ['departments' => $departments, 'managers' => $managers, 'employeeId' => $employeeId, 'employee' => null]);
    }

    public function store(): void
    {
        $this->requireRole(['hr', 'super_admin']);
        Csrf::abortIfInvalid();
        $errors = $this->validate($_POST, ['name' => 'required|min:3|max:120', 'email' => 'required|email']);
        if ($errors) {
            $this->flash('danger', 'Please fix validation errors.');
            redirect('employee/create');
        }
        try {
            $result = Employee::create($_POST);
            $this->logAction('employee_created', 'Created ' . $result['employee']['employee_id']);
            Notification::notify($result['employee']['id'], 'Welcome to ' . setting('company_name', 'HR Portal'),
                'Your employee ID is ' . $result['employee']['employee_id'] . '. Use the temp password to login.');
            $this->flash('success', 'Employee created! ID: ' . $result['employee']['employee_id']
                . ' • Temp password: <code>' . e($result['password']) . '</code>');
            redirect('employee');
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            $this->flash('danger', 'Could not create employee: duplicate email or invalid data.');
            redirect('employee/create');
        }
    }

    public function edit(int $id): void
    {
        $this->requireRole(['hr', 'super_admin']);
        $employee = User::find($id);
        if (!$employee) { $this->flash('warning', 'Employee not found.'); redirect('employee'); }
        $departments = db()->query('SELECT * FROM departments ORDER BY name')->fetchAll();
        $managers = db()->query("SELECT id, name FROM users WHERE role IN ('hr','boss')")->fetchAll();
        $this->view('hr/employee_form', ['employee' => $employee, 'departments' => $departments, 'managers' => $managers, 'employeeId' => $employee['employee_id']]);
    }

    public function update(int $id): void
    {
        $this->requireRole(['hr', 'super_admin']);
        Csrf::abortIfInvalid();
        Employee::update($id, $_POST);
        $this->logAction('employee_updated', "#$id");
        $this->flash('success', 'Employee record updated.');
        redirect('employee');
    }

    public function show(int $id): void
    {
        $this->requireRole(['hr', 'super_admin', 'boss']);
        $employee = User::find($id);
        if (!$employee) { $this->flash('warning', 'Employee not found.'); redirect('employee'); }
        $documents = \App\Models\Document::forUser($id);
        $balance = \App\Models\Leave::balance($id);
        $this->view('hr/employee_view', compact('employee', 'documents', 'balance'));
    }

    public function offboard(int $id): void
    {
        $this->requireRole(['hr', 'super_admin']);
        Csrf::abortIfInvalid();
        $status = post('status', 'Resigned');
        Employee::offboard($id, $status);
        Notification::notify($id, 'Account deactivated', 'Your employee status has been set to ' . $status . '.');
        $this->logAction('employee_offboarded', "#$id -> $status");
        $this->flash('success', 'Employee offboarded (' . $status . ').');
        redirect('employee');
    }

    public function export(): void
    {
        $this->requireRole(['hr', 'super_admin', 'boss']);
        $employees = User::all(['q' => '', 'role' => 'employee', 'department_id' => '', 'status' => 'all']);
        $rows = array_map(static function ($e) {
            return ['Employee ID' => $e['employee_id'], 'Name' => $e['name'], 'Email' => $e['email'],
                'Department' => $e['department_name'], 'Designation' => $e['designation'],
                'Joining' => $e['joining_date'], 'DOB' => $e['dob'], 'Phone' => $e['phone'],
                'Status' => $e['status'], 'Salary' => $e['salary']];
        }, $employees);
        Exporter::csv(['Employee ID', 'Name', 'Email', 'Department', 'Designation', 'Joining', 'DOB', 'Phone', 'Status', 'Salary'],
            $rows, 'employees-' . date('Ymd') . '.csv');
    }

    public function uploadDoc(int $id): void
    {
        $this->requireRole(['hr', 'super_admin']);
        Csrf::abortIfInvalid();
        $type = post('type', 'other');
        $path = store_upload($_FILES['file'] ?? null, 'documents', ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'], 10);
        if ($path) {
            \App\Models\Document::create($id, $type, $path, $_FILES['file']['name']);
            $this->flash('success', 'Document uploaded.');
        } else {
            $this->flash('danger', 'Upload failed. Check file type/size.');
        }
        redirect('employee/show/' . $id);
    }

    /** AJAX: autocomplete people search for the topbar. */
    public function search(): void
    {
        $this->requireAuth();
        $q = trim(query('q'));
        $s = db()->prepare(
            "SELECT u.id, u.name, u.employee_id, d.name AS department_name, u.profile_pic
             FROM users u LEFT JOIN departments d ON d.id=u.department_id
             WHERE u.name LIKE ? OR u.email LIKE ? OR u.employee_id LIKE ? LIMIT 8");
        $like = '%' . $q . '%';
        $s->execute([$like, $like, $like]);
        $rows = $s->fetchAll();
        foreach ($rows as &$r) {
            $r['avatar'] = avatar_url($r);
        }
        $this->json($rows);
    }
}