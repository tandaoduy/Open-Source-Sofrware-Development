<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form - Bài 1</title>
</head>
<body>
    <style>
        table, tr, td {
            padding: 10px;
            font-size: 20px;
        }
    </style>
<?php
    $length = "";
    $width = "";
    $area = "";

    if (isset($_POST['length']) && isset($_POST['width'])) {
        $length = $_POST['length'];
        $width = $_POST['width'];

        // Kiểm tra dữ liệu hợp lệ
        if (is_numeric($length) && is_numeric($width)) {
            if ($length > 0 && $width > 0) {
                $area = $length * $width;
            } else {
                $area = "Vui lòng nhập số hợp lệ!";
            }
        } else {
            $area = "Vui lòng nhập số hợp lệ!";
        }
    }
?>

    <form action="Bai1.php" method="post">
        <table bgcolor="#FFFADA" align="center" style="border-collapse: collapse;">
            <tr>
                <td colspan="2" align="center" bgcolor="#FFDA77" style="color: red;"><b>DIỆN TÍCH HÌNH CHỮ NHẬT</b></td>
            </tr>
            <tr>
                <td>Chiều dài:</td>
                <td><input type="text" name="length" size="30" value="<?php echo ($length); ?>"></td>
            </tr>
            <tr>
                <td>Chiều rộng:</td>
                <td><input type="text" name="width" size="30" value="<?php echo ($width); ?>"></td>
            </tr>
            <tr>
                <td>Diện tích:</td>
                <td><input type="text" name="area" size="30" style="background-color: #FFDBDB;" readonly value="<?php echo ($area); ?>"></td>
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
