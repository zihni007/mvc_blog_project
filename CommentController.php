<?php

require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/app/Models/PostModel.php';
require_once BASE_PATH . '/app/Models/UserModel.php';
require_once BASE_PATH . '/app/Models/CategoryModel.php';

class AdminController extends BaseController {

    public function index() {
        $this->requireAdmin();
        $postModel = new PostModel();
        $userModel = new UserModel();
        $categoryModel = new CategoryModel();
        $posts = $postModel->getAll();
        $users = $userModel->getAll();
        $categories = $categoryModel->getAll();
        $this->view('admin/index', [
            'posts' => $posts,
            'users' => $users,
            'categories' => $categories
        ]);
    }

    public function posts() {
        $this->requireAdmin();
        $postModel = new PostModel();
        $posts = $postModel->getAll();
        $this->view('admin/posts', ['posts' => $posts]);
    }

    public function users() {
        $this->requireAdmin();
        $userModel = new UserModel();
        $users = $userModel->getAll();
        $this->view('admin/users', ['users' => $users]);
    }

    public function categories() {
        $this->requireAdmin();
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAll();
        $this->view('admin/categories', ['categories' => $categories]);
    }
}