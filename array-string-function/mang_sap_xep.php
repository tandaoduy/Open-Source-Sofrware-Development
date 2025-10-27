<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 6 - Sắp xếp mảng</title>
</head>
<body>
    <style>
        table, tr, td { padding: 10px; font-size: 18px; }
        input[type="text"] { width: 90%; }
    </style>
    <?php
    function tachMang($chuoi) {
        $parts = explode(',', (string)$chuoi);
        $arr = [];
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p === '') continue;
            if (!is_numeric($p)) return [null, 'Dữ liệu không hợp lệ!'];
            $arr[] = $p + 0;
        }
        if (count($arr) === 0) return [null, 'Dữ liệu không hợp lệ!'];
        return [$arr, ''];
    }

    function hoan_vi(&$a, &$b) {
        $t = $a;
        $a = $b; 
        $b = $t;
    }

    function sap_tang($mang) {
        $n = count($mang);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                if ($mang[$i] > $mang[$j]) hoan_vi($mang[$i], $mang[$j]);
            }
        }
        return $mang;
    }

    function sap_giam($mang) {
        $n = count($mang);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                if ($mang[$i] < $mang[$j]) hoan_vi($mang[$i], $mang[$j]);
            }
        }
        return $mang;
    }

    $mangStr = '';
    $tang = '';
    $giam = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $mangStr = isset($_POST['mang']) ? $_POST['mang'] : '';
        list($mang, $err) = tachMang($mangStr);
        if ($err !== '') {
            $tang = $giam = $err;
        } else {
            $tang = implode(', ', sap_tang($mang));
            $giam = implode(', ', sap_giam($mang));
        }
    }
    ?>

    <form action="mang_sap_xep.php" method="post">
        <table align="center" bgcolor="#D1DED4" style="border-collapse: collapse;" width="40%">
            <tr>
                <td colspan="3" align="center" bgcolor="#008B8E" style="color: white; font-weight: bold;">SẮP XẾP MẢNG</td>
            </tr>
            <tr>
                <td>Nhập mảng:</td>
                <td><input type="text" name="mang" value="<?php echo htmlspecialchars($mangStr); ?>"></td>
                <td style="color: red;">(*)</td>
            </tr>
            <tr>
                <td></td>
                <td colspan="2"><input type="submit" value="Sắp xếp tăng/giảm" style="background-color: #FFFFFF;"></td>
            </tr>
            <tr style="background-color: #CCE6E7;">
                <td colspan="3" style="color: red; font-weight: bold;">Sau khi sắp xếp:</td>
            </tr>
            <tr style="background-color: #CCE6E7;">
                <td>Tăng dần:</td>
                <td colspan="2"><input type="text" readonly style="background-color:#CEFCFC;" value="<?php echo htmlspecialchars($tang); ?>"></td>
            </tr>
            <tr style="background-color: #CCE6E7;">
                <td>Giảm dần:</td>
                <td colspan="2"><input type="text" readonly style="background-color:#CEFCFC;" value="<?php echo htmlspecialchars($giam); ?>"></td>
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
