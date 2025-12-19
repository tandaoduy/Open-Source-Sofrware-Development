<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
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
</body>
</html>