<?php

require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/app/Models/UserModel.php';
require_once BASE_PATH . '/app/Models/PostModel.php';

class UserController extends BaseController {

    public function profile() {
        $this->requireLogin();
        $userModel = new UserModel();
        $postModel = new PostModel();
        $user = $userModel->findById($_SESSION['user_id']);
        $posts = $postModel->getByUser($_SESSION['user_id']);
        $this->view('user/profile', ['user' => $user, 'posts' => $posts]);
    }

    public function changePassword() {
        CSRF::validateOrDie();
        $this->requireLogin();
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($current) || empty($new) || empty($confirm)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'All fields are required.'];
            $this->redirect('/profile');
            return;
        }

        if ($new !== $confirm) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'New passwords do not match.'];
            $this->redirect('/profile');
            return;
        }

        $userModel = new UserModel();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!password_verify($current, $user['password'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Current password is incorrect.'];
            $this->redirect('/profile');
            return;
        }

        $userModel->updatePassword($_SESSION['user_id'], password_hash($new, PASSWORD_DEFAULT));
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Password changed successfully!'];
        $this->redirect('/profile');
    }
}