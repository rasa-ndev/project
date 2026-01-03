<?php
include("conect.php");



$code = isset($_POST['code']) ? $_POST['code'] : '';
$name = isset($_POST['name']) ? $_POST['name'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';
$qty = isset($_POST['qty']) ? $_POST['qty'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : '';
$lot = isset($_POST['lot']) ? $_POST['lot'] : '';
$picture = isset($_POST['picture']) ? $_POST['picture'] : '';
$dateexp = isset($_POST['dateexp']) ? $_POST['dateexp'] : '';
$brand = isset($_POST['brand']) ? $_POST['brand'] : '';

// echo $code;
// echo $name;
// echo $type;
// echo $detail;
// echo $qty;
// echo $price;
// echo $lot;
// echo $dateexp;

$st = $conn->prepare("INSERT INTO medicine (Med_id,Med_name,Med_detail,Med_qty,Med_price,Med_lot,Med_exp,Med_brand,Tmed_id) VALUES ( ?, ?, ?, ?, ?,? ,? ,? ,?)");
$st->bind_param("ssssidssi", $code, $name, $detail,$qty,$price,$lot,$dateexp,$brand,$type );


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