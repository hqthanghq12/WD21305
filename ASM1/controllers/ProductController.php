<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../models/ProductModel.php';

class ProductController {
    private $model;

    public function __construct() {
        $this->model = new ProductModel();
    }

    /** Danh sách sản phẩm */
    public function index() {
        checkLogin();
        $search   = trim($_GET['search'] ?? '');
        $products = $this->model->getAll($search);
        require_once __DIR__ . '/../views/products/index.php';
    }

    /** Form thêm / sửa */
    public function form() {
        checkLogin();
        $id      = (int)($_GET['id'] ?? 0);
        $product = $id ? $this->model->getById($id) : null;
        require_once __DIR__ . '/../views/products/form.php';
    }

    /** Lưu (thêm hoặc cập nhật) */
    public function save() {
        checkLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?page=products');
            exit;
        }

        $id  = (int)($_POST['id'] ?? 0);
        $data = [
            'ten_san_pham' => trim($_POST['ten_san_pham'] ?? ''),
            'gia'          => (float)($_POST['gia'] ?? 0),
            'so_luong'     => (int)($_POST['so_luong'] ?? 0),
            'mo_ta'        => trim($_POST['mo_ta'] ?? ''),
            'hinh_anh'     => null,
        ];

        // Validate basic
        if (empty($data['ten_san_pham'])) {
            $_SESSION['error'] = 'Tên sản phẩm không được để trống.';
            $redirect = $id ? "&action=product_form&id=$id" : "&action=product_form";
            header('Location: ' . BASE_URL . '/index.php?page=products' . $redirect);
            exit;
        }

        // Handle existing image
        $existing_image = trim($_POST['existing_image'] ?? '');

        // Upload ảnh
        if (!empty($_FILES['hinh_anh']['name'])) {
            $uploadResult = $this->uploadImage($_FILES['hinh_anh'], 'products');
            if ($uploadResult['success']) {
                $data['hinh_anh'] = $uploadResult['path'];
            } else {
                $_SESSION['error'] = $uploadResult['message'];
                $redirect = $id ? "&action=product_form&id=$id" : "&action=product_form";
                header('Location: ' . BASE_URL . '/index.php?page=products' . $redirect);
                exit;
            }
        } else {
            $data['hinh_anh'] = $existing_image ?: null;
        }

        if ($id) {
            $this->model->update($id, $data);
            $_SESSION['success'] = 'Cập nhật sản phẩm thành công!';
        } else {
            $this->model->create($data);
            $_SESSION['success'] = 'Thêm sản phẩm mới thành công!';
        }

        header('Location: ' . BASE_URL . '/index.php?page=products');
        exit;
    }

    /** Xóa sản phẩm */
    public function delete() {
        checkLogin();
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $product = $this->model->getById($id);
            if ($product && $product['hinh_anh'] && file_exists(__DIR__ . '/../' . $product['hinh_anh'])) {
                @unlink(__DIR__ . '/../' . $product['hinh_anh']);
            }
            $this->model->delete($id);
            $_SESSION['success'] = 'Xóa sản phẩm thành công!';
        }
        header('Location: ' . BASE_URL . '/index.php?page=products');
        exit;
    }

    private function uploadImage($file, $folder) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            return ['success' => false, 'message' => 'Chỉ chấp nhận file ảnh: jpg, jpeg, png, gif, webp.'];
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            return ['success' => false, 'message' => 'Kích thước ảnh không được vượt quá 5MB.'];
        }

        $dir      = __DIR__ . "/../assets/images/$folder/";
        $filename = uniqid() . '.' . $ext;
        $dest     = $dir . $filename;

        if (!is_dir($dir)) mkdir($dir, 0777, true);
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['success' => false, 'message' => 'Upload ảnh thất bại.'];
        }

        return ['success' => true, 'path' => "assets/images/$folder/$filename"];
    }
}
