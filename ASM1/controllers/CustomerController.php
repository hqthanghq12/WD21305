<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../models/CustomerModel.php';

class CustomerController {
    private $model;

    public function __construct() {
        $this->model = new CustomerModel();
    }

    /** Danh sách khách hàng */
    public function index() {
        checkLogin();
        $search    = trim($_GET['search'] ?? '');
        $customers = $this->model->getAll($search);
        require_once __DIR__ . '/../views/customers/index.php';
    }

    /** Form thêm / sửa */
    public function form() {
        checkLogin();
        $id       = (int)($_GET['id'] ?? 0);
        $customer = $id ? $this->model->getById($id) : null;
        require_once __DIR__ . '/../views/customers/form.php';
    }

    /** Lưu */
    public function save() {
        checkLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?page=customers');
            exit;
        }

        $id   = (int)($_POST['id'] ?? 0);
        $data = [
            'ten_khach_hang' => trim($_POST['ten_khach_hang'] ?? ''),
            'email'          => trim($_POST['email'] ?? ''),
            'so_dien_thoai'  => trim($_POST['so_dien_thoai'] ?? ''),
            'dia_chi'        => trim($_POST['dia_chi'] ?? ''),
            'hinh_anh'       => null,
        ];

        if (empty($data['ten_khach_hang']) || empty($data['email'])) {
            $_SESSION['error'] = 'Tên khách hàng và email không được để trống.';
            $redirect = $id ? "&action=customer_form&id=$id" : "&action=customer_form";
            header('Location: ' . BASE_URL . '/index.php?page=customers' . $redirect);
            exit;
        }

        $existing_image = trim($_POST['existing_image'] ?? '');

        if (!empty($_FILES['hinh_anh']['name'])) {
            $uploadResult = $this->uploadImage($_FILES['hinh_anh'], 'customers');
            if ($uploadResult['success']) {
                $data['hinh_anh'] = $uploadResult['path'];
            } else {
                $_SESSION['error'] = $uploadResult['message'];
                $redirect = $id ? "&action=customer_form&id=$id" : "&action=customer_form";
                header('Location: ' . BASE_URL . '/index.php?page=customers' . $redirect);
                exit;
            }
        } else {
            $data['hinh_anh'] = $existing_image ?: null;
        }

        if ($id) {
            $this->model->update($id, $data);
            $_SESSION['success'] = 'Cập nhật khách hàng thành công!';
        } else {
            $this->model->create($data);
            $_SESSION['success'] = 'Thêm khách hàng mới thành công!';
        }

        header('Location: ' . BASE_URL . '/index.php?page=customers');
        exit;
    }

    /** Xóa */
    public function delete() {
        checkLogin();
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $customer = $this->model->getById($id);
            if ($customer && $customer['hinh_anh'] && file_exists(__DIR__ . '/../' . $customer['hinh_anh'])) {
                @unlink(__DIR__ . '/../' . $customer['hinh_anh']);
            }
            $this->model->delete($id);
            $_SESSION['success'] = 'Xóa khách hàng thành công!';
        }
        header('Location: ' . BASE_URL . '/index.php?page=customers');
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
