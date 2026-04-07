<?php
	// Lấy thông tin từ FORM
	$MaSanPham = $_POST['MaSanPham'];
	$IdHangOTo = $_POST['IdHangOTo'];
	$TenSanPham = $_POST['TenSanPham'];
	$MoTa = $_POST['MoTa'];
	$DonGia = $_POST['DonGia'];
	$NamSanXuat = $_POST['NamSanXuat'];
	$KieuDang = $_POST['KieuDang'];
	$XuatXu = $_POST['XuatXu'];	
	
	// Kiểm tra các trường bắt buộc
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
		// Kiểm tra và xử lý tệp hình ảnh
		if (isset($_FILES['HinhAnh']) && $_FILES['HinhAnh']['error'] == 0) {
			$allowed_extensions = array('jpg', 'jpeg', 'png', 'gif'); // Định dạng cho phép
			$file_info = pathinfo($_FILES['HinhAnh']['name']);
			$file_extension = strtolower($file_info['extension']);
			
			// Kiểm tra định dạng tệp
			if (!in_array($file_extension, $allowed_extensions)) {
				ThongBaoLoi("Chỉ cho phép tải lên các tệp hình ảnh có định dạng JPG, JPEG, PNG, GIF.");
			}
			
			// Kiểm tra kích thước tệp (ví dụ tối đa 2MB)
			if ($_FILES['HinhAnh']['size'] > 2 * 1024 * 1024) {
				ThongBaoLoi("Kích thước tệp quá lớn. Vui lòng tải lên tệp dưới 2MB.");
			}
			
			// Đường dẫn lưu tệp
			$target_path = "images/" . basename($_FILES['HinhAnh']['name']);
			$target_path1 = "../TrangTin/images/" . basename($_FILES['HinhAnh']['name']);
			
			// Di chuyển tệp lên server
			if (!move_uploaded_file($_FILES['HinhAnh']['tmp_name'], $target_path)) {
				ThongBaoLoi("Tập tin upload không thành công.");
			} else {
				// Copy tệp sang thư mục khác nếu cần
				copy($target_path, $target_path1);
			}
		} else {
			ThongBaoLoi("Không có tệp hình ảnh được tải lên.");
		}

		// Chuẩn bị câu lệnh SQL với Prepared Statements
		$sql = "INSERT INTO `tbl_sanpham` 
				(`MaSanPham`, `TenSanPham`, `IdHangOTo`, `HinhAnh`, `DonGia`, `MoTa`, `XuatXu`, `NamSanXuat`, `KieuDang`, `LuotXem`) 
				VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";
		
		// Sử dụng prepared statement để thực thi câu lệnh SQL
		if ($stmt = $connect->prepare($sql)) {
			// Liên kết các tham số (dữ liệu đầu vào) với câu lệnh chuẩn bị
			$stmt->bind_param("ssisssssi", $MaSanPham, $TenSanPham, $IdHangOTo, $target_path, $DonGia, $MoTa, $XuatXu, $NamSanXuat, $KieuDang);
			
			// Thực thi câu lệnh chuẩn bị
			if ($stmt->execute()) {
				ThongBao("Thêm sản phẩm thành công!");
			} else {
				die("Có lỗi khi thực hiện câu lệnh SQL: " . $stmt->error);
			}
			
			// Đóng statement
			$stmt->close();
		} else {
			die("Không thể chuẩn bị câu lệnh SQL: " . $connect->error);
		}
	}
?>
