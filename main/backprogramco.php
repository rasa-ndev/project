<?php
include("conect.php");



$id = isset($_POST['id']) ? $_POST['id'] : '';
$course = isset($_POST['course']) ? $_POST['course'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';

// echo $id;
// echo $course;
// echo $detail;


$st = $conn->prepare("INSERT INTO programe (Cus_id, Co_id, Pro_detail) VALUES ( ?, ?, ?)");
$st->bind_param("iis", $id, $course, $detail);


// Execute the statement
$result = $st->execute();

// Check the result
if ($result) {
  echo "<script>
        alert('เพิ่มข้อมูลสำเร็จ');
        window.location.href = 'program.php';
      </script>";
} else {
  echo "<script>
        alert('การเพิ่มข้อมูลล้มเหลว');
        window.location.href = 'programco.php';
      </script>";
}

// Close the statement
$st->close();

$conn->close();
