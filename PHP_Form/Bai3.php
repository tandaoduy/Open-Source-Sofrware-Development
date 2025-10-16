<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form - Bài 3</title>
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
        $name = "";
        $old_index = "";
        $new_index = "";
        $unit_price = 20000; 
        $money = "";

        // Kiểm tra khi người dùng nhấn nút submit
        if (isset($_POST['name']) && isset($_POST['old_index']) && isset($_POST['new_index'])) {
            $name = $_POST['name'];
            $old_index = $_POST['old_index'];
            $new_index = $_POST['new_index'];

            // Kiểm tra dữ liệu hợp lệ
            if (is_numeric($old_index) && is_numeric($new_index) && $new_index >= $old_index && $old_index >= 0) {
                $money = ($new_index - $old_index) * $unit_price;
            } else {
                $money = "Dữ liệu không hợp lệ!";
            }
        }
    ?>

    <form action="Bai3.php" method="post">
        <table width="40%" align="center"  bgcolor="#FFFADA" style="border-collapse: collapse;">
            <tr>
                <td colspan="3" align="center" bgcolor="#FFDA77" style="color: red;"><b>THANH TOÁN HOÁ ĐƠN TIỀN ĐIỆN</b></td>
            </tr>
            <tr>
                <td>Tên chủ hộ:</td>
                <td><input type="text" name="name" size="30" value="<?php echo ($name); ?>"></td>
                <td></td>
            </tr>
            <tr>
                <td>Chỉ số cũ:</td>
                <td><input type="text" name="old_index" size="30" value="<?php echo ($old_index); ?>"></td>
                <td>(Kw)</td>
            </tr>
            <tr>
                <td>Chỉ số mới:</td>
                <td><input type="text" name="new_index" size="30" value="<?php echo ($new_index); ?>"></td>
                <td>(Kw)</td>
            </tr>
            <tr>
                <td>Đơn giá:</td>
                <td><input type="text" name="unit_price" size="30" value="<?php echo ($unit_price); ?>"></td>
                <td>(VNĐ)</td>
            </tr>
            <tr>
                <td>Số tiền thanh toán:</td>
                <td><input type="text" name="money" size="30" style="background-color: #FFDBDB;" readonly value="<?php echo ($money); ?>"></td>
                <td>(VNĐ)</td>
            </tr>
            <tr>
                <td colspan="3" align="center">
                    <input type="submit" value="Tính">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>