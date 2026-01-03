<?php
include("conect.php");

// รับข้อมูลรายการที่เลือก
$items = $_POST['items'] ?? [];
$additionalItems = $_POST['additionalItems'] ?? [];
$totalAmount = $_POST['totalAmount'] ?? 0;
$grandTotal = $_POST['grandTotal'] ?? 0;
$paidAmount = $_POST['paidAmount'] ?? 0;
$paymentMethod = $_POST['paymentMethod'] ?? '';
$dateTime = $_POST['dateTime'] ?? '';

// ตรวจสอบว่ามีข้อมูลที่จำเป็นทั้งหมดหรือไม่
if (empty($items) || empty($paymentMethod) || empty($dateTime)) {
    echo "<script>
        alert('ข้อมูลไม่ครบถ้วน');
        window.location.href = 'payment.php';
      </script>";
    exit;
}
$dateTime = str_replace('เวลา: ', ' ', $dateTime);
try {
    // แปลงรูปแบบวันที่ให้เป็น MySQL format
    $date = new DateTime($dateTime);
    $formattedDateTime = $date->format('Y-m-d H:i:s'); // แปลงเป็นรูปแบบ YYYY-MM-DD HH:MM:SS
} catch (Exception $e) {
    echo "<script>
        alert('เกิดข้อผิดพลาดในการจัดรูปแบบวันที่');
        window.location.href = 'payment.php';
      </script>";
    exit;
}

// แทรกข้อมูลการชำระเงินลงในตาราง payments
$paymentItems = [];
$paymentamount = [];
$totalPrice = 0;

// สร้างข้อมูลรายการและราคาสำหรับการชำระเงิน
foreach ($items as $item) {
    $price = $item['price'];
    $totalPrice += $price;
}

// รวมรายการเพิ่มเติม (ถ้าต้องการแค่แสดงในใบเสร็จ แต่ไม่บันทึกใน payitem)
foreach ($additionalItems as $addItem) {
    $amount = $addItem['amount'];
    $description = $addItem['description'];
    $paymentItems[] = $description; 
    $paymentamount[] = $amount; // เก็บราคาเพิ่มเติม
}

$paymentItemsString = implode(', ', $paymentItems); 
$paymentamountString = implode(', ', $paymentamount); 

// ตรวจสอบการชำระเงินในตาราง payments ก่อนดำเนินการ
foreach ($items as $item) {
    $cus_id = $item['Cus_id'];
    $prot_id = $item['Prot_id'];

    // ตรวจสอบว่ามีการชำระเงินใน payments หรือยัง
    $checkPaymentQuery = "SELECT Pay_id FROM payments WHERE Cus_id = ? AND Prot_id = ? AND Pay_total = ? AND Pay_method = ?";
    $checkPaymentStmt = $conn->prepare($checkPaymentQuery);
    $checkPaymentStmt->bind_param("iids", $cus_id, $prot_id, $grandTotal, $paymentMethod);
    $checkPaymentStmt->execute();
    $checkPaymentStmt->store_result();

    // ถ้าพบรายการที่มีใน payments แสดงว่ามีการชำระเงินแล้ว
    if ($checkPaymentStmt->num_rows > 0) {
        echo 
        "<script>
        alert('พบการชำระเงินในรายการนี้แล้ว ไม่สามารถชำระเงินซ้ำได้');
        window.location.href = 'payment.php';
      </script>";
        exit;
    }

    $checkPaymentStmt->close();
}

// แทรกข้อมูลการชำระเงินลงในตาราง payments
$paymentQuery = "INSERT INTO payments (Pay_pam, Pay_total, Pay_method, Pay_dati, Pay_item, Pay_price) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($paymentQuery);
$stmt->bind_param("ddssss", $paidAmount, $grandTotal, $paymentMethod, $formattedDateTime, $paymentItemsString, $paymentamountString);
$stmt->execute();
$paymentId = $stmt->insert_id; // รับ ID ของการชำระเงินที่เพิ่งแทรก

// เตรียมข้อมูลเพื่อแทรกลงใน payitem
$insertValues = [];

// ตรวจสอบสถานะการชำระเงินก่อนแทรกรายการใหม่ใน payitem
foreach ($items as $item) {
    $cus_id = $item['Cus_id'];
    $prot_id = $item['Prot_id'];
    $price = $item['price'];

    // ตรวจสอบสถานะในตาราง payitem
    $checkQuery = "SELECT Payi_status FROM payitem WHERE Cus_id = ? AND Prot_id = ? AND Payi_status = 'ชำระเงินแล้ว'";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("ii", $cus_id, $prot_id);
    $checkStmt->execute();
    $checkStmt->store_result();

    // ถ้ามีรายการที่มีสถานะเป็นชำระเงินแล้ว
    if ($checkStmt->num_rows > 0) {
        echo "<script>
        alert('รายการที่เลือกชำระเงินถูกชำระไปแล้ว: โปรดตรวจสอบรายการที่เลือก');
        window.location.href = 'payment.php';
      </script>";
        exit;
    }

    $checkStmt->close();

    // เพิ่มข้อมูลโปรแกรมหลักหากไม่เคยชำระ
    $insertValues[] = "($cus_id, $prot_id, $paymentId, 'ชำระเงินแล้ว', $price)";
}

// แทรกข้อมูลรายการหลักลงใน payitem
if (!empty($insertValues)) {
    $valuesString = implode(',', $insertValues);
    $itemQuery = "INSERT INTO payitem (Cus_id, Prot_id, Pay_id, Payi_status, price) VALUES $valuesString";

    // ดำเนินการแทรกข้อมูล
    if ($conn->query($itemQuery) === TRUE) {
        echo  "<script>
        alert('บันทึกข้อมูลเรียบร้อยแล้ว');
        window.location.href = 'payment.php';
      </script>";
    } else {
        echo "<script>
        alert('เกิดข้อผิดพลาด');
        window.location.href = 'payment.php';
        </script>";
    }
}

// ปิดการเชื่อมต่อฐานข้อมูล
$stmt->close();
$conn->close();

// Redirect ไปยังหน้าที่ต้องการหลังจากการเพิ่มสำเร็จ
header("Location: payment.php"); // เปลี่ยนเป็นหน้าที่ต้องการ
exit;
?>
