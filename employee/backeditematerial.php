<?php
include("conect.php");

$code = isset($_POST['code']) ? $_POST['code'] : '';
$name = isset($_POST['name']) ? $_POST['name'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';
$qty = isset($_POST['qty']) ? $_POST['qty'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : '';


// echo $lot;

$st = $conn->prepare("UPDATE material SET Mat_name = ?,Mat_type = ?, Mat_detail = ?, Mat_qty = ?, Mat_price = ? WHERE Mat_id = ?");
$st->bind_param("sssids", $name, $type, $detail,$qty,$price, $code);
$result = $st->execute();

if($result){
    echo "<script>
        alert('แก้ไขข้อมูลสำเร็จ');
        window.location.href = 'mmed.php';
      </script>";
} else {
    echo "<script>
        alert('แก้ไขข้อมูลล้มเหลว');
        window.location.href = 'mmed.php';
      </script>";
}

// Close the statement
$st->close();

// ปิดการเชื่อมต่อ
$conn->close();
?>