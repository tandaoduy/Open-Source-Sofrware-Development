<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phần Mềm Tính Lượng Nước Cần Thiết Mỗi Ngày</title>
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
            color: #6f42c1;
            font-size: 36px;
            font-weight: bold;
            margin: 20px 0;
        }
        .result-description {
            text-align: justify;
            color: #666;
            line-height: 1.6;
            margin-top: 20px;
            background-color: #e8d9ff;
            padding: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<?php
function tinhLuongNuoc($weight, $exerciseTime) {
    if ($weight <= 0) {
        return null;
    }
    
    // Basic water intake: 30-35ml per kg of body weight
    // We'll use 33ml as average
    $baseWater = $weight * 0.033; // in liters
    
    // Additional water for exercise: approximately 12ml per minute of exercise
    $exerciseWater = ($exerciseTime * 0.012); // in liters
    
    $totalWater = $baseWater + $exerciseWater;
    
    return round($totalWater, 2);
}

$weight = "";
$exerciseTime = "";
$waterAmount = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['reset'])) {
        $weight = $_POST["weight"] ?? "";
        $exerciseTime = $_POST["exercise"] ?? "";

        if (is_numeric($weight) && $weight > 0 && is_numeric($exerciseTime) && $exerciseTime >= 0) {
            $waterAmount = tinhLuongNuoc($weight, $exerciseTime);
        }
    } else {
        // Reset form
        $weight = "";
        $exerciseTime = "";
        $waterAmount = null;
    }
}
?>

<div class="container" style="max-width: 750px;">
    <div>
        <h1 class="header-title">Phần Mềm Tính Lượng Nước Cần Thiết Mỗi Ngày</h1>
    </div>
    
    <div class="row">
        <form style="width: 100%;" class="py-4" method="post">
            <div class="input-group mb-3">
                <label for="cannang" class="px-0 col-5 col-sm-3 col-form-label">Cân nặng:</label>
                <input type="number" class="form-control" id="cannang" name="weight" min="0" step="1" value="<?php echo htmlspecialchars($weight); ?>">
                <div class="input-group-append">
                    <span class="input-group-text"><strong>Kg</strong></span>
                </div>
            </div>
            
            <div class="input-group mb-3">
                <label for="thoigian" class="px-0 col-5 col-sm-3 col-form-label">Thời gian vận động:</label>
                <input type="number" class="form-control" id="thoigian" name="exercise" min="0" step="1" value="<?php echo htmlspecialchars($exerciseTime); ?>">
                <div class="input-group-append">
                    <span class="input-group-text" style="height: 39px;">Phút/ngày</span>
                </div>
            </div>
            
            <div class="input-group">
                <label class="col-sm-3 col-form-label" for="btn"></label>
                <div style="text-align:center; width:100%; margin-bottom:20px">
                    <button type="submit" name="reset" class="btn btn-secondary ml-1">Nhập lại</button>
                    &nbsp;&nbsp;&nbsp;
                    <a class="btn btn-primary" onclick="TinhToan()" style="color: white">Tính toán</a>
                </div>
            </div>
        </form>
    </div>
    
    <?php if ($waterAmount !== null): ?>
    <div class="row">
        <div class="col-12">
            <div class="card-body px-2 py-4 px-md-4">
                <div class="show-result collapse" id="ketqua" style="display: block;">
                    <div id="title" class="components-title">
                        <div class="result-title">Lượng nước trong ngày</div>
                    </div>
                    <div class="components-box-value">
                        <span id="value" class="value text-purple result-value"><?php echo number_format($waterAmount, 2); ?> lít</span>
                    </div>
                    <div id="description" class="bg-purple result-description">
                        Nước trong cơ thể thường vận chuyển các thành phần dinh dưỡng, đào thải độc tố, cân bằng nhiệt độ và một số chức năng quan trọng khác. Tỷ lệ nước của Nam giới cao hơn Nữ. Túy vào độ tuổi sẽ giảm dần. Người có lượng mỡ cao sẽ có lượng nước ít. Do hoạt động/vận động trong ngày của cơ thể mà lượng nước sẽ biến động. Nên bổ sung đầy đủ hàm lượng nước sẽ giúp cơ thể tiêu hóa thức ăn và hấp thu tốt hơn.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function TinhToan() {
    // Submit the form
    document.querySelector('form').submit();
}
</script>
</body>
</html>
