<?php
	// Lấy thông tin từ FORM
	$IdHangOTo = $_POST['IdHangOTo'];
	$TenHangOTo = $_POST['TenHangOTo'];
	
	// Kiểm tra
	if(trim($TenHangOTo) == "")
		ThongBaoLoi("Tên nhà sản xuất không được bỏ trống!");
	else
	{
		$sql = "update `tbl_hangoto` SET `TenHangOTo` = '$TenHangOTo' WHERE `IdHangOTo` = $IdHangOTo";
		$danhsach = $connect->query($sql);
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