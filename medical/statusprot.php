<?php

include("navbar.php");
include("conect.php");

$idpro = $_GET['idpro'];  

// echo $idpro

$text = 'สำเร็จ';

$st = $conn->prepare("UPDATE programtreat SET Prot_status = ? WHERE Prot_id = ?");
$st->bind_param("si", $text, $idpro);
$result = $st->execute();

if($result){
    echo "<script>
        alert('แก้ไขข้อมูลสำเร็จ');
        window.location.href = 'treathis.php?id=' + encodeURIComponent('$idpro');
      </script>";
} else {
    echo "<script>
        alert('แก้ไขข้อมูลล้มเหลว');
        window.location.href = 'treathis.php?id=' + encodeURIComponent('$idpro');
      </script>";
}

// Close the statement
$st->close();

// ปิดการเชื่อมต่อ
$conn->close();
?>