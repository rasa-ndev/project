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

// แปลงรูปแบบวันที่ให้เป็น MySQL format
$dateTime = str_replace('เวลา: ', ' ', $dateTime);
try {
    $date = new DateTime($dateTime);
    $formattedDateTime = $date->format('Y-m-d H:i:s'); // แปลงเป็นรูปแบบ YYYY-MM-DD HH:MM:SS
} catch (Exception $e) {
    echo "<script>
        alert('เกิดข้อผิดพลาดในการจัดรูปแบบวันที่');
        window.location.href = 'payment.php';
      </script>";
    exit;
}

// สร้างข้อมูลรายการและราคาสำหรับการชำระเงิน
$totalPrice = 0;

// สร้างข้อมูลรายการและราคาสำหรับการชำระเงิน
foreach ($items as $item) {
    $price = $item['price'];
    $totalPrice += $price;
}

// รวมรายการเพิ่มเติม (ถ้าต้องการแค่แสดงในใบเสร็จ แต่ไม่บันทึกใน payitem)
$paymentItems = [];
$paymentamount = [];
foreach ($additionalItems as $addItem) {
    $amount = $addItem['amount'];
    $description = $addItem['description'];
    $paymentItems[] = $description;
    $paymentamount[] = $amount; // เก็บราคาเพิ่มเติม
}

$paymentItemsString = implode(', ', $paymentItems);
$paymentamountString = implode(', ', $paymentamount);

// แทรกข้อมูลการชำระเงิน
$paymentQuery = "INSERT INTO payments (Pay_pam, Pay_total, Pay_method, Pay_dati, Pay_item, Pay_price) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($paymentQuery);
$stmt->bind_param("ddssss", $paidAmount, $grandTotal, $paymentMethod, $formattedDateTime, $paymentItemsString, $paymentamountString);

if (!$stmt->execute()) {
    echo "<script>
        alert('เกิดข้อผิดพลาดในการบันทึกข้อมูลการชำระเงิน');
        window.location.href = 'payment.php';
      </script>";
    exit;
}

$paymentId = $stmt->insert_id; // รับ ID ของการชำระเงินที่เพิ่งแทรก

// เตรียมข้อมูลเพื่อแทรกลงใน payitem
$insertValues = [];

// เพิ่มข้อมูลโปรแกรมหลักทันทีโดยไม่ตรวจสอบสถานะ
foreach ($items as $item) {
    $cus_id = $item['Cus_id'];
    $prot_id = $item['Prot_id'];
    $treat_id = $item['Treat_id'];
    $price = $item['price'];

    // เพิ่มข้อมูลโปรแกรมหลักหากไม่เคยชำระ
    $insertValues[] = "($cus_id, $prot_id, $treat_id, $paymentId, 'ชำระเงินแล้ว', $price)";
}

// แทรกข้อมูลรายการหลักลงใน payitem
if (!empty($insertValues)) {
    $valuesString = implode(',', $insertValues);
    $itemQuery = "INSERT INTO payitem (Cus_id, Prot_id, Treat_id, Pay_id, Payi_status, price) VALUES $valuesString";

    if ($conn->query($itemQuery) !== TRUE) {
        echo "<script>
            alert('เกิดข้อผิดพลาดในการบันทึกข้อมูลใน payitem');
            window.location.href = 'payment.php';
          </script>";
        exit;
    }
}

// ปิดการเชื่อมต่อฐานข้อมูล
$stmt->close();
$conn->close();

// Redirect ไปยังหน้าที่ต้องการหลังจากการเพิ่มสำเร็จ
echo "<script>
    alert('บันทึกข้อมูลเรียบร้อยแล้ว');
    window.location.href = 'payment_list.php';
</script>";
exit;
?>
