<?php
include("conect.php");



$id = isset($_POST['id']) ? $_POST['id'] : '';
$typet = isset($_POST['typet']) ? $_POST['typet'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';

// echo $id;
// echo $typet;
// echo $detail;


$st = $conn->prepare("INSERT INTO programet (Cus_id, Typet_id, Prot_detail) VALUES ( ?, ?, ?)");
$st->bind_param("iis", $id, $typet, $detail);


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
        window.location.href = 'program.php';
      </script>";
}

// Close the statement
$st->close();

$conn->close();

?>