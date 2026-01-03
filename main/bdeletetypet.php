<?php
include("conect.php");

// รับค่า id จาก GET request
$id = isset($_GET['id']) ? $_GET['id'] : '';

if(empty($id)) {
    echo "<script>
        alert('ไม่พบรหัสโปรแกรม');
        window.location.href = 'package.php';
      </script>";
    exit();
}

// ลบข้อมูลในตารางลูกที่เกี่ยวข้องกับ Prot_id
// ลบข้อมูลจากตาราง `treatments`
$st = $conn->prepare("DELETE FROM treatments WHERE Prot_id IN (SELECT Prot_id FROM programtreat WHERE Pro_id = ?)");
$st->bind_param("i", $id);
$result = $st->execute();

// ลบข้อมูลจากตาราง `appointment`
$st = $conn->prepare("DELETE FROM appointment WHERE Prot_id IN (SELECT Prot_id FROM programtreat WHERE Pro_id = ?)");
$st->bind_param("i", $id);
$result = $st->execute();

// ลบข้อมูลจากตาราง `payitem`
$st = $conn->prepare("DELETE FROM payitem WHERE Prot_id IN (SELECT Prot_id FROM programtreat WHERE Pro_id = ?)");
$st->bind_param("i", $id);
$result = $st->execute();

// ตรวจสอบผลการลบข้อมูลในตารางลูก
if($result){
    // ลบข้อมูลในตาราง programtreat
    $st = $conn->prepare("DELETE FROM programtreat WHERE Pro_id = ?");
    $st->bind_param("i", $id);
    $result = $st->execute();

    // ตรวจสอบผลการลบข้อมูลในตาราง programtreat
    if($result){
        // ลบข้อมูลในตารางหลัก program
        $st = $conn->prepare("DELETE FROM program WHERE Pro_id = ?");
        $st->bind_param("i", $id);
        $result = $st->execute();

        if($result){
            echo "<script>
                window.location.href = 'package.php';
              </script>";
        } else {
            echo "<script>
                alert('การลบข้อมูลในตารางโปรแกรมล้มเหลว');
                window.location.href = 'package.php';
              </script>";
        }
    } else {
        echo "<script>
            alert('การลบข้อมูลในตาราง programtreat ล้มเหลว');
            window.location.href = 'package.php';
          </script>";
    }
} else {
    echo "<script>
        alert('การลบข้อมูลในตารางลูกล้มเหลว');
        window.location.href = 'package.php';
      </script>";
}


$st->close();
$conn->close();
?>
