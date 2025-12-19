<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Công cụ tính chỉnh hợp chập K của N phần tử online</title>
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
        input[type="number"], input[type="text"] {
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
            max-width: 300px;
            margin: 0 auto;
        }
        .input-box p {
            font-weight: bold;
            margin-bottom: 15px;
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
        .result {
            margin-top: 20px;
            font-weight: bold;
            color: #28a745;
            font-size: 14px;
            line-height: 1.6;
        }
        .error {
            margin-top: 20px;
            font-weight: bold;
            color: #dc3545;
            font-size: 14px;
            background-color: #f8d7da;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
<?php
function chinhHopChap(int $n, int $k): int
{
    if ($k < 0 || $k > $n) {
        return 0;
    }
    $res = 1;
    for ($i = $n; $i > $n - $k; $i--) {
        // Check for overflow before multiplication
        if ($res > PHP_INT_MAX / $i) {
            return -1; // Signal overflow
        }
        $res *= $i;
    }
    return $res;
}

$rawK = isset($_POST['soA']) ? trim($_POST['soA']) : '';
$rawN = isset($_POST['soB']) ? trim($_POST['soB']) : '';
$hasResult = $rawK !== '' && $rawN !== '' && is_numeric($rawK) && is_numeric($rawN);
$resultHtml = '';
$errorMsg = '';

if ($hasResult) {
    $k = (int)$rawK;
    $n = (int)$rawN;
    
    // Validate input
    if ($n < 0 || $k < 0) {
        $errorMsg = '❌ N và K phải là số không âm!';
    } elseif ($n > 170) {
        $errorMsg = '❌ N quá lớn! Giá trị N tối đa là 170 để tránh tràn số.';
    } elseif ($k > $n) {
        $errorMsg = '❌ K không thể lớn hơn N!';
    } else {
        $chinhhop = chinhHopChap($n, $k);
        
        if ($chinhhop === -1) {
            $errorMsg = '❌ Kết quả quá lớn! Vui lòng nhập số nhỏ hơn.';
        } elseif ($chinhhop === 0) {
            $resultHtml = '<div class="result">'
                . 'Chỉnh hợp chập ' . htmlspecialchars((string)$k, ENT_QUOTES, 'UTF-8')
                . ' của ' . htmlspecialchars((string)$n, ENT_QUOTES, 'UTF-8')
                . ' phần tử là 0.<br>'
                . 'Không có cách chọn nào.'
                . '</div>';
        } else {
            $resultHtml = '<div class="result">'
                . 'Chỉnh hợp chập ' . htmlspecialchars((string)$k, ENT_QUOTES, 'UTF-8')
                . ' của ' . htmlspecialchars((string)$n, ENT_QUOTES, 'UTF-8')
                . ' phần tử là ' . htmlspecialchars((string)$chinhhop, ENT_QUOTES, 'UTF-8') . '<br>'
                . 'Có ' . htmlspecialchars((string)$chinhhop, ENT_QUOTES, 'UTF-8')
                . ' cách chọn ra ' . htmlspecialchars((string)$k, ENT_QUOTES, 'UTF-8')
                . ' phần tử (có phân biệt thứ tự) từ một tập hợp có '
                . htmlspecialchars((string)$n, ENT_QUOTES, 'UTF-8') . ' phần tử.'
                . '</div>';
        }
    }
}
?>

<div class="container">
    <h1>Công cụ tính chỉnh hợp chập K của N phần tử online</h1>
    
    <form method="post">
        <div class="input-box">
            <p>Tính chỉnh hợp chập K của N phần tử:</p>
            
            <div class="input-group">
                <label>K:</label>
                <input type="text" name="soA" value="<?php echo htmlspecialchars($rawK, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            
            <div class="input-group">
                <label>N:</label>
                <input type="text" name="soB" value="<?php echo htmlspecialchars($rawN, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            
            <button type="submit" class="btn-submit">Kết quả</button>
            
            <?php if ($errorMsg): ?>
                <div class="error"><?php echo $errorMsg; ?></div>
            <?php endif; ?>
            
            <?php if ($hasResult && $resultHtml): ?>
                <?php echo $resultHtml; ?>
            <?php endif; ?>
        </div>
    </form>
</div>
</body>
</html>
