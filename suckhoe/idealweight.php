<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phần Mềm Tính Chỉ Số Cân Nặng Lý Tưởng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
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
        .header-title {
            text-align: center;
            margin-bottom: 30px;
        }
        .result-box {
            background-color: #f5f5f5;
            padding: 30px;
            margin-top: 20px;
            text-align: center;
        }
        .result-title {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        .result-value {
            border: 2px solid #333;
            display: inline-block;
            padding: 15px 30px;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php
function tinhCanNangLyTuong($height, $gender) {
    if ($height <= 0) {
        return null;
    }
    
    // Devine formula (metric version)
    // Male: 50 kg + 0.91 kg × (height in cm - 152.4)
    // Female: 45.5 kg + 0.91 kg × (height in cm - 152.4)
    
    if ($gender == "nam") {
        $idealWeight = 50 + 0.91 * ($height - 152.4);
    } else {
        $idealWeight = 45.5 + 0.91 * ($height - 152.4);
    }
    
    // Ensure positive result
    if ($idealWeight < 0) {
        $idealWeight = 0;
    }
    
    return round($idealWeight, 2);
}

$height = "";
$gender = "nam";
$idealWeight = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['reset'])) {
        $gender = $_POST["gender"] ?? "nam";
        $height = $_POST["height"] ?? "";

        if (is_numeric($height) && $height > 0) {
            $idealWeight = tinhCanNangLyTuong($height, $gender);
        }
    } else {
        // Reset form
        $height = "";
        $gender = "nam";
        $idealWeight = null;
    }
}
?>

<div class="container" style="max-width: 750px;">
    <div>
        <h1 class="header-title">Phần Mềm Tính Chỉ Số Cân Nặng Lý Tưởng</h2>
    </div>
    
    <div class="row">
        <form style="width: 100%;" class="py-4" method="post">
            <div class="input-group mb-3">
                <label for="gender" class="pl-0 col-4 col-sm-2 col-lg-3 col-1-xl-2 col-form-label">Giới tính:</label>
                <div class="form-check form-check-inline" style="margin-left: 15px;">
                    <input class="form-check-input" type="radio" name="gender" id="men" value="nam" <?php echo ($gender == "nam") ? "checked" : ""; ?>>
                    <label class="form-check-label" for="men">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="woman" value="nu" <?php echo ($gender == "nu") ? "checked" : ""; ?>>
                    <label class="form-check-label" for="woman">Nữ</label>
                </div>
            </div>
            
            <div class="input-group mb-3">
                <label for="bodyHeight" class="pl-0 col-4 col-sm-2 col-lg-3 col-1-xl-2 col-form-label">Chiều cao:</label>
                <input type="number" class="form-control" id="bodyHeight" name="height" min="0" max="3000" step="0.01" value="<?php echo htmlspecialchars($height); ?>">
                <div class="input-group-append">
                    <span class="input-group-text"><strong>cm</strong></span>
                </div>
            </div>
            
            <div class="input-group">
                <label class="col-4 col-sm-2 col-lg-3 col-2 col-xl-2 col-form-label" for="btn"></label>
                <div style="text-align:center; width:100%; margin-bottom:20px">
                    <button type="submit" name="reset" class="btn btn-secondary ml-1">Nhập lại</button>
                    &nbsp;&nbsp;&nbsp;
                    <button type="submit" name="calculate" class="btn btn-primary" style="color: white">Tính</button>
                </div>
            </div>
        </form>
    </div>
    
    <?php if ($idealWeight !== null): ?>
    <div class="row">
        <div class="col-12">
            <div class="result-box">
                <div class="result-title">Chỉ số cân nặng lý tưởng của cơ thể</div>
                <div class="result-value">
                    <span><?php echo number_format($idealWeight, 2); ?> Kg</span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
