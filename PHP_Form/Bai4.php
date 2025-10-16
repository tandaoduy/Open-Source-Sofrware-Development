<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form - Bài 4</title>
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
        $toan = "";
        $ly = "";
        $hoa = "";
        $diemchuan = "";
        $tongdiem = "";
        $ketqua = "";

        if (isset($_POST['toan']) && isset($_POST['ly']) && isset($_POST['hoa']) && isset($_POST['diemchuan'])) {
            $toan = $_POST['toan'];
            $ly = $_POST['ly'];
            $hoa = $_POST['hoa'];
            $diemchuan = $_POST['diemchuan'];

            // Kiểm tra dữ liệu hợp lệ
            if (is_numeric($toan) && is_numeric($ly) && is_numeric($hoa) && is_numeric($diemchuan)) {
                if (($toan >= 0 && $toan <= 10) && ($ly >= 0 && $ly <= 10) && ($hoa >= 0 && $hoa <= 10)) {
                    $tongdiem = $toan + $ly + $hoa;

                    // Điều kiện đậu/rớt
                    if ($toan > 0 && $ly > 0 && $hoa > 0 && $tongdiem >= $diemchuan) {
                        $ketqua = "Đậu";
                    } else {
                        $ketqua = "Rớt";
                    }
                } else {
                    $tongdiem = "Dữ liệu không hợp lệ!";
                    $ketqua = "Dữ liệu không hợp lệ!";
                }
            } else {
                $tongdiem = "Dữ liệu không hợp lệ!";
                $ketqua = "Dữ liệu không hợp lệ!";
            }
        }
    ?>

    <form action="Bai4.php" method="post">
        <table width="40%" align="center"  bgcolor="#FFE8FA" style="border-collapse: collapse;">
            <tr>
                <td colspan="2" align="center" bgcolor="#F04981" style="color: white;"><b>KẾT QUẢ THI ĐẠI HỌC</b></td>
            </tr>
            <tr>
                <td>Toán: </td>
                <td>
                    <input type="text" name="toan" size="30" value="<?php echo ($toan); ?>">
                </td>
            </tr>
            <tr>
                <td>Lý:</td>
                <td>
                    <input type="text" name="ly" size="30" value="<?php echo ($ly); ?>">
                </td>
            </tr>
            <tr>
                <td>Hoá:</td>
                <td>
                    <input type="text" name="hoa" size="30" value="<?php echo($hoa); ?>">
                </td>
            </tr>
            <tr>
                <td>Điểm chuẩn:</td>
                <td>
                    <input type="text" name="diemchuan" size="30" value="<?php echo ($diemchuan); ?>">
                </td>
            </tr>
            <tr>
                <td>Tổng điểm:</td>
                <td>
                    <input type="text" name="tongdiem" size="30" style="background-color: #FFFEE8;" readonly value="<?php echo ($tongdiem); ?>"></td>
                </td>
            </tr>
            <tr>
                <td>Kết quả thi:</td>
                <td>
                    <input type="text" name="ketqua" size="30" style="background-color: #FFFEE8;" readonly value="<?php echo ($ketqua); ?>"></td>
                </td>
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