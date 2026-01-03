<?php
include("conect.php");



$id = isset($_POST['id']) ? $_POST['id'] : '';
$name = isset($_POST['name']) ? $_POST['name'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : '';
$round = isset($_POST['round']) ? $_POST['round'] : '';
$dates = isset($_POST['datestart']) ? $_POST['datestart'] : '';
$datee = isset($_POST['datefinish']) ? $_POST['datefinish'] : '';

// echo $id;
// echo $name;
// echo $detail;
// echo $price;
// echo $round;
// echo $dates;
// echo $datee;

$st = $conn->prepare("UPDATE program SET Pro_name = ?, Pro_detail = ?,Pro_price = ?, Pro_round = ? , Pro_datestart = ? , Pro_dateend = ? WHERE Pro_id = ?");
$st->bind_param("ssdsssi", $name, $detail, $price,$round,$dates,$datee,$id );


// Execute the statement
$result = $st->execute();

// Check the result
if ($result) {
    echo "<script>
        alert('แก้ไขข้อมูลสำเร็จ');
        window.location.href = 'package.php';
      </script>";
} else {
    echo "<script>
        alert('แก้ไขข้อมูลล้มเหลว');
        window.location.href = 'package.php';
      </script>";
}

// Close the statement
$st->close();

$conn->close();
?>