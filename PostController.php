<?php

require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/app/Models/CategoryModel.php';

class CategoryController extends BaseController {

    public function index() {
        $this->requireAdmin();
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAll();
        $this->view('categories/index', ['categories' => $categories]);
    }

    public function createForm() {
        $this->requireAdmin();
        $this->view('categories/create');
    }

    public function create() {
        CSRF::validateOrDie();
        $this->requireAdmin();
        $name = trim($_POST['name'] ?? '');

        if (empty($name)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Category name is required.'];
            $this->redirect('/categories/create');
            return;
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $categoryModel = new CategoryModel();
        $categoryModel->create($name, $slug);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Category created successfully!'];
        $this->redirect('/categories');
    }

    public function editForm($id) {
        $this->requireAdmin();
        $categoryModel = new CategoryModel();
        $category = $categoryModel->getById($id);
        if (!$category) {
            $this->redirect('/categories');
            return;
        }
        $this->view('categories/edit', ['category' => $category]);
    }

    public function edit($id) {
        CSRF::validateOrDie();
        $this->requireAdmin();
        $name = trim($_POST['name'] ?? '');

        if (empty($name)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Category name is required.'];
            $this->redirect('/categories/' . $id . '/edit');
            return;
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $categoryModel = new CategoryModel();
        $categoryModel->update($id, $name, $slug);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Category updated successfully!'];
        $this->redirect('/categories');
    }

    public function delete($id) {
        CSRF::validateOrDie();
        $this->requireAdmin();
        $categoryModel = new CategoryModel();
        $categoryModel->delete($id);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Category deleted successfully!'];
        $this->redirect('/categories');
    }
}