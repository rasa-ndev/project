<?php
include("conect.php");

$code = isset($_POST['code']) ? $_POST['code'] : '';
$name = isset($_POST['name']) ? $_POST['name'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';
$qty = isset($_POST['qty']) ? $_POST['qty'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : '';

// echo $code;
// echo $name;
// echo $type;
// echo $detail;
// echo $qty;
// echo $price;

$st = $conn->prepare("INSERT INTO material (Mat_id,Mat_name,Mat_type,Mat_detail,Mat_qty,Mat_price) VALUES (?, ?, ?, ?, ?, ?)");
$st->bind_param("isssid", $code, $name, $type, $detail,$qty,$price );


// Execute the statement
$result = $st->execute();

// Check the result
if ($result) {
    echo "<script>
        alert('เพิ่มข้อมูลสำเร็จ');
        window.location.href = 'mmed.php';
      </script>";
} else {
    echo "<script>
        alert('การเพิ่มข้อมูลล้มเหลว');
        window.location.href = 'mmed.php';
      </script>";
}

// Close the statement
$st->close();

$conn->close();

?>