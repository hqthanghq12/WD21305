<?php
/* 
php là ngôn ngữ lập trình phía server, được dùng để phát triển
web
Mỗi lệnh trong php được ngăn cách nhau bằng dấu chấm phẩy (;)
Tập các lệnh trong php được đặt trong cặp thẻ 
<?php <Khối lênh> ?> để phân biệt với HTML
Phần mở rộng tệp mặc định của php là .php
Trong php các từ khóa, tên hàm, tên lớp không biệt chữ hoa 
hay chữ thường, nhưng tên biến thì 
có phân biệt chữ hoa và chữ thường
*/
// comment code (chú thích code) dùng để giải thích 
// chức năng của đoạn code, giúp mình khi xem lại và 
//  người đọc hiểu được ý nghĩa của đoạn code đó 
// có 2 loại comment code:
// 1. comment code 1 dòng: dùng dấu // (ctrl + /)
// 2. comment code nhiều dòng: dùng cặp dấu /* */ (ctrl + shift + /)
// Hiện thị
// Dùng echo và print để hiện thị nội dung ra trình duyệt
echo "Hello World!"; // hiện thị ra trình duyệt dòng chữ Hello World!
print "Xin chào các bạn!"; // hiện thị ra trình duyệt dòng chữ Xin chào các bạn!
// Chạy file php
// 1. Dùng Xampp: thì tất cả file php sẽ được đặt trong thư mục htdocs của Xampp.
// 2. Dùng Laragon: thì tất cả file php sẽ được đặt trong thư mục www của Laragon.
// Sau đó mở trình duyệt và gõ địa chỉ http://localhost/<tên_thư_mục>/tenfile.php 
// để chạy file php
//Lưu ý: file nắm trong bao nhiêu thư mục thì phải gõ đủ tên thư mục 
// đó trong địa chỉ (Không tính thư mục gốc htdocs hoặc www)
// Sau localhost có thể thêm cổng port để nếu cổng port của xampp/laragon khác 80
// thì gõ http://localhost:port/<tên_thư_mục>/tenfile.php
// Kiểu dữ liệu
// 1. String (chuỗi): 
// là một dãy các ký tự được đặt trong dấu nháy đơn hoặc nháy kép
// dấu nháy đơn ('') sẽ giữ nguyên giá trị của chuỗi, 
// dấu nháy kép ("") sẽ cho phép biến trong chuỗi được giải thích 
// và hiển thị giá trị của biến đó
// 2. Integer (số nguyên): là một số không có phần thập phân
// 3. Float (số thực): là một số có phần thập phân
// 4. Boolean (kiểu boolean): có hai giá trị là true (đúng) và false (sai)
// 5. Array (mảng): là một tập hợp các giá trị được lưu trữ trong một biến (Học sau)
// 6. Object (đối tượng): là một thực thể có thuộc tính và phương thức (Học ở php1 )
// 7. Null: là một giá trị đặc biệt đại diện cho không có giá trị nào
// Biến là gì?
// Biến là nơi lưu trữ liệu, có thể thay đổi giá trị 
// trong quá trình thực thi chương trình
// Khai báo biến trong php: dùng dấu $ trước tên biến
// Cú pháp: $ten_bien = gia_tri; | $ten_bien; (khai báo biến nhưng chưa gán giá trị)
// Biến trong php không cần đinh rõ kiểu dữ liệu
// Ví dụ
$ten = "Nguyễn Văn A"; // biến ten có kiểu dữ liệu string
$ten = 123; // biến ten có kiểu dữ liệu integer
// Ôn tập kiến thức và tìm hiểu về toán tử trong php