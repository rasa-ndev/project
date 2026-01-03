<?php
include("conect.php");

$id = isset($_POST['id']) ? $_POST['id'] : '';
$name = isset($_POST['name']) ? $_POST['name'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : '';
$round = isset($_POST['round']) ? $_POST['round'] : '';

// echo $id;
// echo $name;
// echo $detail;
// echo $price;

$st = $conn->prepare("UPDATE program SET Pro_name = ?, Pro_detail = ?,Pro_price = ?,Pro_round = ? WHERE Pro_id = ?");
$st->bind_param("ssdsi", $name, $detail, $price,$round,$id );
$result = $st->execute();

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

// // ปิดการเชื่อมต่อ
$conn->close();
?>
