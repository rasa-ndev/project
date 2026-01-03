<?php
include("conect.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // เริ่มต้นการทำงานของ transaction
    $conn->begin_transaction();

    try {
        // ลบข้อมูลใน prescriptionlist ที่เกี่ยวข้องกับใบสั่งยานี้
        $deleteItemsSql = "DELETE FROM prescriptionlist WHERE Pre_id IN (SELECT Pre_id FROM prescriptions WHERE Cus_id = ?)";
        $stmt = $conn->prepare($deleteItemsSql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        // ลบข้อมูลใน prescriptions ที่เกี่ยวข้องกับผู้ป่วยนี้
        $deletePrescriptionSql = "DELETE FROM prescriptions WHERE Cus_id = ?";
        $stmt = $conn->prepare($deletePrescriptionSql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        // ยืนยันการทำงานของ transaction
        $conn->commit();

        echo "<script>alert('ลบข้อมูลสำเร็จ'); window.location.href = 'med.php';</script>";
    } catch (Exception $e) {
        // ยกเลิกการทำงานของ transaction หากเกิดข้อผิดพลาด
        $conn->rollback();
        echo "<script>alert('เกิดข้อผิดพลาด: {$e->getMessage()}'); window.location.href = 'med.php';</script>";
    }
} else {
    echo "<script>alert('รหัสผู้ป่วยไม่ถูกต้อง'); window.location.href = 'med.php';</script>";
}

$conn->close();
?>
