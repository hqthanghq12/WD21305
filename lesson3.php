<?php
// Hằng số là gì?
// Hằng số là một giá trị cố định, 
// không thể thay đổi trong 
// quá trình thực thi chương trình
// Đặt tên hằng số viết hoa tất cả các ký tự
// Khai báo hằng số trong php: dùng hàm define()
// Cú pháp: define('TEN_HANG_SO', gia_tri);
// Ví dụ
define('PI', 3.14); 
// khai báo hằng số PI có giá trị
// khai báo hằng số bằng const
const GRAVITY = 9.81;
// Phiên bản php 5.3 trở lên mới hỗ trợ 
// cách khai báo hằng số bằng const
// khai báo hằng số GRAVITY có giá trị
// Cấu trúc điều kiện
// Cấu trúc điều kiện dung để thực thi hành động 
// Trong các điều kiện khác nhau
// if => nếu đúng điều kiện thì khối lệnh 
// được thực thi, nếu sai thì khối lệnh sẽ bị bỏ qua
// Cú pháp:
// if (điều kiện) {
//   <Khối lệnh>
// }
// Nếu điểm >= 5  thì hiện chưa Pass
$diemSo = 7;
if($diemSo >= 5){
    echo "Chúc mừng bạn đã Pass!";
}
// if else => Nếu điều kiện đúng thì khối lệnh 
//  trong if được thực thi, nếu điều kiện sai thì 
//  khối lệnh trong else được thực thi
// Cú pháp:
// if (điều kiện) {
//   <Khối lệnh 1>
// } else { 
//   <Khối lệnh 2>
// }
// Nếu điểm >= 5  thì hiện chưa Pass,
//  ngược lại thì hiện chưa Pass
$diemSo = 3;
if($diemSo >= 5){
    echo "Chúc mừng bạn đã Pass!";
} else {
    echo "Rất tiếc bạn chưa Pass!";
}
// if elseif else
// switch case
// Tìm hiểu if elseif else; switch case
// Giải phương trình bậc nhất một ẩn
// ax + b = 0
// Giải phương trình bậc hai một ẩn
// ax^2 + bx + c = 0
// Vòng lặp
// vòng lặp dùng để thực thi một khối lệnh nhiều lần
// vòng lặp for
// cú pháp:
// for (khởi tạo biến; điều kiện; bước nhảy) {
//   <Khối lệnh>
// }
// In dãy số từ 1 đến 10
for($i = 1; $i <= 10; $i++){
    echo $i . " ";
}
// vòng lặp while
// cú pháp:
// while (điều kiện) {
//   <Khối lệnh>
// }
// In dãy số từ 1 đến 10
$i = 1;
while($i <= 10){
    echo $i . " ";
    $i++;
}
// vòng lặp do while
// cú pháp:
// do {
//   <Khối lệnh>
// } while (điều kiện);
// In dãy số từ 1 đến 10
$i = 1;
do {
    echo $i . " ";
    $i++;
} while($i <= 10);
// in dãy chẵn từ 1 đến 100
// in dãy nguyên tố từ 1 đến 100
// in dãy số Fibonacci từ 1 đến 100
?>