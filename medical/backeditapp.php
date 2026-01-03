<?php

include("conect.php");

$ida = $_POST['ida'];  
$idc = $_POST['idc'];  
$name = isset($_POST['name']) ? $_POST['name'] : '';
$date = isset($_POST['date']) ? $_POST['date'] : '';
$time = isset($_POST['time']) ? $_POST['time'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';

$st = $conn->prepare("UPDATE appointment SET App_date = ?, App_time = ?, App_detail = ? WHERE App_id = ?");
$st->bind_param("sssi", $date, $time, $detail, $ida);
$result = $st->execute();

if($result){
    echo "<script>
        alert('แก้ไขข้อมูลสำเร็จ');
        window.location.href = 'historyappoint.php?id=' + encodeURIComponent('$idc');
      </script>";
} else {
    echo "<script>
        alert('แก้ไขข้อมูลล้มเหลว');
        window.location.href = 'historyappoint.php?id=' + encodeURIComponent('$idc');
      </script>";
}

// Close the statement
$st->close();

// ปิดการเชื่อมต่อ
$conn->close();
?>
