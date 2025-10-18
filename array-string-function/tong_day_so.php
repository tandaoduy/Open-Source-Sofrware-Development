<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 2 - Tổng dãy số</title>
</head>
<body>
    <style>
        table, tr, td {
            padding: 10px;
            font-size: 20px;
        }
    </style>

    <?php
    function tachDaySo($s) {
        $parts = explode(',', (string)$s);
        $arr = [];
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p === '') continue;
            // Nếu không phải số -> lỗi
            if (!is_numeric($p)) return [null, 'Dữ liệu không hợp lệ!'];
            $arr[] = $p + 0;
        }
        // Nếu không có số nào hợp lệ (ví dụ người nhập ",,,") -> lỗi
        if (count($arr) === 0) return [null, 'Dữ liệu không hợp lệ!'];
        return [$arr, ''];
    }

    function tongMang($arr) {
        $sum = 0;
        foreach ($arr as $v) $sum += $v;
        return $sum;
    }

    $dayso = '';
    $tong = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $dayso = isset($_POST['dayso']) ? $_POST['dayso'] : '';
        list($arr, $err) = tachDaySo($dayso);
        if ($err !== '') {
            $tong = $err;
        } else {
            $tong = tongMang($arr);
        }
    }
    ?>

    <form action="tong_day_so.php" method="post">
        <table width="40%" align="center" bgcolor="#D1DED4" style="border-collapse: collapse;">
            <tr>
                <td colspan="3" align="center" bgcolor="#008B8E" style="color: white; font-weight: bold;">
                    NHẬP VÀ TÍNH TRÊN DÃY SỐ
                </td>
            </tr>
            <tr>
                <td>Nhập dãy số:</td>
                <td><input type="text" name="dayso" value="<?php echo htmlspecialchars($dayso, ENT_QUOTES); ?>"></td>
                <td style="color: red;">(*)</td>
            </tr>
            <tr>
                <td colspan="3" align="center" >
                    <input type="submit" style="background-color: #FCF991;" value="Tổng dãy số">
                </td>
            </tr>
            <tr>
                <td>Tổng dãy số:</td>
                <td><input type="text" style="background-color: #C8FA90; color: red; font-weight: bold;" readonly value="<?php echo $tong; ?>"></td>
            </tr>
            
            <tr>
                <td colspan="3" align="center">
                    <span style="color: red;">(*)</span> Các số được nhập cách nhau bằng dấu ","
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
