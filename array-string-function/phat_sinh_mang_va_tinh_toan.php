<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 3 - Phát sinh mảng và tính toán</title>
</head>
<body>
    <style>
        table, tr, td {
            padding: 5px;
            font-size: 20px;
        }
    </style>

    <?php
    function taoMang($n) {
        $arr = [];
        for ($i = 0; $i < $n; $i++) {
            $arr[] = rand(0, 20);
        }
        return $arr;
    }

    function xuatMang($arr) {
        return implode(' ', $arr);
    }

    function timMaxTrongMang($arr) {
        $max = null;
        foreach ($arr as $v) {
            if ($max === null || $v > $max) $max = $v;
        }
        return $max;
    }

    function timMinTrongMang($arr) {
        $min = null;
        foreach ($arr as $v) {
            if ($min === null || $v < $min) $min = $v;
        }
        return $min;
    }

    function tongMang($arr) {
        $sum = 0;
        foreach ($arr as $v) $sum += $v;
        return $sum;
    }

    $n = '';
    $mang = '';
    $max_val = '';
    $min_val = '';
    $tong = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $n = isset($_POST['n']) ? $_POST['n'] : '';
        if (is_numeric($n) && intval($n) == $n && $n > 0 && $n <= 20) {
            $n = intval($n);
            $arr = taoMang($n);
            $mang = xuatMang($arr);
            $max_val = timMaxTrongMang($arr);
            $min_val = timMinTrongMang($arr);
            $tong = tongMang($arr);
        } else {
            $mang = $max_val = $min_val = $tong = 'Dữ liệu không hợp lệ!';
        }
    }
    ?>

    <form action="phat_sinh_mang_va_tinh_toan.php" method="post">
        <table align="center" bgcolor="#FFF0F7" style=" border: 2px solid white; border-collapse: separate ;">
            <tr>
                <td colspan="2" align="center" bgcolor="#A70F74" style="color: white; font-weight: bold;">
                    PHÁT SINH MẢNG VÀ TÍNH TOÁN
                </td>
            </tr>
            <tr style="background-color: #FFDBF5;">
                <td>Nhập số phần tử:</td>
                <td>
                    <input type="text" name="n" value="<?php echo htmlspecialchars($n, ENT_QUOTES); ?>">
                </td>
            </tr>
            <tr style="background-color: #FFDBF5;">
                <td></td>
                <td>
                    <input type="submit" style="background-color: #FCF991;" value="Phát sinh và tính toán">
                </td>
            </tr>
            <tr>
                <td>Mảng:</td>
                <td><input type="text" style="background-color: #FFA6A5;" readonly value="<?php echo $mang; ?>"></td>
            </tr>
            <tr>
                <td>GTLN (MAX) trong mảng:</td>
                <td><input type="text" style="background-color: #FFA6A5;" readonly value="<?php echo $max_val; ?>"></td>
            </tr>
            <tr>
                <td>GTTN (MIN) trong mảng:</td>
                <td><input type="text" style="background-color: #FFA6A5;" readonly value="<?php echo $min_val; ?>"></td>
            </tr>
            <tr>
                <td>Tổng mảng:</td>
                <td><input type="text" style="background-color: #FFA6A5;" readonly value="<?php echo $tong; ?>"></td>
            </tr>
            
            <tr>
                <td colspan="2" align="center" style=" font-size:14px;">
                   (<span style="color: red; font-weight: bold;">Ghi chú: </span> Các phần tử sẽ có giá trị từ 0 đến 20.)
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
