<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phần Mềm Tính Chỉ Số BMR Online</title>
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
    </style>
</head>
<body>
<?php
function tinhBMR($age, $gender, $height, $weight) {
    if ($age <= 0 || $height <= 0 || $weight <= 0) {
        return [null, "Độ tuổi, chiều cao và cân nặng phải lớn hơn 0!", []];
    }
    
    // Mifflin-St Jeor equation (metric version)
    // Male: BMR = (10 × weight in kg) + (6.25 × height in cm) - (5 × age) + 5
    // Female: BMR = (10 × weight in kg) + (6.25 × height in cm) - (5 × age) - 161
    if ($gender == "nam") {
        $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) + 5;
    } else {
        $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) - 161;
    }
    
    $bmr = round($bmr);
    
    // Calculate TDEE based on activity levels
    $activityLevels = [
        "Không có hoặc ít (Không hoặc ít vận động)" => round($bmr * 1.2),
        "Nhẹ (1-3 ngày/tuần)" => round($bmr * 1.345),
        "Vừa phải (4-5 ngày/tuần)" => round($bmr * 1.465),
        "Năng động (Vận động hằng ngày hoặc vận động cường độ cao 1-3 lần/tuần)" => round($bmr * 1.55),
        "Năng động (6-7 ngày/tuần)" => round($bmr * 1.725),
        "Cực kỳ năng động (Hoạt động nặng, thể dục 2 lần/ngày)" => round($bmr * 1.9)
    ];
    
    return [$bmr, $activityLevels];
}

$age = "";
$gender = "nam";
$height = "";
$weight = "";
$bmrResult = null;
$activityCalories = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['reset'])) {
        $age = $_POST["age"] ?? "";
        $gender = $_POST["gender"] ?? "nam";
        $height = $_POST["height"] ?? "";
        $weight = $_POST["weight"] ?? "";

        if (!is_numeric($age) || !is_numeric($height) || !is_numeric($weight)) {
            $bmrResult = null;
        } else {
            list($bmr, $activities) = tinhBMR($age, $gender, $height, $weight);
            if ($bmr !== null) {
                $bmrResult = $bmr;
                $activityCalories = $activities;
            }
        }
    } else {
        // Reset form
        $age = "";
        $gender = "nam";
        $height = "";
        $weight = "";
        $bmrResult = null;
        $activityCalories = [];
    }
}
?>

<div class="container" style="max-width: 750px;">
    <div>
        <h2 class="header-title">Phần Mềm Tính Chỉ Số BMR Online</h2>
    </div>
    
    <div class="row">
        <form style="width: 100%;" class="py-4" method="post">
            <div class="input-group mb-3">
                <div class="input-group mb-3">
                    <label for="age" class="pl-0 col-4 col-sm-2 col-lg-3 col-1-xl-2 col-form-label">Độ tuổi:</label>
                    <input type="number" class="form-control" id="age" name="age" min="1" value="<?php echo htmlspecialchars($age); ?>">
                </div>
            </div>
            
            <div class="input-group mb-3">
                <label for="gender" class="pl-0 col-4 col-sm-2 col-lg-3 col-1-xl-2 col-form-label">Giới tính:</label>
                <div class="form-check form-check-inline" style="margin-left: 15px;">
                    <input class="form-check-input" type="radio" name="gender" id="genderMale" value="nam" <?php echo ($gender == "nam") ? "checked" : ""; ?>>
                    <label class="form-check-label" for="genderMale">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="nu" <?php echo ($gender == "nu") ? "checked" : ""; ?>>
                    <label class="form-check-label" for="genderFemale">Nữ</label>
                </div>
            </div>
            
            <div class="input-group mb-3">
                <label for="bodyHeight" class="pl-0 col-4 col-sm-2 col-lg-3 col-1-xl-2 col-form-label">Chiều cao:</label>
                <input type="number" class="form-control" id="bodyHeight" name="height" min="0" max="3000" step="0.01" value="<?php echo htmlspecialchars($height); ?>">
                <div class="input-group-append">
                    <span class="input-group-text"><strong>cm</strong></span>
                </div>
            </div>
            
            <div class="input-group mb-3">
                <label for="bodyWeight" class="pl-0 col-4 col-sm-2 col-lg-3 col-1-xl-2 col-form-label">Cân nặng:</label>
                <input type="number" class="form-control" id="bodyWeight" name="weight" min="0" step="0.01" value="<?php echo htmlspecialchars($weight); ?>">
                <div class="input-group-append">
                    <span class="input-group-text"><strong>kg</strong></span>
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
    
    <?php if ($bmrResult !== null): ?>
    <div class="row mt-4">
        <div class="col-12 text-center">
            <h5>Lượng Calories cần thiết</h5>
            <div style="border: 2px solid #333; display: inline-block; padding: 15px 30px; margin: 20px 0;">
                <strong style="font-size: 20px;"><?php echo $bmrResult; ?> Calories/ngày</strong>
            </div>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col-12">
            <table class="table table-bordered">
                <thead style="background-color: #343a40; color: white;">
                    <tr>
                        <th colspan="2" style="text-align: left; padding: 15px;">Lượng Calories cần thiết dựa vào vận động thể chất</th>
                    </tr>
                    <tr style="background-color: #343a40; color: white;">
                        <th style="padding: 10px;">Hoạt Động</th>
                        <th style="padding: 10px;">Lượng Calories</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activityCalories as $activity => $calories): ?>
                    <tr>
                        <td style="padding: 10px;"><?php echo $activity; ?></td>
                        <td style="padding: 10px;"><?php echo $calories; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col-12">
            <div class="alert alert-primary" role="alert">
                <strong>BMR</strong> là lượng năng lượng tiêu hao khi cơ thể trong trạng thái nghỉ ngơi, không bị tác động bởi vận động cơ bắp, nhiệt độ môi trường, thức ăn, cũng như căng thẳng thần kinh.
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
