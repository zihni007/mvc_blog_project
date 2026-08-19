<?php

require_once BASE_PATH . '/core/BaseModel.php';

class CategoryModel extends BaseModel {

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM categories ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($name, $slug) {
        $stmt = $this->db->prepare("INSERT INTO categories (name, slug) VALUES (:name, :slug)");
        return $stmt->execute([':name' => $name, ':slug' => $slug]);
    }

    public function update($id, $name, $slug) {
        $stmt = $this->db->prepare("UPDATE categories SET name = :name, slug = :slug WHERE id = :id");
        return $stmt->execute([':name' => $name, ':slug' => $slug, ':id' => $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}