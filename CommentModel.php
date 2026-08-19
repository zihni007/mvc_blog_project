<?php

require_once BASE_PATH . '/core/CSRF.php';
require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/app/Models/PostModel.php';
require_once BASE_PATH . '/app/Models/CategoryModel.php';
require_once BASE_PATH . '/app/Models/CommentModel.php';

class PostController extends BaseController {

    public function index() {
        $postModel = new PostModel();
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $posts = $postModel->getPublished($limit, $offset);
        $total = $postModel->countPublished();
        $totalPages = ceil($total / $limit);
        $this->view('posts/index', [
            'posts' => $posts,
            'page' => $page,
            'totalPages' => $totalPages
        ]);
    }

    public function show($slug) {
        $postModel = new PostModel();
        $post = $postModel->getBySlug($slug);
        if (!$post) {
            http_response_code(404);
            echo '404 - Post not found';
            return;
        }
        $commentModel = new CommentModel();
        $comments = $commentModel->getByPost($post['id']);
        $this->view('posts/show', ['post' => $post, 'comments' => $comments]);
    }

    public function createForm() {
        $this->requireLogin();
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAll();
        $this->view('posts/create', ['categories' => $categories]);
    }

    public function create() {
        CSRF::validateOrDie();
        $this->requireLogin();
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');
        $category_id = $_POST['category_id'] ?? null;
        $status = $_POST['status'] ?? 'draft';

        if (empty($title) || empty($content)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Title and content are required.'];
            $this->redirect('/posts/create');
            return;
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $postModel = new PostModel();
        $postModel->create([
            ':title' => $title,
            ':slug' => $slug,
            ':content' => $content,
            ':excerpt' => $excerpt,
            ':category_id' => $category_id ?: null,
            ':user_id' => $_SESSION['user_id'],
            ':status' => $status
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Post created successfully!'];
        $this->redirect('/posts');
    }

    public function editForm($id) {
        $this->requireLogin();
        $postModel = new PostModel();
        $post = $postModel->getById($id);
        if (!$post) {
            http_response_code(404);
            echo '404 - Post not found';
            return;
        }
        if ($post['user_id'] != $_SESSION['user_id'] && $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/');
            return;
        }
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAll();
        $this->view('posts/edit', ['post' => $post, 'categories' => $categories]);
    }

    public function edit($id) {
        CSRF::validateOrDie();
        $this->requireLogin();
        $postModel = new PostModel();
        $post = $postModel->getById($id);
        if ($post['user_id'] != $_SESSION['user_id'] && $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/');
            return;
        }
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');
        $category_id = $_POST['category_id'] ?? null;
        $status = $_POST['status'] ?? 'draft';
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

        $postModel->update($id, [
            ':title' => $title,
            ':slug' => $slug,
            ':content' => $content,
            ':excerpt' => $excerpt,
            ':category_id' => $category_id ?: null,
            ':status' => $status
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Post updated successfully!'];
        $this->redirect('/posts');
    }

    public function delete($id) {
        CSRF::validateOrDie();
        $this->requireLogin();
        $postModel = new PostModel();
        $post = $postModel->getById($id);
        if ($post['user_id'] != $_SESSION['user_id'] && $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/');
            return;
        }
        $postModel->delete($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Post deleted successfully!'];
        $this->redirect('/posts');
    }

    public function search() {
        $keyword = trim($_GET['q'] ?? '');
        $postModel = new PostModel();
        $posts = $keyword ? $postModel->search($keyword) : [];
        $this->view('posts/search', ['posts' => $posts, 'keyword' => $keyword]);
    }
}