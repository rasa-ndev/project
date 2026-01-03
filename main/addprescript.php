<?php
include("conect.php");
include("navbar.php");

// ตรวจสอบว่ามีการส่งข้อมูลมาจากฟอร์มหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // รับข้อมูลจากฟอร์ม
    $id = htmlspecialchars($_POST['id']);
    $med_ids = $_POST['med_ids']; // อาร์เรย์ของรหัสยา
    $quantities = $_POST['qty']; // อาร์เรย์ของจำนวนที่เลือก

    // ตรวจสอบว่ามี Cus_id ที่ถูกต้องหรือไม่
    $sql = "SELECT Cus_id FROM customer WHERE Cus_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        die("Error: Invalid Cus_id. No matching record in customer table.");
    }

    // เก็บข้อมูลยาที่เลือก
    $medicines = [];
    $totalPrice = 0;

    foreach ($med_ids as $med_id) {
        // ดึงข้อมูลยา
        $sql = "SELECT Med_name, Med_price FROM medicine WHERE Med_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $med_id);
        $stmt->execute();
        $med_result = $stmt->get_result();

        if ($med_result->num_rows > 0) {
            $med_data = $med_result->fetch_assoc();
            $med_name = htmlspecialchars($med_data['Med_name']);
            $med_price = floatval($med_data['Med_price']);
            $quantity = isset($quantities[$med_id]) ? intval($quantities[$med_id]) : 0;
            $total = $med_price * $quantity; // คำนวณยอดรวมยาแต่ละรายการ
            $totalPrice += $total; // คำนวณราคารวมทั้งหมด

            $medicines[] = [
                'name' => $med_name,
                'price' => number_format($med_price, 2),
                'quantity' => $quantity,
                'total' => number_format($total, 2)
            ];
        }
    }

    // รับข้อมูลการรักษาอื่นๆ
    $idt = htmlspecialchars($_POST['idt']);
    $protname = htmlspecialchars($_POST['protname']);
    $name = htmlspecialchars($_POST['name']);
    $allergic = htmlspecialchars($_POST['allergic']);
    $date = htmlspecialchars($_POST['date']);
} else {
    die("Error: No data received.");
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แสดงรายการยา</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="path/to/bootstrap.min.css">
    <style>
        .med {
            max-width: 1200px;
            margin-left: 300px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .head {
            display: flex;
            margin-bottom: 10px;
        }

        .btn-icon {
            background-color: #f0f0f0;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            outline: none;
            border-radius: 5px;
        }

        .btn-icon:hover {
            background-color: gray;
        }
    </style>
</head>

<body>
    <div class="med">
        <h2>ยาที่เลือกไว้</h2>
        <form action="backaddprescript.php" method="POST">
        <input type="hidden" name="idt" value="<?= $idt ?>">
        <div class="card mb-4">
            <div class="card-header">ข้อมูลผู้รับบริการ</div>
            <div class="card-body">
                <div class="form-group row">
                    <label for="protname" class="col-sm-2 col-form-label">โปรแกรม:</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="protname" value="<?= $protname ?>" readonly>
                    </div>
                    <label for="Cus_fname" class="col-sm-2 col-form-label">ชื่อ-นามสกุล:</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="name" value="<?= $name ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="allergic" class="col-sm-2 col-form-label">แพ้ยา:</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="allergic" value="<?= $allergic ?>" readonly>
                    </div>
                    <label for="Treat_date" class="col-sm-2 col-form-label">วันที่รักษา:</label>
                    <div class="col-sm-4">
                        <input type="date" class="form-control" name="date" value="<?= $date ?>" readonly>
                    </div>
                </div>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ชื่อยา</th>
                    <th>ราคา</th>
                    <th>จำนวน</th>
                    <th>ยอดรวม</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($medicines)): ?>
                    <?php foreach ($medicines as $medicine): ?>
                        <tr>
                            <td><?= $medicine['name'] ?></td>
                            <td><?= $medicine['price'] ?></td>
                            <td><?= $medicine['quantity'] ?></td>
                            <td><?= $medicine['total'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" class="text-right"><strong>ยอดรวมทั้งหมด:</strong></td>
                        <td><strong><?= number_format($totalPrice, 2) ?> บาท</strong></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">ไม่มีรายการยา</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        
            <input type="hidden" name="id" value="<?= $id; ?>">
            <input type="hidden" name="medicines" value="<?= htmlspecialchars(json_encode($medicines)); ?>">
            <input type="hidden" name="totalPrice" value="<?= $totalPrice; ?>">
            <button type="submit" class="btn btn-success">ยืนยันการเพิ่มยา</button>
        </form>
    </div>
    <script src="path/to/bootstrap.bundle.min.js"></script>
</body>

</html>
