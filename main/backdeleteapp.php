<?php

include("conect.php");

// รับค่า id จาก GET request
$idc = isset($_GET['idc']) ? $_GET['idc'] : '';
$ida = isset($_GET['ida']) ? $_GET['ida'] : '';

// เตรียมคำสั่ง SQL สำหรับลบข้อมูลผู้ใช้
$st = $conn->prepare("DELETE FROM appointment WHERE App_id = ?");
$st->bind_param("i", $ida);

// ทำการลบข้อมูล
$result = $st->execute();

if($result){
    echo "<script>
        window.location.href = 'historyappoint.php?id=' + encodeURIComponent('$idc');
      </script>";
} else {
    echo "<script>
        alert('การลบข้อมูลล้มเหลว');
        window.location.href = 'historyappoint.php?id=' + encodeURIComponent('$idc')    ;
      </script>";
}

// ปิดการเชื่อมต่อ
$st->close();
$conn->close();
?>
