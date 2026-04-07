<?php
// Kiểm tra xem có tham số 'id' trong URL hay không
	if (isset($_GET['id'])) {
    // Lấy id từ tham số URL và bảo vệ đầu vào
    $id = mysqli_real_escape_string($connect, $_GET['id']);

    // Truy vấn cơ sở dữ liệu để lấy thông tin chi tiết sản phẩm
    $sql = "SELECT A.*, B.TenHangOTo 
            FROM tbl_sanpham A
            JOIN tbl_hangoto B ON A.IdHangOTo = B.IdHangOTo
            WHERE A.MaSanPham = '$id'";

    $result = $connect->query($sql);

    // Nếu không có sản phẩm nào với id này
    if ($result->num_rows == 0) {
        echo "Sản phẩm không tồn tại.";
        exit();
    }

    // Lấy dữ liệu sản phẩm
    $dong = $result->fetch_assoc();
?>


    <h3>Thông tin chi tiết sản phẩm</h3>

    <table border="1">
        <tr>
            <th>Mã sản phẩm</th>
            <td><?php echo $dong['MaSanPham']; ?></td>
        </tr>
        <tr>
            <th>Tên sản phẩm</th>
            <td><?php echo $dong['TenSanPham']; ?></td>
        </tr>
        <tr>
            <th>Hãng ô tô</th>
            <td><?php echo $dong['TenHangOTo']; ?></td> <!-- Sửa thành TenHangOTo để hiển thị tên hãng -->
        </tr>
        <tr>
            <th>Hình ảnh</th>
            <td><img src="<?php echo $dong['HinhAnh']; ?>" width="200" /></td>
        </tr>
        <tr>
            <th>Giá</th>
            <td><?php echo number_format($dong['DonGia'], 0, ',', '.') . ' VND'; ?></td>
        </tr>
        <tr>
            <th>Mô tả</th>
            <td><?php echo $dong['MoTa']; ?></td>
        </tr>
    </table>

    <!-- Link trở lại danh sách sản phẩm -->
    <a href="index.php?do=sanpham">Trở lại danh sách sản phẩm</a>

<?php
} else {
    echo "Không có mã sản phẩm!";
}
?>
