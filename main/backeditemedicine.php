<?php
include("conect.php");

$code = isset($_POST['code']) ? $_POST['code'] : '';
$Tmedid = isset($_POST['type']) ? $_POST['type'] : '';
$name = isset($_POST['name']) ? $_POST['name'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';
$qty = isset($_POST['qty']) ? $_POST['qty'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : '';
$lot = isset($_POST['lot']) ? $_POST['lot'] : '';

$conn->begin_transaction();

// ตรวจสอบว่า Tmedid มีอยู่ใน typemed หรือไม่
$checkSql = "SELECT * FROM typemed WHERE Tmed_id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param("i", $Tmedid);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows == 0) {
    echo "<script>
        alert('ประเภทยานี้ไม่มีในระบบ: $Tmedid');
        window.location.href = 'mmed.php';
    </script>";
    exit;
}

$st1 = $conn->prepare("UPDATE medicine SET Med_name = ?, Med_detail = ?, Med_qty = ?, Med_price = ?, Med_lot = ?, Tmed_id = ? WHERE Med_id = ?");
$st1->bind_param("ssidsis", $name, $detail, $qty, $price, $lot, $Tmedid, $code);
$result1 = $st1->execute();

if ($result1) {
    $conn->commit();
    echo "<script>
        alert('แก้ไขข้อมูลสำเร็จ');
        window.location.href = 'mmed.php';
    </script>";
} else {
    $conn->rollback();
    echo "<script>
        alert('แก้ไขข้อมูลล้มเหลว');
        window.location.href = 'mmed.php';
    </script>";
}

$st1->close();
$checkStmt->close();
$conn->close();
?>
