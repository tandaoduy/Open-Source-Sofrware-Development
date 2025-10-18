<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THÔNG TIN HÃNG SỮA</title>
    <style>
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <?php
    include_once 'config.php';

    // Kết nối
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Kết nối thất bại: " . htmlspecialchars($conn->connect_error));
    }

    // Truy vấn bảng hang_sua
    $sql = "SELECT Ma_hang_sua, Ten_hang_sua, Dia_chi, Dien_thoai, Email FROM hang_sua";
    $result = $conn->query($sql);


    if ($result === false) {
        echo '<p style="color:red; text-align:center;">Lỗi truy vấn: ' . htmlspecialchars($conn->error) . '</p>';
    } else {
        echo '<table>';
        echo '<h1 style=" color: red; text-align:center;">THÔNG TIN HÃNG SỮA</h1>';
        echo '<table>';
        echo '<tr>
                <th style = "text-align: center;">Mã HS</th>
                <th style = "text-align: center;">Tên hãng sữa</th>
                <th style = "text-align: center;">Địa chỉ</th>
                <th style = "text-align: center;">Điện thoại</th>
                <th style = "text-align: center;">Email</th>
            </tr>';
        if ($result->num_rows > 0) {
           while ($row = $result->fetch_array()) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($row['Ma_hang_sua']) . '</td>';
                echo '<td>' . htmlspecialchars($row['Ten_hang_sua']) . '</td>';
                echo '<td>' . htmlspecialchars($row['Dia_chi']) . '</td>';
                echo '<td>' . htmlspecialchars($row['Dien_thoai']) . '</td>';
                echo '<td>' . htmlspecialchars($row['Email']) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="5" style="text-align:center;">Không có dữ liệu</td></tr>';
        }
        echo '</table>';
    }
    $conn->close();
    ?>
</body>
</html>