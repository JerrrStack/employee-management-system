<?php
session_start();

require_once '../config/database.php';
require_once '../models/Employee.php';

if (!isset($_SESSION['user_name'])) {
    header("Location: ../index.php");
    exit;
}

class EmployeeController {
    private $employeeModel;
    private const PER_PAGE = 9;

    public function __construct($conn)
    {
        $this->employeeModel = new Employee($conn);
    }

    private function validateEmployee(array $data, bool $isCreate = true): array
    {
        $errors = [];

        if ($isCreate && $data['employee_no'] === '') {
            $errors[] = 'Employee number is required.';
        }

        if ($data['first_name'] === '') {
            $errors[] = 'First name is required.';
        }

        if ($data['last_name'] === '') {
            $errors[] = 'Last name is required.';
        }

        if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email is required.';
        }

        if ($data['department_id'] <= 0) {
            $errors[] = 'Please select a department.';
        }

        if ($data['position'] === '') {
            $errors[] = 'Position is required.';
        }

        if ($isCreate && ($data['salary'] ?? 0) < 0) {
            $errors[] = 'Salary cannot be negative.';
        }

        if ($isCreate && $data['hire_date'] === '') {
            $errors[] = 'Hire date is required.';
        }

        if (!in_array($data['status'], ['active', 'inactive'], true)) {
            $errors[] = 'Invalid status selected.';
        }

        return $errors;
    }

    private function employeeInputFromPost(bool $isCreate = true): array
    {
        $data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'department_id' => (int) ($_POST['department_id'] ?? 0),
            'position' => trim($_POST['position'] ?? ''),
            'status' => $_POST['status'] ?? 'active',
        ];

        if ($isCreate) {
            $data['employee_no'] = trim($_POST['employee_no'] ?? '');
            $data['salary'] = (float) ($_POST['salary'] ?? 0);
            $data['hire_date'] = $_POST['hire_date'] ?? '';
        }

        return $data;
    }

    public function index()
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $totalEmployees = $this->employeeModel->getTotalCount();
        $totalPages = max(1, (int) ceil($totalEmployees / self::PER_PAGE));

        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $employees = $this->employeeModel->getEmployees($page, self::PER_PAGE);
        $perPage = self::PER_PAGE;

        require '../views/dashboard.php';
    }

    public function create()
    {
        $departments = $this->employeeModel->getDepartments();
        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->employeeInputFromPost(true);
            $errors = $this->validateEmployee($old, true);

            if (empty($errors)) {
                if ($this->employeeModel->create($old)) {
                    header('Location: EmployeeController.php');
                    exit;
                }

                $errors[] = 'Unable to save employee. Employee no. or email may already exist.';
            }
        }

        require '../views/employees/create.php';
    }

    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $employee = $this->employeeModel->getById($id);
        $departments = $this->employeeModel->getDepartments();
        $currentPage = max(1, (int) ($_GET['page'] ?? ($_POST['page'] ?? 1)));
        $errors = [];

        if (!$employee) {
            header("Location: EmployeeController.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->employeeInputFromPost(false);
            $errors = $this->validateEmployee($old, false);

            if (empty($errors)) {
                if ($this->employeeModel->update($id, $old)) {
                    header('Location: EmployeeController.php?page=' . $currentPage);
                    exit;
                }

                $errors[] = 'Unable to update employee. Email may already be in use.';
            }

            $employee = array_merge($employee, $old);
        }

        require '../views/employees/edit.php';
    }

    public function delete()
    {
        if (isset($_POST['id'])) {
            $this->employeeModel->delete($_POST['id']);
        }

        header('Location: EmployeeController.php?page=' . max(1, (int) ($_POST['page'] ?? 1)));
        exit;
    }
}

$controller = new EmployeeController($conn);
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}

?>
