<?php

include("conect.php");

// รับค่า id จาก GET request
$code = isset($_GET['id']) ? $_GET['id'] : '';


if(empty($code)) {
    echo "<script>
        alert('ไม่พบรหัสผู้ใช้');
        window.location.href = 'mmed.php';
      </script>";
    exit();
}

// เตรียมคำสั่ง SQL สำหรับลบข้อมูลผู้ใช้
$st = $conn->prepare("DELETE FROM material WHERE Mat_id = ?");
$st->bind_param("s", $code);

// ทำการลบข้อมูล
$result = $st->execute();

if($result){
    echo "<script>
        window.location.href = 'mmed.php';
      </script>";
} else {
    echo "<script>
        alert('การลบข้อมูลล้มเหลว');
        window.location.href = 'mmed.php';
      </script>";
}

// ปิดการเชื่อมต่อ
$st->close();
$conn->close();
?>