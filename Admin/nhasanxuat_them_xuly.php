<?php
	// Lấy thông tin từ FORM
	$TenHangOTo = $_POST['TenHangOTo'];
	
	// Kiểm tra
	if(trim($TenHangOTo) == "")
		ThongBaoLoi("Tên nhà sản xuất không được bỏ trống!");
	else
	{
		$sql = "INSERT INTO `tbl_hangoto`(`TenHangOTo`) VALUES ('$TenHangOTo')";
		$danhsach = $connect->query($sql);
		echo $sql;
		//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
		if (!$danhsach) {
			die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
			exit();
		}
		else
		{
			header("Location: index.php?do=nhasanxuat");
		}	
		
	}
?>