<?php

require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/app/Models/UserModel.php';

class AuthController extends BaseController {

    public function registerForm() {
        
        $this->view('auth/register');
    }

    public function register() {
        CSRF::validateOrDie();
        
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'All fields are required.'];
            $this->redirect('/register');
            return;
        }

        if ($password !== $confirm) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Passwords do not match.'];
            $this->redirect('/register');
            return;
        }

        $userModel = new UserModel();

        if ($userModel->findByEmail($email)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Email already exists.'];
            $this->redirect('/register');
            return;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $userModel->create($username, $email, $hashedPassword);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Registration successful! Please login.'];
        $this->redirect('/login');
    }

    public function loginForm() {
        
        $this->view('auth/login');
    }

    public function login() {
        CSRF::validateOrDie();
        session_start();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'All fields are required.'];
            $this->redirect('/login');
            return;
        }

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid email or password.'];
            $this->redirect('/login');
            return;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Welcome, ' . $user['username'] . '!'];
        $this->redirect('/');
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: /mvc_blog/public/');
        exit;
    }
}