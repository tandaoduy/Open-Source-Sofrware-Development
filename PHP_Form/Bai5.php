<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form - Bài 5</title>
</head>
<body>
    <style>
        table, tr, td {
            padding: 10px;
            font-size: 20px;
        }
    </style>
    <?php
        $start = "";
         $end = "";
        $money = "";
        if(isset($_POST['start']) && isset($_POST['end'])) {
            $start = $_POST['start'];
            $end   = $_POST['end'];

            //xử lý chuỗi giờ thành số thực
            $parse_time = function($str) {
                $s = trim($str);//xóa khoảng trắng
                $s = str_replace(',', '.', $s);//thay thế dấu phẩy bằng dấu chấm
                if (preg_match('/^\s*(\d{1,2})\s*(?:[hH:])\s*(\d{1,2})\s*$/', $s, $m))//định dạng giờ - phút 
                 {
                    $h = (int)$m[1];//giờ
                    $mi = (int)$m[2];//phút
                    if ($mi >= 60) { return null; }
                    return $h + ($mi / 60);
                }
                if (is_numeric($s)) {
                    return floatval($s);
                }
                return null;
            };

            $sVal = $parse_time($start);
            $eVal = $parse_time($end);

            if($sVal !== null && $eVal !== null && $eVal > $sVal && $sVal >= 10 && $eVal <= 24) {
                $money = 0;
                // duyệt từng giờ để cộng tiền theo khung giờ
                $dayStart = 10.0; $dayEnd = 17.0; $nightStart = 17.0; $nightEnd = 24.0;
                $dayHours = max(0, min($eVal, $dayEnd) - max($sVal, $dayStart));
                $nightHours = max(0, min($eVal, $nightEnd) - max($sVal, $nightStart));
                if ($dayHours > 0) { $money += $dayHours * 20000; } // ban ngày
                if ($nightHours > 0) { $money += $nightHours * 45000; } // buổi tối
            } else {
                $money = "Dữ liệu không hợp lệ!";
            }
    }
    ?>
    <form action="Bai5.php" method="post" >
        <table width="40%" align="center"  bgcolor="#03B0B6" style="border-collapse: collapse;  color: white;">
            <tr>
                <td colspan="3" align="center" bgcolor="#008B8E" style="color: white;"><b>TÍNH TIỀN KARAROKE</b></td>
            </tr>
            <tr>
                <td>Giờ bắt đầu:</td>
                <td><input type="text" name="start" size="30" value="<?php echo ($start); ?>"></td>
                <td>(h)</td>
            </tr>
            <tr>
                <td>Giờ kết thúc:</td>
                <td><input type="text" name="end" size="30" value="<?php echo ($end); ?>"></td>
                <td>(h)</td>
            </tr>
            <tr>
                <td>Tiền thanh toán:</td>
                <td><input type="text" name="money" size="30" style="background-color: #FFFDA2;" readonly value="<?php echo ($money); ?>"></td>
                <td>(VNĐ)</td>
            </tr>
            <tr>
                <td colspan="3" align="center">
                    <input type="submit" value="Tính tiền">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
