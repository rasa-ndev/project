<?php
include("conect.php");
include("navbar.php");

// ดึงข้อมูลการชำระเงิน โดยจัดเรียงตามวันที่ชำระ (Pay_dati) จากใหม่ไปเก่า
$query = "SELECT payments.Pay_id, payments.Pay_total, payments.Pay_pam, payments.Pay_dati, customer.Cus_fname, customer.Cus_lname
          FROM payments
          JOIN payitem ON payments.Pay_id = payitem.Pay_id
          JOIN customer ON payitem.Cus_id = customer.Cus_id
          GROUP BY payments.Pay_id
          ORDER BY payments.Pay_dati DESC"; // จัดเรียงจากใหม่ไปเก่า
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการการชำระเงิน - คลินิกเสริมความงาม</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .payment-list {
            max-width: 1200px;
            margin-left: 300px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="payment-list">
        <h3 class="text-center">รายการชำระเงิน</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>ลำดับ</th>
                    <th>ชื่อผู้ชำระ</th>
                    <th>ยอดรวม</th>
                    <th>ยอดที่ชำระแล้ว</th>
                    <th>วันที่ชำระ</th>
                    <th>การดำเนินการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    $sequence = $result->num_rows;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                        <td>" . $sequence . "</td>
                        <td>" . $row["Cus_fname"] . " " . $row["Cus_lname"] . "</td>
                        <td>" . number_format($row["Pay_total"], 2) . " บาท</td>
                        <td>" . number_format($row["Pay_pam"], 2) . " บาท</td>
                        <td>" . date("d/m/Y", strtotime($row["Pay_dati"])) . "</td>
                        <td>
                            <a href='receppay.php?Pay_id=" . $row["Pay_id"] . "' class='btn btn-primary btn-sm'>ดูใบเสร็จ</a> 
                        </td>
                    </tr>";
                    $sequence--;
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>ไม่มีข้อมูลการชำระเงิน</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
