<?php

require_once BASE_PATH . '/core/CSRF.php';
require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/app/Models/CommentModel.php';
require_once BASE_PATH . '/app/Models/PostModel.php';

class CommentController extends BaseController {

    public function store($postId) {
        CSRF::validateOrDie();
        $this->requireLogin();
        $content = trim($_POST['content'] ?? '');

        if (empty($content)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Comment cannot be empty.'];
            $this->redirect('/posts');
            return;
        }

        $postModel = new PostModel();
        $post = $postModel->getById($postId);

        if (!$post) {
            $this->redirect('/posts');
            return;
        }

        $commentModel = new CommentModel();
        $commentModel->create($postId, $_SESSION['user_id'], $content);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Comment added successfully!'];
        $this->redirect('/posts/' . $post['slug']);
    }
}