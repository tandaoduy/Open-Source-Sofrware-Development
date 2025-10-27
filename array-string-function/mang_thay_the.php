<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 5 - Mảng thay thế</title>
</head>
<body>
    <style>
        table, tr, td {
            padding: 10px;
            font-size: 18px;
        }
        input[type="text"] {
            width: 80%;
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

    // thay thế
    function thay_the($mang, $cu, $moi) {
        for ($i = 0; $i < count($mang); $i++) {
            if ($mang[$i] == $cu) {
                $mang[$i] = $moi;
            }
        }
        return $mang;
    }

 
    $mangStr = "";
    $cu = "";
    $moi = "";
    $mangCu = "";
    $mangMoi = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $mangStr = $_POST["mang"];
        $cu = $_POST["cu"];
        $moi = $_POST["moi"];

        list($mang, $err) = tachMang($mangStr);

        if ($err !== '') {
            $mangCu = $mangMoi = $err;
        } elseif (!is_numeric($cu) || !is_numeric($moi)) {
           $mangCu = $mangMoi = "Dữ liệu không hợp lệ!";
        } else {
            $mangCu = implode(", ", $mang);
            $mangMoiArr = thay_the($mang, $cu, $moi);
            $mangMoi = implode(", ", $mangMoiArr);
        }
    }
    ?>

    <form action="mang_thay_the.php" method="post">
        <table align="center" bgcolor="#FFF0F7" style="border: 2px solid white; border-collapse: separate" width="40%">
            <tr>
                <td colspan="3" align="center" bgcolor="#A70F74" style="color: white; font-weight: bold;">
                    THAY THẾ TRONG MẢNG
                </td>
            </tr>
            <tr style="background-color: #FFDBF5;">
                <td>Nhập các phần tử:</td>
                <td><input type="text" name="mang" value="<?php echo htmlspecialchars($mangStr); ?>"></td>
            </tr>
            <tr style="background-color: #FFDBF5;">
                <td>Giá trị cần thay:</td>
                <td><input type="text" name="cu" value="<?php echo htmlspecialchars($cu); ?>"></td>
            </tr>
            <tr style="background-color: #FFDBF5;">
                <td>Giá trị thay thế:</td>
                <td><input type="text" name="moi" value="<?php echo htmlspecialchars($moi); ?>"></td>
            </tr>
            <tr style="background-color: #FFDBF5;">
                <td></td>
                <td >
                    <input type="submit" value="Thay thế" style="background-color:#FCF991; width: 40%;">
                </td>
            </tr>
            <tr>
                <td>Mảng cũ:</td>
                <td><input type="text" readonly style="background-color:#FFA6A5;" 
                    value="<?php echo htmlspecialchars($mangCu); ?>"></td>
            </tr>
            <tr>
                <td>Mảng sau khi thay:</td>
                <td><input type="text" readonly style="background-color:#FFA6A5;"
                    value="<?php echo htmlspecialchars($mangMoi); ?>"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                   (<span style="color: red; font-weight: bold;">Ghi chú: </span> Các số trong mảng cách nhau bằng dấu phẩy (,))
                </td>
            </tr>
        </table>
    </form>
</body>
</html>