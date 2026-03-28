<?php
    // Mảng
    // Cách khai báo mảng
    // C1: Sử dụng hàm array()
    // CT: $tenMang = array(giá trị 1, giá trị 2, ...); || $tenMang = array ();
    // Dùng cho phiên bản php 5.2 trở xuống
    $mangSo = array(1, 2, 3, 4, 5);
    // C2: Sử dụng cú pháp []
    // Cú pháp: $tenMang = [giá trị 1, giá trị 2, ...]; || $tenMang = [];
    // Dùng cho phiên bản php 5.3 trở lên
    $mangSoNho = [1,2,3,4,5];
    // Lấy giá trị của phần tử trong mảng
    // Cú pháp: $tenMang[index];
    echo $mangSo[3]; // In ra giá trị của phần tử có index 3
    // index của mảng bắt đầu từ 0 đến n-1 (n là số phần tử của mảng)
    echo $mangSoNho[1]; // In ra giá trị của phần tử có index 1
    // Thêm phần tử vào mảng
    // Cú pháp: $tenMang[] = giá trị mới;
    $mangSo[] = 6; // Thêm phần tử có giá trị 6 vào mảng $mangSo
    echo "<pre>"; // Thêm thẻ <pre> để định dạng đẹp hơn khi in ra mảng
    var_dump($mangSo); // In ra cấu trúc và giá trị của mảng $mangSo
    // Cập nhật giá trị của phần tử trong mảng
    // Cú pháp: $tenMang[index] = giá trị mới;
    $mangSo[0] = 10; // Cập nhật giá trị của phần tử có index 0 thành 10
    var_dump($mangSo); // In ra cấu trúc và giá trị của mảng $mangSo sau khi cập nhật
    // Xóa phần tử trong mảng
    // Cú pháp: unset($tenMang[index]);
    // unset($mangSo[2]); // Xóa phần tử có index 2 khỏi mảng $mangSo
    // var_dump($mangSo); // In ra cấu trúc và giá trị của mảng $mangSo sau khi xóa
    // Đếm số phần tử trong mảng
    // Cú pháp: count($tenMang);
    echo count($mangSo); // Đếm số phần tử trong mảng $mangSo
    // Duyệt mảng
    // Dùng vòng lặp for để duyệt mảng
    for($i = 0; $i < count($mangSo); $i++){
        echo $mangSo[$i] . " "; // In ra giá trị của phần tử có index $i
    }
    // Dùng vòng lặp foreach để duyệt mảng
    // Cú pháp: foreach ($tenMang as $giaTri) { <Khối lệnh> }
    foreach ($mangSo as $giaTri) {
        echo $giaTri . " "; // In ra giá trị của phần tử hiện tại
    }
    /// ASM
    // Xây dưng giao diện admin cho 3 chức năng: 
    // Quản lý sản phẩm, quản lý khách hàng, Đăng nhập
    // Với mỗi các chức năng như quản lý sản phẩm, quản lý khách hàng 
    // sẽ có các chức năng con như: Thêm, sửa, xem danh sách
    // Xem danh sách sản phẩm, xem danh sách khách hàng 
    // Để dạng bảng
    // Yều cầu về trường dữ liệu: 
    // Sản phẩm: id, tên sản phẩm, giá, số lượng, hình ảnh, mô tả
    // Khách hàng: id, tên khách hàng, email, số điện thoại, địa chỉ, hình ảnh
    

?>