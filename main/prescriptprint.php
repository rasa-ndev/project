<?php
include("conect.php");
include("navbar.php");
// เชื่อมต่อฐานข้อมูล

// รับค่า ID จากการร้องขอ GET
$id = $_GET['id'] ?? null;
$prot_name = $_GET['protname'] ?? null; // รับค่าชื่อโปรแกรม
// ตรวจสอบค่า ID
if (!isset($id) || !is_numeric($id)) {
    echo "<p>รหัสผู้ป่วยไม่ถูกต้อง</p>";
    exit;
}

// ดึงข้อมูลใบสั่งยาและรายการยา
$sql = "SELECT p.Prot_name, p.Pre_date, pl.Prel_name,  pl.Prel_qty, pl.Prel_price, p.Pre_totalp
        FROM prescriptions p
        JOIN prescriptionlist pl ON p.Pre_id = pl.Pre_id
        WHERE p.Cus_id = ? AND p.Prot_name = ?
        ORDER BY p.Pre_id DESC
        LIMIT 20";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}
$stmt->bind_param("is", $id, $prot_name); 
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $medicines = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $medicines = [];
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แสดงข้อมูลใบจ่ายยา</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

</head>
<style>
    .med {
        max-width: 1000px;
        margin-left: 300px;
        background-color: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
</style>

<body>
    <div class="med">
        <h2 class="text-center">ข้อมูลใบจ่ายยา</h2>

        <div class="card mb-4">
            <div class="card-header">ข้อมูลผู้รับบริการ</div>
            <div class="card-body">
                <div class="form-group row">
                    <label for="protname" class="col-sm-2 col-form-label">โปรแกรม:</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="protname" value="<?= htmlspecialchars($_GET['protname'] ?? ''); ?>" readonly>
                    </div>
                    <label for="name" class="col-sm-2 col-form-label">ชื่อ-นามสกุล:</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($_GET['name'] ?? ''); ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="allergic" class="col-sm-2 col-form-label">แพ้ยา:</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="allergic" value="<?= htmlspecialchars($_GET['allergic'] ?? ''); ?>" readonly>
                    </div>
                    <label for="date" class="col-sm-2 col-form-label">วันที่รักษา:</label>
                    <div class="col-sm-4">
                        <input type="date" class="form-control" name="date" value="<?= htmlspecialchars($_GET['date'] ?? ''); ?>" readonly>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">รายละเอียดใบจ่ายยา</div>
            <div class="card-body">
                <?php if (!empty($medicines)) : ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ชื่อยา</th>
                                    <th>จำนวน</th>
                                    <th>ราคา</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($medicines as $medicine) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars($medicine['Prel_name']); ?></td>
                                        <td><?= htmlspecialchars($medicine['Prel_qty']); ?></td>
                                        <td><?= number_format($medicine['Prel_price'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else : ?>
                    <p>ไม่มีข้อมูลยาในใบสั่งนี้</p>
                <?php endif; ?>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">ราคารวม:</label>
                    <div class="col-sm-4">
                        <p class="form-control-plaintext"><?= number_format($medicines[0]['Pre_totalp'] ?? 0, 2); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group row no-print">
            <div class="col-sm-12 text-center">
                <a href="med.php" class="btn btn-secondary">กลับสู่หน้าใบจ่ายยา</a>
            </div>
        </div>
    </div>
</body>

</html>