<?php
    // // Mảng
    // // Cách khai báo mảng
    // // C1: Sử dụng hàm array()
    // // CT: $tenMang = array(giá trị 1, giá trị 2, ...); || $tenMang = array ();
    // // Dùng cho phiên bản php 5.2 trở xuống
    // $mangSo = array(1, 2, 3, 4, 5);
    // // C2: Sử dụng cú pháp []
    // // Cú pháp: $tenMang = [giá trị 1, giá trị 2, ...]; || $tenMang = [];
    // // Dùng cho phiên bản php 5.3 trở lên
    // $mangSoNho = [1,2,3,4,5];
    // // Lấy giá trị của phần tử trong mảng
    // // Cú pháp: $tenMang[index];
    // echo $mangSo[3]; // In ra giá trị của phần tử có index 3
    // // index của mảng bắt đầu từ 0 đến n-1 (n là số phần tử của mảng)
    // echo $mangSoNho[1]; // In ra giá trị của phần tử có index 1
    // // Thêm phần tử vào mảng
    // // Cú pháp: $tenMang[] = giá trị mới;
    // $mangSo[] = 6; // Thêm phần tử có giá trị 6 vào mảng $mangSo
    // echo "<pre>"; // Thêm thẻ <pre> để định dạng đẹp hơn khi in ra mảng
    // var_dump($mangSo); // In ra cấu trúc và giá trị của mảng $mangSo
    // // Cập nhật giá trị của phần tử trong mảng
    // // Cú pháp: $tenMang[index] = giá trị mới;
    // $mangSo[0] = 10; // Cập nhật giá trị của phần tử có index 0 thành 10
    // var_dump($mangSo); // In ra cấu trúc và giá trị của mảng $mangSo sau khi cập nhật
    // // Xóa phần tử trong mảng
    // // Cú pháp: unset($tenMang[index]);
    // // unset($mangSo[2]); // Xóa phần tử có index 2 khỏi mảng $mangSo
    // // var_dump($mangSo); // In ra cấu trúc và giá trị của mảng $mangSo sau khi xóa
    // // Đếm số phần tử trong mảng
    // // Cú pháp: count($tenMang);
    // echo count($mangSo); // Đếm số phần tử trong mảng $mangSo
    // // Duyệt mảng
    // // Dùng vòng lặp for để duyệt mảng
    // for($i = 0; $i < count($mangSo); $i++){
    //     echo $mangSo[$i] . " "; // In ra giá trị của phần tử có index $i
    // }
    // // Dùng vòng lặp foreach để duyệt mảng
    // // Cú pháp: foreach ($tenMang as $giaTri) { <Khối lệnh> }
    // foreach ($mangSo as $giaTri) {
    //     echo $giaTri . " "; // In ra giá trị của phần tử hiện tại
    // }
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
    // Hạn chấm: ngày 31/03/2026
    // Cho phép dùng mọi loại AI hiện có để hỗ trợ làm bài tập này
    // Mảng liên hợp
    // Mảng liên hợp là mảng mà các phần tử của nó có thể có key (khóa)
    ///  là chuỗi hoặc số nguyên
    // Cú pháp: $tenMang = [key1 => giá trị 1, key2 => giá trị 2, ...];
    // Ví dụ về mảng liên hợp
    $mangSanPham = [
       1 => "Áo thun nam",
        "SP002" => "Quần jean nữ",
        "SP003" => "Giày thể thao"
    ];
    // Lưu ý: Trong mảng liên hợp, key phải là duy nhất, không được trùng lặp
    // Lấy giá trị của phần tử trong mảng liên hợp
    // Cu pháp: $tenMang[key];  
    echo $mangSanPham["SP002"]; // In ra giá trị của phần tử có key "SP002"
    echo "<pre>"; // Thêm thẻ <pre> để định dạng đẹp hơn khi in ra mảng liên hợp
    var_dump($mangSanPham); // In ra cấu trúc và giá trị của mảng liên hợp $mangSanPham 
    // Duyện mảng liên hợp
    // Dùng vòng lặp foreach để duyệt mảng liên hợp
    // Cú pháp: foreach ($tenMang as $key => $giaTri) { <Khối lệnh> }
    foreach ($mangSanPham as $key => $giaTri) {
        echo "Key: $key, Giá trị: $giaTri<br>";
    }
    /// Bt: Khai báo 1 mảng liên hợp có 10 pt 
    // Trong mỗi pt có key là tên viết của quốc gia
    // Giá trị là tên đầy đủ của quốc gia đó
    // Lấy giá trị của phần tử có key là "VN"
    // Mảng Đa chiều (Đi thi)
    // Mảng đa chiều là mảng mà các phần tử của nó có thể là mảng khác
    // Cú pháp: $tenMang = [[mảng 1], [mảng 2], ... ]; 
    // Có thể có thêm nhiều hình thái khác nhau của mảng đa chiều
    // Ví dụ về mảng đa chiều
    // $gioHang = [
    //     ["id" => 1, "ten" => "Áo thun nam", "gia" => 200000],
    //     ["id" => 2, "ten" => "Quần jean nữ", "gia" => 300000],
    //     ["id" => 3, "ten" => "Giày thể thao", "gia" => 500000]
    // ];
    // var_dump($gioHang); // In ra cấu trúc và giá trị của mảng đa chiều $gioHang
    // Lấy giá trị của phần tử trong mảng đa chiều
    // Cú pháp: $tenMang[index][key];
//    echo $gioHang[0]["ten"]; // Lấy giá trị của phần tử có index 0 và key "ten" trong mảng $gioHang
//    echo $gioHang["Mang2"]["gia"]; // Lấy giá trị của phần tử có key "Mang2" và key "gia" trong mảng $gioHang
//    echo $gioHang[2]; // Lấy giá trị của phần tử có index 2 và key "ten" trong mảng $gioHang
   // Duyệt mảng đa chiều
    // Dùng vòng lặp foreach để duyệt mảng đa chiều
    // foreach ($gioHang as $index => $values){
    //     foreach ($values as $key => $giaTri) {
    //         echo "Index: $index, Key: $key, Giá trị: $giaTri<br>";
    //     }
    // }
    // Kết hợp với HTML để hiển thị dữ liệu từ mảng đa chiều dưới dạng bảng
    $products =
    [
        ["id" => 1, "ten" => "Áo thun nam", "gia" => 200000],
        ["id" => 2, "ten" => "Quần jean nữ", "gia" => 300000],
        ["id" => 3, "ten" => "Giày thể thao", "gia" => 500000]
    ];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Danh sách sản phẩm</title>
    </head>
    <body>
        <table>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
            </tr>
            <?php foreach ($products as $product){ ?>
            <tr>
                <td><?php echo $product["id"]; ?></td>
                <td><?php echo $product["ten"]; ?></td>
                <td><?php echo  $product["gia"] ?> VND</td>
            </tr>
            <?php } ?>
        </table>
    </body>
    </html>
    <!-- Bài tập lab 5: Tạo mảng da chiều cho 3 chức năng trong ASM và hiện ra dữ liệu bảng -->
