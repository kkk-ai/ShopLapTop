
<?php

	// Lấy chủ đề cần sửa "đổ" vào form
	$sql = "select * from `tbl_nguoidung` where MaNguoiDung  " ;
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lMaNguoiDungỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}

	$dong = $danhsach->fetch_array(MYSQLI_ASSOC);
?>

<h3>Đổi mật khẩu</h3>





<form action="index.php?do=doimatkhau_xuly" method="post">
	<table class="Form">
		<input type="hidden" name="MaNguoiDung" value="<?php echo $dong['MaNguoiDung']; ?>" />
		<tr>
			<td>Tên người dùng :</td>
			<td><input type="text" name="TenNguoiDung" value="<?php echo $dong['TenNguoiDung']; ?>" /></td>
		</tr>
		<tr>
			<td>Mật khẩu mới:</td>
			<td><input type="password" name="MatKhauMoi"  /></td>
		</tr>
		<tr>
			<td>Xác nhận mật khẩu mới:</td>
			<td><input type="password" name="XacNhanMatKhauMoi" /></td>
		</tr>

	</table>
	
	<input type="submit" value="Cập nhật mật khẩu" />
</form>
