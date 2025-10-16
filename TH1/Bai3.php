<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 3</title>
</head>
<body>
    <?php
        echo"<h3>3 Viết 1 trang web nhận một giá trị ngẫu nhiên là số tự nhiên N
có giá trị trong [−100; 100]. Sau đó kiểm tra N có là số dương
không? Nếu thỏa thì:<br>
1. In ra các ước số của N. <br>
2. Viết hàm kiểm tra xem N có phải là số nguyên tố không? <br>
3. Tính tổng các số nguyên tố nhỏ hơn N. <br>
4. Kiểm tra N có là số chính phương?</h3>";
    ?>
    <?php
        //tao so ngau nhien
        $n = rand(-100, 100);
        echo "So ngau nhien la: " . $n . "<br>";

        //tim uoc so
        function uoc( $n ) {
            $uoc = [];
            for( $i = 1; $i <= $n; $i++ ) {
                if( $n % $i == 0 ) {
                    $uoc[] = $i;
                }
            }
            return $uoc;
        }

        //so nguyen to
        function nguyento($n){
            if($n <2) return false;
            for($i = 2; $i <= sqrt($n); $i++){
                if($n % $i == 0) return false;
            }
            return true;
        }

        //tong nguyen to
        function tongnt($n){
            $sum = 0;
            for($i = 2; $i < $n; $i++){
                if(nguyento($i)){
                    $sum += $i;
                }
            }
            return $sum;
        }

        //in so chinh phuong
        function cp($n){
            $cp = [];
            for($i = 1; $i <= sqrt($n); $i++){
                $cp[] = $i * $i;
            }
            return $cp;
        }

        if($n > 0){
            $uoc = uoc( $n );
            echo "Uoc so cua n là:";
            for( $i = 0; $i < count($uoc); $i++){
                echo $uoc[$i] ." ";
            }
            echo"<br>  $n " . (nguyento($n) ? "là số nguyên tố." : "không phải số nguyên tố.");

            //liệt kê các số nguyên tố nhỏ hơn n
            echo "<br>Các số nguyên tố nhỏ hơn $n là: ";
            for($i = 2; $i < $n; $i++){
                if(nguyento($i)){
                    echo $i . " ";
                }
            }
            //tông các số nguyên tố nhỏ hơn n
            echo "<br>Tổng các số nguyên tố nhỏ hơn $n là: " . tongnt($n);

            //in so chinh phuong
            echo "<br>Các số chính phương nhỏ hơn $n là: ";
            $chinhphuong = cp($n);
            for($i = 0; $i < count($chinhphuong); $i++){
                echo $chinhphuong[$i] ." ";
            }
        }
        else {
            echo "<br>Số không phải là số dương.";
        }
    ?>
</body>
</html>