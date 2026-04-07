<?php
// Lấy thông tin người dùng từ session
$MaND = $_SESSION['MaND'];  // Đây là id người dùng từ session

// Truy vấn dữ liệu người dùng từ cơ sở dữ liệu
$sql = "SELECT * FROM `tbl_nguoidung` WHERE MaNguoiDung = ?";
$danhsach = $connect->prepare($sql);
$danhsach->bind_param("s", $MaND);
$danhsach->execute();
$result = $danhsach->get_result();

// Kiểm tra kết quả trả về
if ($result->num_rows == 0) {
    die("Không tìm thấy người dùng.");
}

$dong = $result->fetch_assoc();
?>

<h3>Danh sách người dùng</h3>
<form action="index.php?do=hosocanhan_capnhat_xuly" method="post">
    <table class="Form">
        <input type="hidden" value="<?php echo $dong['MaNguoiDung']; ?>" name="MaNguoiDung" />
        <tr>
            <td>Họ và tên:</td>
            <td><input type="text" value="<?php echo $dong['TenNguoiDung']; ?>" name="HoVaTen" /></td>
        </tr>
        <tr>
            <td>Tên đăng nhập:</td>
            <td><input type="text" value="<?php echo $dong['TenDangNhap']; ?>" name="TenDangNhap" readonly /></td>
        </tr>
    </table>

    <input type="submit" value="Cập nhập người dùng" />
</form>


