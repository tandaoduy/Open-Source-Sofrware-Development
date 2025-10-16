<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Form - Bài 2</title>
</head>
<body>
     <style>
        table, tr, td {
            padding: 10px;
            font-size: 20px;
        }
    </style>
    <?php
        // Khai báo biến
        $radius = "";
        $area = "";
        $perimeter = "";

        // Kiểm tra khi form được gửi đi
        if (isset($_POST['radius'])) {
            $radius = $_POST['radius'];
            // Kiểm tra dữ liệu hợp lệ
            if (is_numeric($radius) && $radius > 0) {
                $radius = floatval($radius);
                $area = 3.14 * pow($radius, 2);
                $perimeter = 2 * 3.14 * $radius;
            } else {
                $area = "Vui lòng nhập số hợp lệ!";
                $perimeter = "Vui lòng nhập số hợp lệ!";
            }
        }
    ?>
    <form action="Bai2.php" method="post">
        <table width="50%" align="center"  bgcolor="#FFFADA" style="border-collapse: collapse;">
            <tr>
                <td colspan="2" align="center" bgcolor="#FFDA77" style="color: red;"><b>DIỆN TÍCH và CHU VI <br> HÌNH TRÒN</b></td>
            </tr>
            <tr>
                <td>Bán kính:</td>
                <td><input type="text" name="radius" size="30" value="<?php echo ($radius); ?>"></td>
            </tr>
            <tr>
                <td>Diện tích:</td>
                <td><input type="text" name="area" size="30" style="background-color: #FFDBDB;" readonly value="<?php echo ($area); ?>"></td>
            </tr>
            <tr>
                <td>Chu vi:</td>
                <td><input type="text" name="perimeter" size="30" style="background-color: #FFDBDB;" readonly value="<?php echo ($perimeter); ?>"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Tính">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>