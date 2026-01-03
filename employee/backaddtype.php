<?php
include("conect.php");

$type = isset($_POST['type']) ? $_POST['type'] : '';

// echo $type;
$st = $conn->prepare("INSERT INTO typemed (Tmed_type) VALUES (?)");
$st->bind_param("s",$type );

$result = $st->execute();

// Check the result
if ($result) {
    echo "<script>
        alert('เพิ่มข้อมูลสำเร็จ');
        window.location.href = 'mmed.php';
      </script>";
} else {
    echo "<script>
        alert('การเพิ่มข้อมูลล้มเหลว');
        window.location.href = 'mmed.php';
      </script>";
}

$st->close();

$conn->close();
?>
