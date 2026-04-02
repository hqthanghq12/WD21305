<?php
require_once __DIR__ . '/../config/database.php';

class ProductModel {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function getAll($search = '') {
        if ($search) {
            $stmt = $this->db->prepare("SELECT * FROM products WHERE ten_san_pham LIKE ? ORDER BY id DESC");
            $stmt->execute(['%' . $search . '%']);
        } else {
            $stmt = $this->db->query("SELECT * FROM products ORDER BY id DESC");
        }
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO products (ten_san_pham, gia, so_luong, hinh_anh, mo_ta) VALUES (?,?,?,?,?)"
        );
        return $stmt->execute([
            $data['ten_san_pham'],
            $data['gia'],
            $data['so_luong'],
            $data['hinh_anh'] ?? null,
            $data['mo_ta'] ?? null,
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE products SET ten_san_pham=?, gia=?, so_luong=?, hinh_anh=?, mo_ta=? WHERE id=?"
        );
        return $stmt->execute([
            $data['ten_san_pham'],
            $data['gia'],
            $data['so_luong'],
            $data['hinh_anh'] ?? null,
            $data['mo_ta'] ?? null,
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id=?");
        return $stmt->execute([$id]);
    }
}
