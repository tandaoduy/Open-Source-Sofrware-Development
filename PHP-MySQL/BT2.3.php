<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THÔNG TIN SỮA</title>
    <style>
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
        td.center { text-align: center; }
        tr:nth-child(even) { background-color: #FEE0C1; }
        .gender-icon { width: 40px; height: 40px; object-fit: contain; }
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

    // Truy vấn bảng khach_hang
    $sql = "SELECT Ma_khach_hang, Ten_khach_hang, Phai, Dia_chi, Dien_thoai FROM khach_hang";
    $result = $conn->query($sql);

    if ($result === false) {
        echo '<p style="color:red; text-align:center;">Lỗi truy vấn: ' . htmlspecialchars($conn->error) . '</p>';
    } else {
        echo '<table>';
        echo '<h1 style=" color: red; text-align:center;">THÔNG TIN KHÁCH HÀNG</h1>';
        echo '<tr>
                <th style="color: red; text-align: center;">Mã KH</th>
                <th style="color: red; text-align: center;">Tên khách hàng</th>
                <th style="color: red; text-align: center;">Giới tính</th>
                <th style="color: red; text-align: center;">Địa chỉ</th>
                <th style="color: red; text-align: center;">Số điện thoại</th>
            </tr>';
        if ($result->num_rows > 0) {
           while ($row = $result->fetch_array()) {
                echo '<tr>';
                echo '<td class="center">' . htmlspecialchars($row['Ma_khach_hang']) . '</td>';
                echo '<td>' . htmlspecialchars($row['Ten_khach_hang']) . '</td>';
                echo '<td class="center">' . (($row['Phai'] == 1)
                    ? '<img class="gender-icon" src="nu.png" alt="Nu">'
                    : '<img class="gender-icon" src="nam.png" alt="Nam">') . '</td>';
                echo '<td>' . htmlspecialchars($row['Dia_chi']) . '</td>';
                echo '<td class="center">' . htmlspecialchars($row['Dien_thoai']) . '</td>';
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