<?php
include("conect.php");

// ตรวจสอบว่ามีการส่งข้อมูลมาหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $idt = $_POST['idt'];
    $medicines = $_POST['medicines']; // ควรมีชื่อยาใน array นี้
    $quantities = $_POST['quantities'];
    $prices = $_POST['prices'];
    $totalPrice = $_POST['totalprice'];

    // ตรวจสอบค่า ID
    if (!isset($id) || !is_numeric($id)) {
        echo "<script>
                alert('รหัสผู้ป่วยไม่ถูกต้อง');
                window.location.href = 'med.php';
              </script>";
        exit;
    }

    // ลบรายการใบสั่งยาก่อนหน้า
    $deleteSql = "DELETE FROM prescriptionlist WHERE Pre_id IN (SELECT Pre_id FROM prescriptions WHERE Cus_id = ?)";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $id);
    $deleteStmt->execute();
    $deleteStmt->close();

    $deleteSql = "DELETE FROM prescriptionlist WHERE Prel_id = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $id);
    $deleteStmt->execute();
    $deleteStmt->close();

    $deleteSql = "DELETE FROM prescriptions  where  Pre_id = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $id);
    $deleteStmt->execute();
    $deleteStmt->close();

    // เพิ่มรายการใบสั่งยาใหม่
    $insertSql = "INSERT INTO prescriptions (Cus_id,Treat_id, Prot_name, Pre_date, Pre_totalp) VALUES (?,?, ?, NOW(), ?)";
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("iisd", $id,$idt, $_POST['protname'], $totalPrice);
    
    if ($insertStmt->execute()) {
        $lastId = $conn->insert_id; // ดึง ID ของใบสั่งยาล่าสุด

        // เพิ่มรายการยาที่เกี่ยวข้อง
        foreach ($medicines as $key => $medicineId) {
            $quantity = $quantities[$key];
            $price = $prices[$key];

            // ตรวจสอบชื่อยาจากฐานข้อมูลเพื่อให้แน่ใจว่ามีอยู่
            $medNameSql = "SELECT Med_name FROM medicine WHERE Med_id = ?";
            $medNameStmt = $conn->prepare($medNameSql);
            $medNameStmt->bind_param("i", $medicineId);
            $medNameStmt->execute();
            $medNameStmt->bind_result($medName);
            $medNameStmt->fetch();
            $medNameStmt->close();

            if ($medName) { // ตรวจสอบว่ามีชื่อยา
                $insertItemSql = "INSERT INTO prescriptionlist (Pre_id, Med_id, Prel_name, Prel_qty, Prel_price) VALUES (?, ?, ?, ?, ?)";
                $insertItemStmt = $conn->prepare($insertItemSql);
                $insertItemStmt->bind_param("iisii", $lastId, $medicineId, $medName, $quantity, $price);
                $insertItemStmt->execute();
                $insertItemStmt->close();
            } else {
                echo "<script>
                        alert('ชื่อยาที่เลือกไม่ถูกต้อง: $medicineId');
                        window.location.href = 'med.php';
                      </script>";
                exit; 
            }
        }

        echo "<script>
                alert('แก้ไขใบจ่ายยาเรียบร้อยแล้ว');
                window.location.href = 'med.php';
              </script>";
    } else {
        echo "<script>
                alert('เกิดข้อผิดพลาดในการบันทึกข้อมูลใบจ่ายยา');
                window.location.href = 'med.php';
              </script>";
    }

    $insertStmt->close();
}
$conn->close();
?>
