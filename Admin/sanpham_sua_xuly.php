<?php
	// Lấy thông tin từ FORM
	$IdSanPham = $_POST['IdSanPham']; 
	$MaSanPham = $_POST['MaSanPham'];
	$IdHangOTo = $_POST['IdHangOTo'];
	$TenSanPham = $_POST['TenSanPham'];
	$MoTa = $_POST['MoTa'];
	$DonGia = $_POST['DonGia'];
	$NamSanXuat = $_POST['NamSanXuat'];
	$KieuDang = $_POST['KieuDang'];
	$XuatXu = $_POST['XuatXu'];	

	// Kiểm tra các trường không được bỏ trống
	if(trim($MaSanPham) == "")
		ThongBaoLoi("Mã sản phẩm không được bỏ trống!");
	elseif(trim($IdHangOTo) == "")
		ThongBaoLoi("Chưa chọn nhà sản xuất!");
	elseif(trim($TenSanPham) == "")
		ThongBaoLoi("Tên sản phẩm không được bỏ trống!");
	elseif(trim($MoTa) == "")
		ThongBaoLoi("Mô tả không được bỏ trống!");
	elseif(trim($DonGia) == "" || !is_numeric($DonGia))
		ThongBaoLoi("Đơn giá phải là một số hợp lệ!");
	elseif(trim($NamSanXuat) == "" || !is_numeric($NamSanXuat))
		ThongBaoLoi("Năm sản xuất phải là một số hợp lệ!");
	elseif(trim($KieuDang) == "")
		ThongBaoLoi("Kiểu dáng không được bỏ trống!");
	elseif(trim($XuatXu) == "")
		ThongBaoLoi("Xuất xứ không được bỏ trống!");
	else
	{	
		// Chuẩn bị câu lệnh SQL với Prepared Statements
		$sql = "UPDATE `tbl_sanpham`
				SET MaSanPham = ?, 
					TenSanPham = ?, 
					IdHangOTo = ?, 
					DonGia = ?, 
					MoTa = ?, 
					NamSanXuat = ?, 
					KieuDang = ?, 
					XuatXu = ?
				WHERE IdSanPham = ?";
		
		// Sử dụng prepared statement để thực thi câu lệnh SQL
		if ($stmt = $connect->prepare($sql)) {
			// Liên kết các tham số (dữ liệu đầu vào) với câu lệnh chuẩn bị
			$stmt->bind_param("ssisssssi", $MaSanPham, $TenSanPham, $IdHangOTo, $DonGia, $MoTa, $NamSanXuat, $KieuDang, $XuatXu, $IdSanPham);
			
			// Thực thi câu lệnh chuẩn bị
			if ($stmt->execute()) {
				// Chuyển hướng người dùng về trang danh sách nhà sản xuất
				header("Location: index.php?do=sanpham");
			} else {
				die("Có lỗi khi thực hiện câu lệnh SQL: " . $stmt->error);
			}
			
			// Đóng statement
			$stmt->close();
		} else {
			die("Không thể chuẩn bị câu lệnh SQL: " . $connect->error);
		}
	}
	
	
	
	
	//khi sua thong tin san phaam bi loi nhay  id hang o to ra so 0
?>



