<?php
session_start();

require_once '../config/database.php';
require_once '../models/user.php';


class AuthController {
    /* 
     * Properties
     */
    private $userModel;

    /* 
     * Constructor
     */
    public function __construct($conn)
    {
        $this->userModel = new User($conn);
    }

    /* 
     * Validate login input
     */
    private function validateLogin(array $data): array
    {
        $errors = [];

        if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email is required.';
        }

        if ($data['password'] === '') {
            $errors[] = 'Password is required.';
        }

        return $errors;
    }

    /* 
     * Validate register input
     */
    private function validateRegister(array $data): array
    {
        $errors = [];

        if ($data['name'] === '') {
            $errors[] = 'Full name is required.';
        }

        if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email is required.';
        }

        if (strlen($data['password']) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }

        return $errors;
    }

    /* 
     * Login
     */
    public function login()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors = $this->validateLogin([
            'email' => $email,
            'password' => $password,
        ]);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['email' => $email];
            header('Location: ../index.php');
            exit;
        }

        $user = $this->userModel->findByEmail($email, $password);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: EmployeeController.php");
            exit;
        }

        $_SESSION['errors'] = ['Invalid email or password.'];
        $_SESSION['old'] = ['email' => $email];
        header('Location: ../index.php');
        exit;
    }

    /*
     * Logout
     */
    public function logout()
    {
        session_unset();
        session_destroy();

        header("Location: ../index.php");
        exit;
    }

    /* 
     * Register user
     */
    public function register()
    {
        $name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors = $this->validateRegister([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = [
                'full_name' => $name,
                'email' => $email,
            ];
            header('Location: ../views/register.php');
            exit;
        }

        if ($this->userModel->register($email, $name, $password)) {
            header('Location: ../index.php');
            exit;
        }

        $_SESSION['errors'] = ['Unable to register. Email may already be in use.'];
        $_SESSION['old'] = [
            'full_name' => $name,
            'email' => $email,
        ];
        header('Location: ../views/register.php');
        exit;
    }
}

$auth = new AuthController($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['action'])) {
    $auth->login();
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $auth->logout();
}

if (isset($_GET['action']) && $_GET['action'] === 'register') {
    $auth->register();
}
?>
