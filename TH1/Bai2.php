<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 2 - Bảng cửu chương</title>
</head>
<style>
    table, tr, td {
        border: 1px solid black;
        border-collapse: collapse;
        margin-left: 100px;
    }
    td {
        padding: 10px;
        text-align: center;
    }
</style>
<body>
    <?php
        echo"<h1> Xây dựng 1 trang web thỏa yêu cầu xuất ra bảng cửu chương từ 1 → 10.</h1>";
    ?>
    <h1>Bảng cửu chương</h1>
    <table>
        <?php
            echo "<tr>";
            for($i=1; $i <= 10; $i++){
                echo "<td>";
                echo " <b>Bảng cửu chương</b> ". $i . "<br>";
                echo "</td>";
            }
            echo "</tr>";   
            for($i = 1; $i <= 10; $i++){
                echo "<tr>";
            for($j = 1; $j <= 10; $j++){
                if($i * $j % 2 == 0 ){
                  echo "<td style = 'background-color: lightblue'>";
                  echo "$i * $j = ". ($i * $j) ."<br>";
                  echo "</td>";
                }
                else{
                  echo "<td style = 'background-color: red'>";
                  echo "$i * $j = ". ($i * $j) ."<br>";
                  echo "</td>";
                }
            }
                echo "</tr>";
        }
        ?>
    </table>
</body>
</html>