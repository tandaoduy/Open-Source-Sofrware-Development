<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phần Mềm Tính Chỉ Số BMI</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 20px;
        }
        /* Hide spinners by default, show on hover */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            opacity: 0;
        }
        input[type="number"]:hover::-webkit-inner-spin-button,
        input[type="number"]:hover::-webkit-outer-spin-button {
            opacity: 1;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }
        input[type="number"]:hover,
        input[type="number"]:focus {
            -moz-appearance: number-input;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: #333;
            font-size: 32px;
            margin-bottom: 30px;
        }
        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        label {
            width: 130px;
            font-size: 16px;
            color: #333;
        }
        input[type="number"] {
            padding: 8px 12px;
            font-size: 16px;
            border: 2px solid #333;
            border-radius: 4px;
            width: 200px;
        }
        .button-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        input[type="submit"] {
            padding: 10px 40px;
            background-color: #E53935;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            border-radius: 4px;
            margin-left: 130px;
        }
        input[type="submit"]:hover {
            background-color: #C62828;
        }
        .result {
            border: 2px solid #5cb85c;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            background-color: #f0fff0;
        }
        .result-bmi {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
        }
        .result-status {
            font-size: 18px;
            font-weight: bold;
        }
        .color-thin { color: #5C6BC0; }
        .color-normal { color: #66BB6A; }
        .color-over { color: #FFA726; }
        .color-obese { color: #EF5350; }
        .color-danger { color: #C62828; }
        .error {
            border: 2px solid #dc3545;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            background-color: #f8d7da;
            color: #721c24;
            font-weight: bold;
            font-size: 16px;
        }
        .legend {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
        }
        .item {
            text-align: center;
            padding: 15px 10px;
            flex: 1;
            font-size: 14px;
            color: white;
            font-weight: bold;
        }
        .thin { background-color: #5C6BC0; }
        .normal { background-color: #66BB6A; }
        .over { background-color: #FFA726; }
        .obese { background-color: #EF5350; }
        .danger { background-color: #C62828; }
        @media (max-width: 700px) {
            .container {
                padding: 10px;
            }
            .legend {
                flex-direction: column;
                gap: 5px;
            }
            .form-group, .button-group {
                flex-direction: column;
                align-items: flex-start;
            }
            label {
                margin-bottom: 5px;
            }
            input[type="submit"] {
                margin-left: 0;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
<?php
function tinhBMI($height, $weight) {
    if ($height <= 0 || $weight <= 0) {
        return [null, "Chiều cao và cân nặng phải lớn hơn 0!", "", ""];
    }
    $bmi = round($weight / pow($height/100, 2), 1);
    $class = "";
    $range = "";
    $colorClass = "";
    
    if ($bmi < 18.5) {
        $class = "thiếu cân";
        $range = "< 18.5";
        $colorClass = "color-thin";
    } elseif ($bmi < 25) {
        $class = "cân đối";
        $range = "18.5-24.9";
        $colorClass = "color-normal";
    } elseif ($bmi < 30) {
        $class = "thừa cân";
        $range = "25-29.9";
        $colorClass = "color-over";
    } elseif ($bmi < 35) {
        $class = "béo phì";
        $range = "30-34.9";
        $colorClass = "color-obese";
    } else {
        $class = "béo phì nguy hiểm";
        $range = "> 34.9";
        $colorClass = "color-danger";
    }
    return [$bmi, $class, $range, $colorClass];
}

$height = "";
$weight = "";
$bmiValue = null;
$bmiClass = "";
$bmiRange = "";
$colorClass = "";
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $height = $_POST["height"];
    $weight = $_POST["weight"];

    // Validate input
    if (!is_numeric($height) || !is_numeric($weight)) {
        $errorMsg = "❌ Vui lòng nhập số hợp lệ! Không được nhập chữ hoặc ký tự đặc biệt.";
    } elseif ((float)$height <= 0 || (float)$weight <= 0) {
        $errorMsg = "❌ Chiều cao và cân nặng phải lớn hơn 0!";
    } else {
        list($bmi, $class, $range, $color) = tinhBMI($height, $weight);
        if ($bmi !== null) {
            $bmiValue = $bmi;
            $bmiClass = $class;
            $bmiRange = $range;
            $colorClass = $color;
        } else {
            $errorMsg = $class; // Error message from tinhBMI
        }
    }
}
?>

<div class="container">
    <h1>Phần Mềm Tính Chỉ Số BMI</h1>
    
    <form method="post">
        <div class="form-group">
            <label>Chiều cao (cm):</label>
            <input type="number" step="0.1" min="0" name="height" value="<?php echo htmlspecialchars($height); ?>">
        </div>
        
        <div class="form-group">
            <label>Cân nặng (kg):</label>
            <input type="number" step="0.1" min="0" name="weight" value="<?php echo htmlspecialchars($weight); ?>">
        </div>
        
        <div class="button-group">
            <input type="submit" value="Tính">
        </div>
    </form>
    
    <?php if ($errorMsg): ?>
    <div class="error"><?php echo $errorMsg; ?></div>
    <?php endif; ?>
    
    <?php if ($bmiValue !== null): ?>
    <div class="result">
        <div class="result-bmi">Chỉ số BMI: <?php echo $bmiValue; ?></div>
        <div class="result-status <?php echo $colorClass; ?>">Bạn đang trong tình trạng <?php echo $bmiClass; ?>!</div>
    </div>
    <?php endif; ?>
    
    <div class="legend">
        <div class="item thin">Thiếu cân<br>< 18.5</div>
        <div class="item normal">Cân đối<br>18.5-24.9</div>
        <div class="item over">Thừa cân<br>25-29.9</div>
        <div class="item obese">Béo phì<br>30-34.9</div>
        <div class="item danger">Béo phì nguy hiểm<br>> 34.9</div>
    </div>
</div>
</body>
</html>