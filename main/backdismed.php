<?php
// เชื่อมต่อฐานข้อมูล
include("conect.php");
date_default_timezone_set('Asia/Bangkok');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ตรวจสอบว่ามีรายการยาและจำนวนที่เบิกหรือไม่
    if (isset($_POST['med_ids']) && !empty($_POST['med_ids'])) {
        $med_ids = $_POST['med_ids']; // รหัสยาที่เลือก
        $qtys = $_POST['qty']; // จำนวนที่เบิก

        // กำหนดวันที่ปัจจุบันสำหรับการบันทึกใบเบิก
        $remed_date = date('Y-m-d H:i:s');

        // เพิ่มข้อมูลใน `requisition_med` (ใช้ prepared statements)
        $sql_requisition_med = "INSERT INTO requisition_med (remed_date) VALUES (?)";
        $stmt_requisition_med = $conn->prepare($sql_requisition_med);
        $stmt_requisition_med->bind_param('s', $remed_date);

        if ($stmt_requisition_med->execute()) {
            $remed_id = $conn->insert_id; // เก็บค่า remed_id ที่เพิ่มเข้ามาล่าสุด

            // เพิ่มข้อมูลใน `dismed` และอัปเดตจำนวนยาที่เหลือใน `medicine`
            foreach ($med_ids as $med_id) {
                $Dmed_qty = intval($qtys[$med_id]); // จำนวนที่เบิกสำหรับยานั้น ๆ

                if ($Dmed_qty > 0) {
                    // ตรวจสอบว่า Med_id มีอยู่ในตาราง medicine ก่อนทำการเพิ่มข้อมูล
                    $sql_check_med = "SELECT * FROM medicine WHERE Med_id = ?";
                    $stmt_check_med = $conn->prepare($sql_check_med);
                    $stmt_check_med->bind_param('i', $med_id);
                    $stmt_check_med->execute();
                    $result_check = $stmt_check_med->get_result();

                    if ($result_check->num_rows > 0) {
                        // เพิ่มข้อมูลการเบิกลงใน `dismed`
                        $sql_dismed = "INSERT INTO dismed (Dmed_qty, Dmed_date, Med_id, remed_id) 
                                       VALUES ( ?, ?, ?, ?)";
                        $stmt_dismed = $conn->prepare($sql_dismed);
                        $stmt_dismed->bind_param('isii', $Dmed_qty, $remed_date, $med_id, $remed_id);

                        if ($stmt_dismed->execute()) {
                            // อัปเดตจำนวนยาที่เหลือใน `medicine`
                            $sql_update_med = "UPDATE medicine SET Med_qty = Med_qty - ? WHERE Med_id = ?";
                            $stmt_update_med = $conn->prepare($sql_update_med);
                            $stmt_update_med->bind_param('ii', $Dmed_qty, $med_id);
                            if (!$stmt_update_med->execute()) {
                                echo "Error updating medicine quantity: " . $conn->error;
                            }
                        } else {
                            echo "Error inserting into dismed: " . $conn->error;
                        }
                    } else {
                        echo "Error: Med_id $med_id does not exist in the medicine table.";
                    }
                }
            }

            // หลังจากทำรายการเสร็จแล้ว เปลี่ยนเส้นทางกลับไปหน้าฟอร์มพร้อมกับแสดงข้อความสถานะ
            header("Location: dismedlist.php?status=success");
            exit();
        } else {
            echo "Error: " . $stmt_requisition_med->error;
        }

        // ปิด prepared statement
        $stmt_requisition_med->close();
    } else {
        echo "กรุณาเลือกยาและกรอกจำนวนที่ต้องการเบิก.";
    }
}

// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>
