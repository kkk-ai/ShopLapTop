<?php


	$MaSP = $_GET['id'];
	
	$sql = "select * from `tbl_sanpham` where MaSanPham = '$MaSP'";
	
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	
	$dong = $danhsach->fetch_array(MYSQLI_ASSOC)
?>
<h3>Sửa sản phẩm</h3>
<form action="index.php?do=sanpham_sua_xuly" method="post">
	<table class="FormDangBaiViet">
		
		<input type="hidden" name="IdSanPham" value="<?php echo $dong['IdSanPham']; ?>" />
		<tr>
			<td>
				<span class="MyFormLabel">Mã sản phẩm:</span>
				<input type="text" name="MaSanPham" value="<?php echo $dong['MaSanPham']; ?>" />
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Tên sản phẩm:</span>
				<input type="text" name="TenSanPham" value="<?php echo $dong['TenSanPham']; ?>" />
			</td>
		</tr>
	
		<tr>
			<td>
				<span class="MyFormLabel">Hãng ô tô:</span>
				<select name="IdHangOTo">
					<option value="">-- Chọn --</option>
					<?php
						$sql = "SELECT * FROM `tbl_hangoto` WHERE 1 ORDER BY TenHangOTo";
						$danhsach = $connect->query($sql);
						//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
						if (!$danhsach) {
							die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
							exit();
						}

						
						while ($dong = $danhsach->fetch_array(MYSQLI_ASSOC)) 
						{
							echo "<option value='" . $dong['IdHangOTo'] . "'>" 
							.$dong['TenHangOTo'] . "</option>";
						}
					?>
				</select>
			</td>
		</tr>
		<tr>
            <td>
                <span class="MyFormLabel">Đơn giá: </span>
                <input type="text" name="DonGia" value="<?php echo $dong['DonGia']; ?>" />
            </td>
        </tr>
        <tr>
            <td>
                <span class="MyFormLabel">Năm sản xuất: </span>
                <input type="text" name="NamSanXuat" value="<?php echo $dong['NamSanXuat']; ?>" />
            </td>
        </tr>
        <tr>
            <td>
                <span class="MyFormLabel">Xuất xứ: </span>
                <input type="text" name="XuatXu" value="<?php echo $dong['XuatXu']; ?>" />
            </td>
        </tr>
        <tr>
            <td>
                <span class="MyFormLabel">Kiểu dáng: </span>
                <input type="text" name="KieuDang" value="<?php echo $dong['KieuDang']; ?>" />
            </td>
        </tr>
        <tr>
            <td>
                <span class="MyFormLabel">Mô tả: </span>
                <textarea name="MoTa" id="MoTa"><?php echo  $dong['MoTa']; ?></textarea>
                <script type="text/javascript">
                    var editor = CKEDITOR.replace('MoTa');
                    CKFinder.setupCKEditor(editor, '/trangtin_v0.6/scripts/ckfinder/');
                </script>
            </td>
        </tr>
	</table>
	
	<input type="submit" value="Cập nhật" />
</form>
