<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập 1 - Mảng, Chuỗi & Hàm</title>
</head>
<body>
    <style>
        table, tr, td {
            padding: 10px;
            font-size: 18px;
        }
        input[type="text"] {
            width: 250px;
            padding: 5px;
        }
    </style>

    <?php
    // tạo mảng ngẫu nhiên
    function taoMang($n) {
        $arr = [];
        for ($i = 0; $i < $n; $i++) {
            $arr[] = rand(-200, 200);
        }
        return $arr;
    }

    // đếm số chẵn
    function demSoChan($arr) {
        $count = 0;
        foreach ($arr as $val) {
            if ($val % 2 == 0) $count++;
        }
        return $count;
    }

    // đếm số nhỏ hơn 100
    function demSoNhoHon100($arr) {
        $count = 0;
        foreach ($arr as $val) {
            if ($val < 100) $count++;
        }
        return $count;
    }

    // tính tổng các phần tử âm
    function tongSoAm($arr) {
        $tong = 0;
        foreach ($arr as $val) {
            if ($val < 0) $tong += $val;
        }
        return $tong;
    }

    // vị trí phần tử bằng 0
    function viTriSo0($arr) {
        $pos = [];
        foreach ($arr as $i => $val) {
            if ($val == 0) $pos[] = $i;
        }
        return (count($pos) > 0) ? implode(", ", $pos) : "Không có phần tử nào bằng 0";
    }

    //sắp xếp tăng dần
    function sapXepTang($arr) {
        sort($arr);
        return $arr;
    }

    $n = "";
    $mang = "";
    $so_chan = "";
    $so_nhohon100 = "";
    $tong_am = "";
    $vi_tri_0 = "";
    $mang_tang = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $n = $_POST['n'];
        if (is_numeric($n) && $n > 0 && intval($n) == $n) {
            $n = intval($n);
            $arr = taoMang($n);

            $mang = implode(" ", $arr);
            $so_chan = demSoChan($arr);
            $so_nhohon100 = demSoNhoHon100($arr);
            $tong_am = tongSoAm($arr);
            $vi_tri_0 = viTriSo0($arr);
            $mang_tang = implode(" ", sapXepTang($arr));
        } else {
            $mang = $so_chan = $so_nhohon100 = $tong_am = $vi_tri_0 = $mang_tang = "Dữ liệu không hợp lệ!";
        }
    }
    ?>

    <form action="BT1.php" method="post">
        <table width = 40% align="center" bgcolor="#FFE8FA" style="border-collapse: collapse;">
            <tr>
                <td colspan="2" align="center" bgcolor="#F04981" style="color: white; font-weight: bold;">
                    BÀI TẬP 1 - MẢNG, CHUỖI & HÀM
                </td>
            </tr>
            <tr>
                <td>Nhập n:</td>
                <td><input type="text" name="n" value="<?php echo $n; ?>"></td>
            </tr>
            <tr>
                <td>Mảng phát sinh:</td>
                <td><input type="text" readonly value="<?php echo $mang; ?>"></td>
            </tr>
            <tr>
                <td>Số phần tử chẵn:</td>
                <td><input type="text" readonly value="<?php echo $so_chan; ?>"></td>
            </tr>
            <tr>
                <td>Số phần tử nhỏ hơn 100:</td>
                <td><input type="text" readonly value="<?php echo $so_nhohon100; ?>"></td>
            </tr>
            <tr>
                <td>Tổng các phần tử âm:</td>
                <td><input type="text" readonly value="<?php echo $tong_am; ?>"></td>
            </tr>
            <tr>
                <td>Vị trí phần tử bằng 0:</td>
                <td><input type="text" readonly value="<?php echo $vi_tri_0; ?>"></td>
            </tr>
            <tr>
                <td>Mảng tăng dần:</td>
                <td><input type="text" readonly value="<?php echo $mang_tang; ?>"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Xem kết quả">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
