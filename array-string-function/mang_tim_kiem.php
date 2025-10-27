<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 4 - Mảng tìm kiếm</title>
</head>
<body>
    <style>
        table, tr, td {
            padding: 10px;
            font-size: 18px;
        }
        input[type="text"] {
            width: 90%;
        }
    </style>
    <?php
    //tách mảng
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

    //tim kiếm
    function tim_kiem($mang, $gia_tri) {
        for ($i = 0; $i < count($mang); $i++) {
            if ($mang[$i] == $gia_tri) {
                return $i; // trả về vị trí tìm thấy (chỉ số)
            }
        }
        return -1; // không tìm thấy
    }


    $mangStr = "";
    $soCanTim = "";
    $ketQua = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $mangStr = $_POST["mang"];
        $soCanTim = $_POST["soCanTim"];

        // Tách mảng
        list($mang, $err) = tachMang($mangStr);
        if ($err !== '') {
            $ketQua = $err;
        } elseif (!is_numeric($soCanTim)) {
            $ketQua = "Số cần tìm phải là số!";
        } else {
            $kq = tim_kiem($mang, $soCanTim);
            if ($kq == -1)
                $ketQua = "Không tìm thấy $soCanTim trong mảng!";
            else
                $ketQua = "Đã tìm thấy $soCanTim tại vị trí thứ " . ($kq + 1) . " của mảng.";
        }
    }
    ?>

    <form  action="mang_tim_kiem.php" method="post">
        <table align="center" bgcolor="#D1DED4" style="border-collapse: collapse;" width="40%">
            <tr>
                <td colspan="2" align="center" bgcolor="#008B8E" style="color: white; font-weight: bold;">
                    TÌM KIẾM TRONG MẢNG
                </td>
            </tr>
            <tr>
                <td>Nhập mảng:</td>
                <td><input type="text" name="mang" value="<?php echo htmlspecialchars($mangStr); ?>"></td>
            </tr>
            <tr>
                <td>Nhập số cần tìm:</td>
                <td><input type="text" name="soCanTim" style="width: 30%;"value="<?php echo htmlspecialchars($soCanTim); ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="Tìm kiếm" style="width: 30%; background-color: #9DC9FC;">
                </td>
            </tr>
            <tr>
                <td>Kết quả tìm kiếm:</td>
                <td><input type="text" readonly style="background-color:#CEFCFC; color:red; font-weight:bold;"
                    value="<?php echo htmlspecialchars($ketQua); ?>"></td>
            </tr>
            <tr>
                <td colspan="2" align="center" style="background-color: #79D0D2;">
                    (Các số trong mảng cách nhau bằng dấu phẩy (,))
                </td>
            </tr>
        </table>
    </form>
</body>
</html>