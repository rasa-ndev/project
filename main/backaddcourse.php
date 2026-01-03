<?php
include("conect.php");


$name = isset($_POST['name']) ? $_POST['name'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : '';
$round = isset($_POST['round']) ? $_POST['round'] : '';
$dates = isset($_POST['datestart']) ? $_POST['datestart'] : '';
$datee = isset($_POST['datefinish']) ? $_POST['datefinish'] : '';
$medpro = isset($_POST['medpro']) ? $_POST['medpro'] : '';

// echo $name;
// echo $type;
// echo $detail;
// echo $price;
// echo $dis;
// echo $dates;
// echo $datee;
// echo $medpro;

$st = $conn->prepare("INSERT INTO program (Pro_name,Pro_type,Pro_detail,Pro_price,Pro_round,Pro_datestart,Pro_dateend,Pro_med) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$st->bind_param("sssdssss", $name, $type, $detail,$price,$round,$dates,$datee,$medpro );


// Execute the statement
$result = $st->execute();

// Check the result
if ($result) {
    echo "<script>
        alert('เพิ่มข้อมูลสำเร็จ');
        window.location.href = 'package.php';
      </script>";
} else {
    echo "<script>
        alert('การเพิ่มข้อมูลล้มเหลว');
        window.location.href = 'package.php';
      </script>";
}

// Close the statement
$st->close();

$conn->close();

?>