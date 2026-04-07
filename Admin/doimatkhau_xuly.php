
<?php
// Lấy thông tin từ FORM
$MaNguoiDung = $_POST['MaNguoiDung'];
$TenNguoiDung = $_POST['TenNguoiDung'];
$MatKhauMoi = $_POST['MatKhauMoi'];
$XacNhanMatKhauMoi = $_POST['XacNhanMatKhauMoi'];

// Kiểm tra xác nhận mật khẩu
if ($MatKhauMoi != $XacNhanMatKhauMoi) {
    BaoLoi("Xác nhận mật khẩu không đúng!");
    exit();
}

// Bảo mật mật khẩu, mã hóa mật khẩu mới

// Kết nối cơ sở dữ liệu và bảo vệ các tham số khỏi SQL injection
$MaNguoiDung = mysqli_real_escape_string($connect, $MaNguoiDung);

// Cập nhật mật khẩu trong cơ sở dữ liệu
$sql = "UPDATE `tbl_nguoidung` SET `MatKhau` = '$MatKhauMoi' WHERE `MaNguoiDung` = '$MaNguoiDung'";

$danhsach = $connect->query($sql);

// Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
if (!$danhsach) {
    die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
    exit();
} else {
    echo "Cập nhật mật khẩu thành công!";
}
?>
