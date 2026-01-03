<?php

include("conect.php");

// รับค่า id จาก GET request
$id = isset($_GET['id']) ? $_GET['id'] : '';

if(empty($id)) {
    echo "<script>
        alert('ไม่พบรหัสผู้ใช้');
        window.location.href = 'appoint.php';
      </script>";
    exit();
}

// เตรียมคำสั่ง SQL สำหรับลบข้อมูลผู้ใช้
$st = $conn->prepare("DELETE FROM appointment WHERE App_id = ?");
$st->bind_param("i", $id);

// ทำการลบข้อมูล
$result = $st->execute();

if($result){
    echo "<script>
        window.location.href = 'appoint.php';
      </script>";
} else {
    echo "<script>
        alert('การลบข้อมูลล้มเหลว');
        window.location.href = 'appoint.php';
      </script>";
}

// ปิดการเชื่อมต่อ
$st->close();
$conn->close();
?>