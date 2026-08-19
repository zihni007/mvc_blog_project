<?php

require_once BASE_PATH . '/core/BaseModel.php';

class CommentModel extends BaseModel {

    public function getByPost($postId) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.username 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.post_id = :post_id 
            ORDER BY c.created_at ASC
        ");
        $stmt->execute([':post_id' => $postId]);
        return $stmt->fetchAll();
    }

    public function create($postId, $userId, $content) {
        $stmt = $this->db->prepare("
            INSERT INTO comments (post_id, user_id, content) 
            VALUES (:post_id, :user_id, :content)
        ");
        return $stmt->execute([
            ':post_id' => $postId,
            ':user_id' => $userId,
            ':content' => $content
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}