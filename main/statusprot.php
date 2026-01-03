<?php
include("conect.php");

// ตรวจสอบว่ามีการส่งค่า idpro มาหรือไม่
if (isset($_POST['idpro'])) {
    $idpro = $_POST['idpro'];
    $text = 'สำเร็จ';

    // เตรียมคำสั่ง SQL เพื่ออัปเดตสถานะ
    $st = $conn->prepare("UPDATE programtreat SET Prot_status = ? WHERE Prot_id = ?");
    $st->bind_param("si", $text, $idpro);
    $result = $st->execute();

    // ตรวจสอบผลลัพธ์
    if ($result) {
        echo 'success';
    } else {
        echo 'error';
    }

    // ปิดการเชื่อมต่อ
    $st->close();
    $conn->close();
} else {
    echo 'invalid';
}
?>
