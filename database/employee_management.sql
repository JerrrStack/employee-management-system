CREATE DATABASE IF NOT EXISTS employee_management;
USE employee_management;

-- ==========================
-- USERS
-- ==========================
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',

    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL
);

-- ==========================
-- DEPARTMENTS
-- ==========================
CREATE TABLE departments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL,

    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL
);

-- ==========================
-- EMPLOYEES
-- ==========================
CREATE TABLE employees (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    employee_no VARCHAR(20) NOT NULL UNIQUE,

    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,

    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),

    department_id INT UNSIGNED NOT NULL,

    position VARCHAR(100) NOT NULL,

    salary DECIMAL(10,2) DEFAULT 0.00,

    hire_date DATE NOT NULL,

    status ENUM('active', 'inactive') DEFAULT 'active',

    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,

    CONSTRAINT fk_employees_department
        FOREIGN KEY (department_id)
        REFERENCES departments(id)
);

-- ==========================
-- SAMPLE DEPARTMENTS
-- ==========================
INSERT INTO departments (department_name)
VALUES
('IT'),
('Human Resources'),
('Finance'),
('Marketing');

-- ==========================
-- SAMPLE USERS
-- Password: admin123
-- Generate using PHP:
-- password_hash('admin123', PASSWORD_DEFAULT)
-- ==========================
INSERT INTO users (
    name,
    email,
    password,
    role
)
VALUES (
    'System Administrator',
    'test.user@gmail.com',
    'test',
    'admin'
);

-- ==========================
-- SAMPLE EMPLOYEES
-- ==========================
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
)
VALUES
(
    'EMP001',
    'Juan',
    'Dela Cruz',
    'juan@example.com',
    '09171234567',
    1,
    'PHP Developer',
    35000.00,
    '2025-01-15',
    'active'
),
(
    'EMP002',
    'Maria',
    'Santos',
    'maria@example.com',
    '09181234567',
    2,
    'HR Specialist',
    28000.00,
    '2025-03-10',
    'active'
),
(
    'EMP003',
    'Jose',
    'Reyes',
    'jose@example.com',
    '09191234567',
    3,
    'Accountant',
    32000.00,
    '2025-02-20',
    'active'
);

-- ==========================
-- INDEXES
-- ==========================
CREATE INDEX idx_employee_no
ON employees(employee_no);

CREATE INDEX idx_department_id
ON employees(department_id);

CREATE INDEX idx_employee_email
ON employees(email);