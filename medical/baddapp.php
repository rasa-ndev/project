<?php
include("conect.php"); // เชื่อมต่อฐานข้อมูล


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าจากฟอร์ม
    $id = $_POST['id'];
    $name = $_POST['name'];
    $doctor = $_POST['doctor'];

    // ตรวจสอบว่ามีการส่งค่า protid มาหรือไม่
    if (isset($_POST['protid'])) {
        $protid = $_POST['protid'];
    } else {
        echo "<script>alert('กรุณาเลือกโปรแกรมการรักษา'); window.history.back();</script>";
        exit();
    }

    $date = $_POST['date'];
    $time = $_POST['time'];
    $title = $_POST['title'];



    // เตรียมคำสั่ง SQL สำหรับเพิ่มข้อมูล
    $stmt = $conn->prepare("INSERT INTO appointment (Cus_id,U_id,Prot_id, App_date, App_time, App_detail) VALUES (?, ?, ?, ?, ?, ?)");
    
    // ตรวจสอบว่าการเตรียมคำสั่งสำเร็จหรือไม่
    if ($stmt) {
        // ผูกค่าตัวแปรกับคำสั่ง SQL
        $stmt->bind_param("iiisss", $id, $doctor, $protid, $date, $time, $title);

        if ($stmt->execute()) {
            // หากเพิ่มข้อมูลสำเร็จ
            echo "<script>alert('เพิ่มนัดหมายเรียบร้อยแล้ว!'); window.location.href='appoint.php';</script>";
        } else {
            // หากเกิดข้อผิดพลาด
            echo "<script>alert('เกิดข้อผิดพลาดในการเพิ่มข้อมูล: " . addslashes($stmt->error) . "'); window.history.back();</script>";
        }
        
        // ปิดคำสั่ง
        $stmt->close();
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดในการเตรียมคำสั่ง: " . addslashes($conn->error) . "'); window.history.back();</script>";
    }

    // ปิดการเชื่อมต่อ
    $conn->close();
} else {
    echo "<script>alert('กรุณากรอกข้อมูลในฟอร์มให้ครบถ้วน'); window.history.back();</script>";
}
// ?>
