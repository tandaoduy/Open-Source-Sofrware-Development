<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 7 - Tính năm âm lịch</title>
</head>
<body>
    <style>
        table, tr, td { padding: 10px; font-size: 18px; }
        input[type="text"] { width: 90%; }
        .note { text-align:center; }
    </style>
    <?php
    // Danh sách Can, Chi
    $CAN = ["Giáp","Ất","Bính","Đinh","Mậu","Kỷ","Canh","Tân","Nhâm","Quý"];
    $CHI = ["Tý","Sửu","Dần","Mão","Thìn","Tỵ","Ngọ","Mùi","Thân","Dậu","Tuất","Hợi"];

    // ảnh
    $CHI_IMG = [
        "Tý"=>"ty.jpg",
        "Sửu"=>"suu.jpg",
        "Dần"=>"dan.jpg",
        "Mão"=>"mao.jpg",
        "Thìn"=>"thin.jpg",
        "Tỵ"=>"ran.jpg",
        "Ngọ"=>"ngo.jpg",
        "Mùi"=>"mui.jpg",
        "Thân"=>"than.jpg",
        "Dậu"=>"dau.jpg",
        "Tuất"=>"tuat.jpg",
        "Hợi"=>"hoi.jpg"
    ];

    $namDuong = '';
    $namAm = '';
    $imgTag = '';

    function tinh_nam_am_lich($year, $CAN, $CHI) {
        $can = ($year - 4) % 10; if ($can < 0) $can += 10;
        $chi = ($year - 4) % 12; if ($chi < 0) $chi += 12;
        return $CAN[$can] . ' ' . $CHI[$chi];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $namDuong = isset($_POST['nam']) ? trim($_POST['nam']) : '';
        if ($namDuong === '' || !ctype_digit($namDuong)) {
            $namAm = 'Năm dương lịch không hợp lệ!';
        } else {
            $y = (int)$namDuong;
            $namAm = tinh_nam_am_lich($y, $CAN, $CHI);
            // Ảnh con giáp theo phần Chi
            $parts = explode(' ', $namAm);
            $chi = end($parts);
            $imgFile = isset($CHI_IMG[$chi]) ? $CHI_IMG[$chi] : '';
            $imgPath = __DIR__ . '/images/' . $imgFile;
            $imgUrl  = 'images/' . $imgFile;
            if ($imgFile && file_exists($imgPath)) {
                $imgTag = '<img src="' . htmlspecialchars($imgUrl) . '" alt="' . htmlspecialchars($chi) . '" style="max-width:220px;">';
            } else {
                $imgTag = '<span style="color:#6b7280;">(Chưa có ảnh ' . htmlspecialchars($chi) . ')</span>';
            }
        }
    }
    ?>

    <form action="nam_am_lich.php" method="post">
        <table align="center" bgcolor="#B9EEFF" style="border-collapse: collapse;" width="45%">
            <tr>
                <td colspan="3" align="center" bgcolor="#1063BD" style="color: white; font-weight: bold;">TÍNH NĂM ÂM LỊCH</td>
            </tr>
            <tr>
                <td>Năm dương lịch</td>
                <td></td>
                <td>Năm âm lịch</td>
            </tr>
            <tr>
                <td><input type="text" name="nam" value="<?php echo htmlspecialchars($namDuong); ?>"></td>
                <td><input type="submit" value="=>" style="background-color:#FFEEB9; padding: 4px 16px;"></td>
                <td><input type="text" readonly style="background-color:#FFEEB9; color:red; font-weight:bold;" value="<?php echo htmlspecialchars($namAm); ?>"></td>
            </tr>
            <tr >
                <td colspan="3" align="center"><?php echo $imgTag; ?></td>
            </tr>
        </table>
    </form>
</body>
</html>
