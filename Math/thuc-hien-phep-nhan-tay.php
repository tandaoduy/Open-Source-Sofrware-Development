<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Công cụ hướng dẫn thực hiện phép nhân bằng tay</title>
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
            margin-bottom: 15px;
            text-align: center;
        }
        h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        .input-box {
            background-color: #ebf6ff;
            padding: 30px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #eeeeee;
            max-width: 280px;
            margin: 0 auto;
        }
        .input-group {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .input-group label {
            width: 50px;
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
            margin: 20px auto;
        }
        .btn-submit:hover {
            background-color: #018fff;
        }
        .section-2 {
            margin-top: 20px;
            text-align: center;
        }
        .ket-qua {
            display: inline-block;
            letter-spacing: 3px;
            font-size: 150%;
            text-align: right;
        }
        pad {
            visibility: hidden;
            display: inline-block;
        }
        gach {
            display: block;
            border-top: 1px solid #808080;
        }
    </style>
</head>
<body>
<?php
function tinhNhanTungBuoc(int $x, int $y): string
{
    $digits = str_split((string)$y);
    $len = count($digits);
    $html = '';
    for ($i = $len - 1; $i >= 0; $i--) {
        $digit = (int)$digits[$i];
        $partial = $x * $digit;
        $zeros = str_repeat('0', $len - $i - 1);
        $html .= '<div>' . $partial . '<pad>' . $zeros . ' </pad></div>' . "\n";
    }
    return $html;
}

$rawA = isset($_POST['soA']) ? trim($_POST['soA']) : '';
$rawB = isset($_POST['soB']) ? trim($_POST['soB']) : '';
$hasResult = $rawA !== '' && $rawB !== '' && is_numeric($rawA) && is_numeric($rawB);
$ketQuaHtml = '';

if ($hasResult) {
    $x = (int)$rawA;
    $y = (int)$rawB;
    $steps = tinhNhanTungBuoc($x, $y);
    $product = $x * $y;
    $ketQuaHtml = '<div class="section-2">
<div class="ket-qua">
<div>
<div>' . htmlspecialchars((string)$x, ENT_QUOTES, 'UTF-8') . '</div>
<div>' . htmlspecialchars((string)$y, ENT_QUOTES, 'UTF-8') . '</div>
</div>
<gach></gach>
<div>
' . $steps . '
</div>
<gach></gach>
<div>' . htmlspecialchars((string)$product, ENT_QUOTES, 'UTF-8') . '</div>
</div>
</div>';
}
?>

<div class="container">
    <h1>Công cụ hướng dẫn thực hiện phép nhân bằng tay</h1>
    <h2>Phép nhân</h2>
    
    <form method="post">
        <div class="input-box">
            <div class="input-group">
                <label>A:</label>
                <input type="text" name="soA" value="<?php echo htmlspecialchars($rawA, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            
            <div class="input-group">
                <label>B:</label>
                <input type="text" name="soB" value="<?php echo htmlspecialchars($rawB, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            
            <button type="submit" class="btn-submit">Xem kết quả</button>
            
            <?php if ($hasResult): ?>
                <?php echo $ketQuaHtml; ?>
            <?php endif; ?>
        </div>
    </form>
</div>
</body>
</html>
