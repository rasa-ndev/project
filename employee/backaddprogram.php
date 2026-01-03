<?php
include("conect.php");

$id = isset($_POST['id']) ? $_POST['id'] : '';
$idc = isset($_POST['idc']) ? $_POST['idc'] : '';
$idu = isset($_POST['idu']) ? $_POST['idu'] : '';
$programName = isset($_POST['proname']) ? $_POST['proname'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';
$prodetail = isset($_POST['prodetail']) ? $_POST['prodetail'] : '';
$duration = isset($_POST['duration']) ? $_POST['duration'] : '';
$date = isset($_POST['date']) ? $_POST['date'] : '';
$status = 'ดำเนินการอยู่';
// echo $idu;
// echo $programName;
// echo $price;
// echo $type;
// echo $prodetail;
// echo $duration;
// echo $date;
// echo $id;

$st = $conn->prepare("INSERT INTO programtreat (Cus_id, U_id,Pro_id, Prot_name, Prot_price,Prot_type, Prot_detail, Prot_durat, Prot_date,Prot_status)VALUES(?, ?, ?, ?, ?, ?,? ,?, ?,? )");
$st->bind_param ("iiisdsssss",$idc,$idu,$id,$programName,$price,$type,$prodetail,$duration,$date,$status);

$result = $st->execute();
    // ดำเนินการคำสั่ง SQL
    if ($result) {
        echo "<script>
            alert('เพิ่มข้อมูลสำเร็จ');
            window.location.href = 'proshow.php';
          </script>";
    } else {
        echo "<script>
            alert('การเพิ่มข้อมูลล้มเหลว');
            window.location.href = 'proshow.php';
          </script>";
    }

// ปิดการเชื่อมต่อฐานข้อมูล
$st->close();
$conn->close();
// ?>


