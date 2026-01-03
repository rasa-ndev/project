<?php

include("navbar.php");
include("conect.php");

$id = $_GET['id'];  


$text = 'สำเร็จ';

$st = $conn->prepare("UPDATE payitem SET Payi_status = ? WHERE Payi_id = ?");
$st->bind_param("si", $text, $id);
$result = $st->execute();

if($result){
    echo "<script>
        alert('แก้ไขข้อมูลสำเร็จ');
        window.location.href = 'payment.php?id=' + encodeURIComponent('$id');
      </script>";
} else {
    echo "<script>
        alert('แก้ไขข้อมูลล้มเหลว');
        window.location.href = 'payment.php?id=' + encodeURIComponent('$id');
      </script>";
}

// Close the statement
$st->close();

// ปิดการเชื่อมต่อ
$conn->close();
?>