<?php
// เชื่อมต่อฐานข้อมูล
include("conect.php");
date_default_timezone_set('Asia/Bangkok');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ตรวจสอบว่ามีรายการวัสดุและจำนวนที่เบิกหรือไม่
    if (isset($_POST['mat_ids']) && !empty($_POST['mat_ids'])) {
        $mat_ids = $_POST['mat_ids']; // รหัสวัสดุที่เลือก
        $qtys = $_POST['qty']; // จำนวนที่เบิก

        // กำหนดวันที่ปัจจุบันสำหรับการบันทึกใบเบิก
        $remat_date = date('Y-m-d H:i:s');
        $total_price = 0; // ราคารวมเริ่มต้นที่ 0

        // เพิ่มข้อมูลใน `requisition_mat`
        $sql_requisitionn = "INSERT INTO requisition_mat (remat_date, remat_totalp) VALUES ('$remat_date', 0)"; // เริ่มต้น remat_totalp เป็น 0
        
        if ($conn->query($sql_requisitionn) === TRUE) {
            $remat_id = $conn->insert_id; // เก็บค่า remat_id ที่เพิ่มเข้ามาล่าสุด

            // เพิ่มข้อมูลใน `dismat` และอัปเดตจำนวนวัสดุที่เหลือใน `material`
            foreach ($mat_ids as $mat_id) {
                $Dmat_qty = intval($qtys[$mat_id]); // จำนวนที่เบิกสำหรับวัสดุนั้น ๆ

                if ($Dmat_qty > 0) {
                    // ตรวจสอบว่า Mat_id มีอยู่ในตาราง material ก่อนทำการเพิ่มข้อมูล
                    $sql_check_mat = "SELECT * FROM material WHERE Mat_id = $mat_id";
                    $result_check = $conn->query($sql_check_mat);

                    if ($result_check->num_rows > 0) {
                        $row_mat = $result_check->fetch_assoc();
                        $mat_price = $row_mat['Mat_price']; // ดึงราคาวัสดุ
                        $item_total = $Dmat_qty * $mat_price; // คำนวณราคารวมของวัสดุแต่ละรายการ
                        $total_price += $item_total; // เพิ่มไปยังราคารวม

                        // เพิ่มข้อมูลการเบิกลงใน `dismat` รวมถึงราคารวมแต่ละรายการ
                        $sql_dismat = "INSERT INTO dismat (Dmat_qty, Dmat_date, Mat_id, remat_id, Dmat_totalp) 
                                       VALUES ($Dmat_qty, '$remat_date', $mat_id, $remat_id, $item_total)";
                        
                        if ($conn->query($sql_dismat) === TRUE) {
                            // อัปเดตจำนวนวัสดุที่เหลือใน `material`
                            $sql_update_mat = "UPDATE material SET Mat_qty = Mat_qty - $Dmat_qty WHERE Mat_id = $mat_id";
                            if (!$conn->query($sql_update_mat)) {
                                echo "Error updating material quantity: " . $conn->error;
                            }
                        } else {
                            echo "Error inserting into dismat: " . $conn->error;
                        }
                    } else {
                        echo "Error: Mat_id $mat_id does not exist in the material table.";
                    }
                }
            }

            // อัปเดตราคารวมใน `requisition_mat`
            $sql_update_total = "UPDATE requisition_mat SET remat_totalp = $total_price WHERE remat_id = $remat_id";
            if (!$conn->query($sql_update_total)) {
                echo "Error updating total price: " . $conn->error;
            }

            // หลังจากทำรายการเสร็จแล้ว เปลี่ยนเส้นทางกลับไปหน้าฟอร์มพร้อมกับแสดงข้อความสถานะ
            header("Location: dismatlist.php?status=success");
            exit();
        } else {
            echo "Error: " . $sql_requisitionn . "<br>" . $conn->error;
        }
    } else {
        echo "กรุณาเลือกวัสดุและกรอกจำนวนที่ต้องการเบิก.";
    }
}

// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>
