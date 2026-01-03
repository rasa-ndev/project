<?php
include("conect.php");

// ดึงข้อมูลการชำระเงิน


$pay_id = $_GET['pay_id'] ?? null;

if (!$pay_id) {
    echo "ไม่พบข้อมูลการชำระเงิน";
    exit;
}

// ดึงข้อมูลคลินิก
$clinicInfo = [
    'name' => 'Clinic ABC',
    'address' => '123/45 ถนนสวยงาม ตำบลดอกไม้ อำเภอทุ่งสว่าง จังหวัดมหาสารคาม 10100',
    'phone' => '02-123-4567'
];



// ดึงข้อมูลการชำระเงินและลูกค้า
$query = "SELECT payments.*, customer.Cus_fname, customer.Cus_lname 
          FROM payments
          JOIN payitem ON payments.Pay_id = payitem.Pay_id
          JOIN customer ON payitem.Cus_id = customer.Cus_id
          WHERE payments.Pay_id = '$pay_id'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $payment = $result->fetch_assoc();
} else {
    echo "ไม่พบข้อมูลการชำระเงิน";
    exit;
}

// ดึงรายการการชำระเงิน
$queryItems = "SELECT programtreat.Prot_name, payitem.price 
               FROM payitem 
               JOIN programtreat ON payitem.Prot_id = programtreat.Prot_id
               WHERE payitem.Pay_id = '$pay_id'";
$itemsResult = $conn->query($queryItems);
$items = $itemsResult->fetch_all(MYSQLI_ASSOC);
?>




<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบเสร็จการชำระเงิน</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .receipt {
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .receipt-header h3 {
            margin-bottom: 10px;
            font-size: 25px;
            color: #343a40;
        }

        .clinic-info {
            text-align: center;
            margin-bottom: 20px;
            color: #000;
        }

        .clinic-info p {
            margin: 5px 0;
        }

        .receipt-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .receipt-table th,
        .receipt-table td {
            padding: 8px;
            border-bottom: 1px solid #dee2e6;
        }

        .receipt-table thead th {
            background-color: #f1f3f5;
        }

        tfoot .total {
            text-align: center;
            font-weight: bold;
            padding-right: 12px;
        }

        .print-button {
            text-align: center;
            margin-top: 20px;
        }

        .print-button button {
            padding: 10px 20px;
            font-size: 16px;
        }

        .thank-you {
            text-align: center;
            margin-top: 200px;
            font-size: 18px;
            color: #343a40;
        }

        @media print {
            @page {
                size: A5;
                margin: 10mm;
            }

            body {
                margin: 0;
                background: none;
            }

            .receipt {
                padding: 10mm;
                margin: 0;
                box-shadow: none;
                border-radius: 0;
                width: auto;
                height: auto;
            }

            .print-button {
                display: none;
            }

            .receipt-table th,
            .receipt-table td {
                border: none;
            }

            

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                border: none;
            }
        }
    </style>
</head>

<body>
    <div class="receipt">
        <div class="receipt-header">
            <h3>ใบเสร็จการชำระเงิน</h3>
        </div>

        <div class="clinic-info">
            <p><strong><?= htmlspecialchars($clinicInfo['name']) ?></strong></p>
            <p><?= htmlspecialchars($clinicInfo['address']) ?></p>
            <p>โทร: <?= htmlspecialchars($clinicInfo['phone']) ?></p>
        </div>

        <p><strong>ชื่อผู้รับบริการ:</strong> <?= htmlspecialchars($payment['Cus_fname']) ?> <?= htmlspecialchars($payment['Cus_lname']) ?></p>
        <p><strong>วันที่ชำระเงิน:</strong> <?= htmlspecialchars($payment['Pay_dati']) ?></p>

        <table class="receipt-table">
            <thead>
                <tr>
                    <th>รายการ</th>
                    <th>ราคา (บาท)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['Prot_name']) ?></td>
                        <td><?= number_format($item['price'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td class="total">ยอดรวมทั้งหมด:</td>
                    <td class="total"><?= number_format($payment['Pay_total'], 2) ?> บาท</td>
                </tr>
                <tr>
                    <td class="total">ยอดที่ชำระแล้ว:</td>
                    <td class="total"><?= number_format($payment['Pay_pam'], 2) ?> บาท</td>
                </tr>
                <tr>
                    <td class="total">ยอดค้างชำระ:</td>
                    <td class="total"><?= number_format($payment['Pay_arrears'], 2) ?> บาท</td>
                </tr>
            </tfoot>
        </table>

        <div class="thank-you">
            <p>***ขอบคุณที่ใช้บริการ***</p>
        </div>

        <div class="print-button">
            <button class="btn btn-primary" onclick="window.print()">พิมพ์ใบเสร็จ</button>
        </div>
    </div>
</body>

</html>


