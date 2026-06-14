<?php

class Employee {
    public function __construct(public mysqli $conn) {}

    public function getAllEmployees() {
        $stmt = $this->conn->prepare("SELECT * FROM employees WHERE deleted_at IS NULL ORDER BY id ASC");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getEmployees($page = 1, $perPage = 5) {
        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare(
            "SELECT * FROM employees WHERE deleted_at IS NULL ORDER BY id ASC LIMIT ? OFFSET ?"
        );
        $stmt->bind_param('ii', $perPage, $offset);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotalCount() {
        $result = $this->conn->query(
            "SELECT COUNT(*) AS total FROM employees WHERE deleted_at IS NULL"
        );

        return (int) $result->fetch_assoc()['total'];
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM employees WHERE id = ? AND deleted_at IS NULL");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getDepartments() {
        $result = $this->conn->query("SELECT id, department_name FROM departments ORDER BY department_name");

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO employees (
                employee_no,
                first_name,
                last_name,
                email,
                phone,
                department_id,
                position,
                salary,
                hire_date,
                status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $salary = (float) ($data['salary'] ?? 0);

        $stmt->bind_param(
            'sssssisdss',
            $data['employee_no'],
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'],
            $data['department_id'],
            $data['position'],
            $salary,
            $data['hire_date'],
            $data['status']
        );

        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("
            UPDATE employees SET
                first_name = ?,
                last_name = ?,
                email = ?,
                phone = ?,
                department_id = ?,
                position = ?,
                status = ?
            WHERE id = ? AND deleted_at IS NULL
        ");

        $stmt->bind_param(
            'ssssissi',
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'],
            $data['department_id'],
            $data['position'],
            $data['status'],
            $id
        );

        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare(
            "UPDATE employees SET deleted_at = NOW() WHERE id = ?"
        );

        $stmt->bind_param('i', $id);
        
        return $stmt->execute();
    }
}

?>