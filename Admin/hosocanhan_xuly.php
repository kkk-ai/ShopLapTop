<?php
// Kiểm tra xem biểu mẫu đã được gửi đi chưa
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ biểu mẫu
    $NguoiDung = $_POST['MaNguoiDung'];
    $TenNguoiDung = $_POST['HoVaTen'];  // Lấy "HoVaTen" thay vì "TenNguoiDung"
    $TenDangNhap = $_POST['TenDangNhap'];

    // Sử dụng prepared statements để tránh SQL Injection
    $updateSql = $connect->prepare("UPDATE tbl_nguoidung SET TenNguoiDung = ? WHERE MaNguoiDung = ?");
    $updateSql->bind_param("ss", $TenNguoiDung, $NguoiDung);

    // Thực thi câu lệnh SQL
    if ($updateSql->execute()) {
        echo "Cập nhật hồ sơ thành công.";
    } else {
        echo "Lỗi khi cập nhật hồ sơ: " . $updateSql->error;
    }

    // Đóng câu lệnh prepared statement
    $updateSql->close();
}
?>