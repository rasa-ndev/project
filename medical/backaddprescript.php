<?php
include("conect.php");

// ตรวจสอบว่ามีการส่งข้อมูลมาหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // รับข้อมูลจากฟอร์ม
    $id = intval($_POST['id']);
    $idt = htmlspecialchars($_POST['idt']);
    $medicines = json_decode($_POST['medicines'], true);
    $totalPrice = floatval($_POST['totalPrice']);
    $date = htmlspecialchars($_POST['date']);
    $protname = htmlspecialchars($_POST['protname']);
    // $allergic = htmlspecialchars($_POST['allergic']);

    // บันทึกข้อมูลลงในตาราง prescriptions
    $sql = "INSERT INTO prescriptions (Pre_totalp, Pre_date, Prot_name, Cus_id,Treat_id) 
            VALUES (?, ?, ?, ?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('dssii', $totalPrice, $date, $protname, $id,$idt);

    if ($stmt->execute()) {
        // ดึงค่า Pre_id ที่เพิ่มใหม่จาก prescriptions
        $pre_id = $stmt->insert_id;

        // บันทึกข้อมูลลงในตาราง prescriptionlist
        foreach ($medicines as $medicine) {
            $name = $medicine['name'];
            $quantity = intval($medicine['quantity']);
            $price = floatval($medicine['price']); // ราคาที่ต้องการบันทึก
            $total = $quantity * $price; // คำนวณราคารวม

            // ค้นหา Med_id ของยานี้จากชื่อ
            $sql = "SELECT Med_id FROM medicine WHERE Med_name = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $name);
            $stmt->execute();
            $result = $stmt->get_result();
            $med_data = $result->fetch_assoc();
            $med_id = $med_data['Med_id'];

            // บันทึกข้อมูลรายการยาใน prescriptionlist
            $sql = "INSERT INTO prescriptionlist (Prel_name, Prel_qty, Prel_price, Pre_id, Med_id) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('sidii', $name, $quantity,  $total, $pre_id, $med_id); // เปลี่ยน price เป็น total
            $stmt->execute();
        }

        if ($stmt) {
            echo "<script>
                alert('เพิ่มข้อมูลสำเร็จ');
                window.location.href = 'med.php';
              </script>";
        } else {
            echo "<script>
                alert('เพิ่มข้อมูลล้มเหลว');
                window.location.href = 'med.php';
              </script>";
        }
    }
}

// ปิดการเชื่อมต่อ
$stmt->close();
$conn->close();
?>
