<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 4 - Tổ hợp, Chỉnh hợp</title>
</head>
<body>
    <?php
        echo"<h3>4 Viết 1 trang web thực hiện các yêu cầu sau: <br>
        1. Nhập vào 2 số nguyên dương n, k ngẫu nhiên. Điều kiện (k < n). <br>
        2. Tính tổ hợp C(n, k) và chỉnh hợp A(n, k). <br>
        </h3>";
    ?>
    <?php
        //tao so ngau nhien
        $n = rand(1, 100);
        $k = rand(1, $n - 1);
        echo "So ngau nhien n la: " . $n . "<br>";
        echo "So ngau nhien k la: " . $k . "<br>";

        //giai thua
        function giaiThua($num) {
            if ($num == 0 || $num == 1) {
                return 1;
            } else {
                return $num * giaiThua($num - 1);
            }
        }

        //to hop
        function toHop($n, $k) {
            return giaiThua($n) / (giaiThua($k) * giaiThua($n - $k));
        }

        //chinh hop
        function chinhHop($n, $k) {
            return giaiThua($n) / giaiThua($n - $k);
        }

        echo $n . "C". $k . " = " . toHop($n, $k) . "<br>";
        echo $n . "A". $k . " = " . chinhHop($n, $k) . "<br>";
    ?>
</body>
</html>