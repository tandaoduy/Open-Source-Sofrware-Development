<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Công cụ hướng dẫn thực hiện phép chia bằng tay</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        /* Hide spinners completely */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            font-size: 24px;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .input-box {
            background-color: #ebf6ff;
            padding: 30px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #eeeeee;
        }
        .input-group {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .input-group label {
            width: 150px;
            font-size: 14px;
            color: #333;
        }
        .input-group input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 3px;
            font-size: 14px;
        }
        .btn-submit {
            background-color: #2196F3;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 3px;
            font-size: 14px;
            cursor: pointer;
            display: block;
            margin: 20px auto 0;
        }
        .btn-submit:hover {
            background-color: #018fff;
        }
        .section-2 {
            margin-top: 20px;
            text-align: center;
        }
        .ket-qua {
            display: inline-flex;
            letter-spacing: 3px;
            font-size: 150%;
            align-items: flex-start;
            flex-wrap: nowrap;
        }
        .left {
            text-align: right;
        }
        .right {
            text-align: left;
            border-left: 1px solid #808080;
            margin-left: 5px;
        }
        .right > div {
            padding-left: 5px;
        }
        pad {
            visibility: hidden;
            display: inline-block;
        }
        gach {
            display: block;
            border-top: 1px solid #808080;
        }
        .error {
            margin-top: 20px;
            font-weight: bold;
            color: #dc3545;
            font-size: 14px;
            background-color: #f8d7da;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #f5c6cb;
            text-align: center;
        }
    </style>
</head>
<body>
<?php
function tinhChiaTungBuoc(int $x, int $y): string
{
    if ($x < $y) {
        return "<div>0<pad></pad></div>\n<gach></gach>\n<div>{$x}</div>\n";
    }
    $xx = str_split((string)$x);
    $dodaix = strlen((string)$x);
    $dodaiy = strlen((string)$y);
    $giatripre = $x;
    $start = 0;
    $end = $dodaiy;
    $html = '';
    $solan = $dodaiy;
    $key = true;
    while ($key) {
        $tmpDigits = array_slice($xx, $start, $end - $start);
        $tmp = (int)implode('', $tmpDigits);
        if ($tmp < $y) {
            $end++;
            if ($end > $dodaix) {
                break;
            }
        } else {
            $nguyen = intdiv($tmp, $y);
            $du = $tmp % $y;
            $soluongso0 = str_repeat('0', max(0, $dodaix - $solan));
            $giatripre = $giatripre - ($nguyen * $y) * (int)("1" . $soluongso0);
            $html .= "<div>" . ($nguyen * $y) . "<pad>{$soluongso0} </pad></div>\n<gach></gach>\n<div>{$giatripre}</div>\n";
            if ($end > 1) {
                $end--;
            }
            if ($du !== 0) {
                $end++;
            }
            $xx = str_split((string)$giatripre);
            if ($giatripre < $y) {
                $key = false;
            }
        }
        $solan++;
    }
    return $html;
}

$rawA = isset($_POST['soA']) ? trim($_POST['soA']) : '';
$rawB = isset($_POST['soB']) ? trim($_POST['soB']) : '';
$ketQuaHtml = '';
$errorMsg = '';
$hasInput = $rawA !== '' && $rawB !== '';

if ($hasInput) {
    // Validate input format
    if (!is_numeric($rawA) || !is_numeric($rawB)) {
        $errorMsg = '❌ Vui lòng nhập số hợp lệ! Không được nhập chữ hoặc ký tự đặc biệt.';
    } elseif ((int)$rawB === 0) {
        $errorMsg = '❌ Không thể chia cho 0! Vui lòng nhập số chia khác 0.';
    } elseif ((int)$rawA < 0 || (int)$rawB < 0) {
        $errorMsg = '❌ Vui lòng nhập số nguyên dương!';
    } else {
        // Valid input, perform calculation
        $x = (int)$rawA;
        $y = (int)$rawB;
        $phepchia = intdiv($x, $y);
        $buoc = tinhChiaTungBuoc($x, $y);
        $ketQuaHtml = '<div class="section-2">
<div class="ket-qua">
<div class="left">
<div>' . htmlspecialchars((string)$x, ENT_QUOTES, 'UTF-8') . '</div>
' . $buoc . '
</div>
<div class="right">
<div>' . htmlspecialchars((string)$y, ENT_QUOTES, 'UTF-8') . '</div>
<gach></gach>
<div>' . htmlspecialchars((string)$phepchia, ENT_QUOTES, 'UTF-8') . '</div>
</div>
</div>
</div>';
    }
}
?>

<div class="container">
    <h1>Công cụ hướng dẫn thực hiện phép chia bằng tay</h1>
    
    <form method="post">
        <div class="input-box">
            <div class="input-group">
                <label>Nhập số bị chia:</label>
                <input type="text" name="soA" value="<?php echo htmlspecialchars($rawA, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            
            <div class="input-group">
                <label>Nhập số chia:</label>
                <input type="text" name="soB" value="<?php echo htmlspecialchars($rawB, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            
            <button type="submit" class="btn-submit">Xem kết quả</button>
            
            <?php if ($errorMsg): ?>
                <div class="error"><?php echo $errorMsg; ?></div>
            <?php endif; ?>
            
            <?php if ($ketQuaHtml): ?>
                <?php echo $ketQuaHtml; ?>
            <?php endif; ?>
        </div>
    </form>
</div>
</body>
</html>
