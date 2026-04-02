-- Tạo database
CREATE DATABASE IF NOT EXISTS asm1_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE asm1_admin;

-- Bảng admin
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng sản phẩm
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_san_pham VARCHAR(255) NOT NULL,
    gia DECIMAL(15,0) NOT NULL DEFAULT 0,
    so_luong INT NOT NULL DEFAULT 0,
    hinh_anh VARCHAR(255) DEFAULT NULL,
    mo_ta TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bảng khách hàng
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_khach_hang VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    so_dien_thoai VARCHAR(20) DEFAULT NULL,
    dia_chi VARCHAR(500) DEFAULT NULL,
    hinh_anh VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tài khoản admin mặc định (password: admin123)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Dữ liệu mẫu sản phẩm
INSERT INTO products (ten_san_pham, gia, so_luong, mo_ta) VALUES
('iPhone 15 Pro Max', 34990000, 50, 'Điện thoại Apple iPhone 15 Pro Max 256GB - Chip A17 Pro mạnh mẽ'),
('Samsung Galaxy S24 Ultra', 29990000, 30, 'Điện thoại Samsung Galaxy S24 Ultra 256GB - Camera 200MP'),
('Laptop Dell XPS 15', 45000000, 20, 'Laptop Dell XPS 15 9530 - Core i7, RAM 16GB, SSD 512GB'),
('Tai nghe Sony WH-1000XM5', 8990000, 100, 'Tai nghe chống ồn Sony WH-1000XM5 - 30 giờ pin'),
('Apple Watch Series 9', 12990000, 45, 'Đồng hồ thông minh Apple Watch Series 9 GPS 45mm');

-- Dữ liệu mẫu khách hàng
INSERT INTO customers (ten_khach_hang, email, so_dien_thoai, dia_chi) VALUES
('Nguyễn Văn An', 'nguyenvanan@email.com', '0901234567', '123 Lê Lợi, Quận 1, TP.HCM'),
('Trần Thị Bình', 'tranthiibình@email.com', '0912345678', '456 Nguyễn Huệ, Quận 1, TP.HCM'),
('Lê Văn Cường', 'levancuong@email.com', '0923456789', '789 Điện Biên Phủ, Quận 3, TP.HCM'),
('Phạm Thị Dung', 'phamthidung@email.com', '0934567890', '321 Võ Thị Sáu, Quận 3, TP.HCM'),
('Hoàng Văn Em', 'hoangvanem@email.com', '0945678901', '654 Pasteur, Quận 3, TP.HCM');
