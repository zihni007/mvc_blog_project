<?php

require_once BASE_PATH . '/core/BaseController.php';
require_once BASE_PATH . '/app/Models/PostModel.php';

class HomeController extends BaseController {

    public function index() {
       
        $postModel = new PostModel();
        $posts = $postModel->getPublished();
        $this->view('home/index', ['posts' => $posts]);
    }
}