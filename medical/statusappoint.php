<?php

include("navbar.php");
include("conect.php");

$ida = $_GET['ida'];  
$idc = $_GET['idc'];

// echo $ida . $idc;

$text = 'สำเร็จ';

$st = $conn->prepare("UPDATE appointment SET App_status = ? WHERE App_id = ?");
$st->bind_param("si", $text, $ida);
$result = $st->execute();

if($result){
    echo "<script>
        alert('แก้ไขสถานะสำเร็จ');
        window.location.href = 'historyappoint.php?id=' + encodeURIComponent('$idc');
      </script>";
} else {
    echo "<script>
        alert('แก้ไขสถานะล้มเหลว');
        window.location.href = 'historyappoint.php?id=' + encodeURIComponent('$idc');
      </script>";
}

// Close the statement
$st->close();

// ปิดการเชื่อมต่อ
$conn->close();
?>
