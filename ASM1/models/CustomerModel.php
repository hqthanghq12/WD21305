<?php
require_once __DIR__ . '/../config/database.php';

class CustomerModel {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function getAll($search = '') {
        if ($search) {
            $stmt = $this->db->prepare(
                "SELECT * FROM customers WHERE ten_khach_hang LIKE ? OR email LIKE ? OR so_dien_thoai LIKE ? ORDER BY id DESC"
            );
            $like = '%' . $search . '%';
            $stmt->execute([$like, $like, $like]);
        } else {
            $stmt = $this->db->query("SELECT * FROM customers ORDER BY id DESC");
        }
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    }

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO customers (ten_khach_hang, email, so_dien_thoai, dia_chi, hinh_anh) VALUES (?,?,?,?,?)"
        );
        return $stmt->execute([
            $data['ten_khach_hang'],
            $data['email'],
            $data['so_dien_thoai'] ?? null,
            $data['dia_chi'] ?? null,
            $data['hinh_anh'] ?? null,
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE customers SET ten_khach_hang=?, email=?, so_dien_thoai=?, dia_chi=?, hinh_anh=? WHERE id=?"
        );
        return $stmt->execute([
            $data['ten_khach_hang'],
            $data['email'],
            $data['so_dien_thoai'] ?? null,
            $data['dia_chi'] ?? null,
            $data['hinh_anh'] ?? null,
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM customers WHERE id=?");
        return $stmt->execute([$id]);
    }
}
