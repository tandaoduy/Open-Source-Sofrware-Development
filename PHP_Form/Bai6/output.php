<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả phép tính</title>
</head>

<?php
function validateNumber(...$numbers) {
    for ($i = 0; $i < count($numbers); $i++) {
        if (!is_numeric($numbers[$i])) {
            return false;
        }
    }
    return true;
}

if (isset($_POST["btnsubmit"])) {
    if (validateNumber($_POST["chon"], $_POST["One"], $_POST["Two"])) {
        $chon = $_POST["chon"];
        $One = $_POST["One"];
        $Two = $_POST["Two"];

        switch ($chon) {
            case 1:
                $phepTinh = "Cộng";
                $Three = $One + $Two;
                break;
            case 2:
                $phepTinh = "Trừ";
                $Three = $One - $Two;
                break;
            case 3:
                $phepTinh = "Nhân";
                $Three = $One * $Two;
                break;
            case 4:
                $phepTinh = "Chia";
                if ($Two == 0) {
                    $Three = "Không thể chia cho 0";
                } else {
                    $Three = $One / $Two;
                }
                break;
            default:
                $phepTinh = "Phép tính không hợp lệ";
                $Three = "Phép tính không hợp lệ";
                break;
        }
    }
} else {
    header("Location: input.php");
    exit();
}
?>

<body>
    <table width="40%" align="center"  style="border-collapse: collapse;">
        <tr>
            <td colspan="2" style="color: red;" >
                <h2>PHÉP TÍNH TRÊN HAI SỐ</h2>
            </td>
        </tr>
        <tr>
            <td>Chọn phép tính:</td>
            <td><?php echo($phepTinh) ?></td>
        </tr>
        <tr>
            <td>Số 1: </td>
            <td>
                <input type="text" name="number1" value="<?php echo($One); ?>">
            </td>
        </tr>
        <tr>
            <td>Số 2: </td>
            <td>
                <input type="text" name="number2" value="<?php echo($Two); ?>">
            </td>
        </tr>
        <tr>
            <td>Kết quả: </td>
            <td>
                <input type="text" name="number3" disabled value="<?php echo($Three); ?>">
            </td>
        </tr>
        <tr>
            <td>
            </td>
            <td>
                <a href="javascript:window.history.back(-1);">Trở về trang trước</a>
            </td>
        </tr>
    </table>
</body>

</html>