<?php

include("conect.php");

// รับค่า id จาก GET request
$id = isset($_GET['id']) ? $_GET['id'] : '';

if(empty($id)) {
    echo "<script>
        alert('ไม่พบรหัสผู้ใช้');
        window.location.href = 'customer.php';
      </script>";
    exit();
}

try {
    $st = $conn->prepare("DELETE FROM customer WHERE Cus_id = ?");
    if(!$st) {
        throw new Exception("ไม่สามารถเตรียมคำสั่ง SQL ได้");
    }
    $st->bind_param("i", $id);

    // ทำการลบข้อมูล
    $result = $st->execute();

    if($result) {
        echo "<script>
            window.location.href = 'customer.php';
          </script>";
    } else {
        throw new Exception("การลบข้อมูลล้มเหลว");
    }

} catch (Exception $e) {
    // แสดง dialog ข้อผิดพลาด
    echo "<script>
        alert('ไม่สามารถลบข้อมูลได้');
        window.location.href = 'customer.php';
      </script>";
}

// ปิดการเชื่อมต่อ
if (isset($st)) {
    $st->close();
}
$conn->close();
?>
