<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include_once("config.php");
    $conn = new mysqli($servername, $username, $password, $dbname);
    if (!$conn) {
        die("Kết nối thất bại: " . mysqli_connect_error());
    }
    
    // Thiết lập số dòng trên mỗi trang
    $rowsPerPage = 5;
    
    // Xác định trang hiện tại
    if (!isset($_GET['page'])) {
        $_GET['page'] = 1;
    }
    $pageNum = $_GET['page'];
    $offset = ($pageNum - 1) * $rowsPerPage;
    $sql = "
        SELECT s.Ten_sua, hs.Ten_hang_sua, ls.Ten_loai, s.Trong_luong, s.Don_gia
        FROM sua AS s
        JOIN hang_sua AS hs ON s.Ma_hang_sua = hs.Ma_hang_sua
        JOIN loai_sua AS ls ON s.Ma_loai_sua = ls.Ma_loai_sua
        LIMIT $offset, $rowsPerPage
    ";
    // Thực thi
    //$result = mysqli_query($conn, $query);
   $result = $conn->query($sql); 
    // Đếm tổng số dòng để tính tổng số trang
    $re = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sua");
    $row = mysqli_fetch_assoc($re);
    $numRows = $row['total'];
    // Tổng số trang
    $maxPage = ceil($numRows / $rowsPerPage);
    
    // Hiển thị bảng
    if (mysqli_num_rows($result) > 0) {
        echo "<p align='center'><font size='5' color='blue'><b>THÔNG TIN SỮA</b></font></p>";
        echo "<table align='center' width='70%' border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; text-align:center;'>";
        echo "<tr>
                <th>Số TT</th>
                <th>Tên sữa</th>
                <th>Hãng sữa</th>
                <th>Loại sữa</th>
                <th>Trọng lượng</th>
                <th>Đơn giá</th>
              </tr>";
    
        $count = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $count++;
            echo "<tr >
                    <td>".(($pageNum-1)*$rowsPerPage + $count)."</td>
                    <td>{$row['Ten_sua']}</td>
                    <td>{$row['Ten_hang_sua']}</td>
                    <td>{$row['Ten_loai']}</td>
                    <td>{$row['Trong_luong']} gram</td>
                    <td>".number_format($row['Don_gia'], 0, ',', '.')." VNĐ</td>
                  </tr>";
        }
        echo "</table>";
    
        // Hiển thị thanh phân trang
        echo "<div style='text-align:center; margin-top:10px;'>";
        if ($pageNum > 1) {
            echo "<a href='".$_SERVER['PHP_SELF']."?page=".($pageNum-1)."'> Trước</a> ";
        }
        for ($i = 1; $i <= $maxPage; $i++) {
            if ($i == $pageNum) echo "<b>$i</b> ";
            else echo "<a href='".$_SERVER['PHP_SELF']."?page=$i'>$i</a> ";
        }
        if ($pageNum < $maxPage) {
            echo "<a href='".$_SERVER['PHP_SELF']."?page=".($pageNum+1)."'> Sau</a>";
        }
        echo "</div>";
    } else {
        echo "<p align='center'>Không có dữ liệu!</p>";
    }
    
    mysqli_close($conn);
    ?>
</body>
</html>