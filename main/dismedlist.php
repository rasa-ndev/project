<?php
include("conect.php");
include("navbar.php");

// ดึง remed_id ล่าสุด
$sqlLatest = "
    SELECT remed_id, Dmed_date 
    FROM dismed 
    ORDER BY Dmed_date DESC, remed_id DESC 
    LIMIT 1
";
$resultLatest = $conn->query($sqlLatest);
if ($resultLatest->num_rows > 0) {
    $rowLatest = $resultLatest->fetch_assoc();
    $latestRemedId = $rowLatest['remed_id'];  // เก็บค่า remed_id ล่าสุด
} else {
    $latestRemedId = null;
}

// เมื่อกดลบ
if (isset($_POST['delete'])) {
    $itemId = $_POST['item_id'];
    $remedId = $_POST['remed_id'];

    $stmt = $conn->prepare("DELETE FROM dismed WHERE Med_id = ? AND remed_id = ?");
    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }
    $stmt->bind_param('ss', $itemId, $remedId);
    $stmt->execute();
    $stmt->close();
}

// SQL query เพื่อดึงรายการของ remed_id ล่าสุด
if ($latestRemedId !== null) {
    $sql = "
        SELECT 
            d.Med_id AS item_id, 
            d.Dmed_qty AS quantity, 
            m.Med_name AS item_name, 
            m.Med_price AS price, 
            d.Dmed_qty * m.Med_price AS total_price, 
            d.Dmed_date AS remed_date, 
            d.remed_id
        FROM dismed d
        LEFT JOIN medicine m ON d.Med_id = m.Med_id
        WHERE d.remed_id = ?
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }
    $stmt->bind_param('s', $latestRemedId);
    $stmt->execute();
    $result = $stmt->get_result();
    if (!$result) {
        die('Query failed: ' . $conn->error);
    }
}

$total_sum = 0;
$confirmationDate = date('Y-m-d');

?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการเบิกยา</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<style>
    body {
        font-family: Arial, sans-serif;
    }

    .med {
        max-width: 1200px;
        margin-left: 300px;
        background-color: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
        font-size: 30px;
        margin-bottom: 20px;
    }
</style>

<body>
    <div class="med">
        <h1>รายการเบิกล่าสุด</h1>
        <div class="mb-4">
            <strong>วันที่ยืนยัน:</strong> <?php echo htmlspecialchars($confirmationDate); ?>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>รหัสใบเบิก</th>
                        <th>รหัสยา</th>
                        <th>ชื่อยา</th>
                        <th>จำนวนที่เบิก</th>
                        <th>ราคา</th>
                        <th>ราคารวม</th>
                        <th>วันที่เบิก</th>
                        <th>การดำเนินการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($latestRemedId !== null && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $total_sum += $row['total_price']; // คำนวณราคารวม
                            echo "<tr>
                                    <td>" . htmlspecialchars($row['remed_id']) . "</td>
                                    <td>" . htmlspecialchars($row['item_id']) . "</td>
                                    <td>" . htmlspecialchars($row['item_name']) . "</td>
                                    <td>" . htmlspecialchars($row['quantity']) . "</td>
                                    <td>" . htmlspecialchars($row['price']) . "</td>
                                    <td>" . htmlspecialchars($row['total_price']) . "</td>
                                    <td>" . htmlspecialchars($row['remed_date']) . "</td>
                                    <td>
                                        <form action='' method='POST' onsubmit='return confirm(\"คุณแน่ใจว่าต้องการลบรายการนี้?\");'>
                                            <input type='hidden' name='item_id' value='" . htmlspecialchars($row['item_id']) . "'>
                                            <input type='hidden' name='remed_id' value='" . htmlspecialchars($row['remed_id']) . "'>
                                            <button type='submit' name='delete' class='btn btn-danger btn-sm'>ลบ</button>
                                        </form>
                                    </td>
                                  </tr>";
                        }
                        echo "<tr>
                                <td colspan='5'><strong>ราคารวมทั้งหมด:</strong></td>
                                <td><strong>" . number_format($total_sum, 2) . "</strong></td>
                                <td></td>
                                <td></td>
                              </tr>";
                    } else {
                        echo "<tr><td colspan='8'>ไม่มีรายการเบิกล่าสุด</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-success" onclick="window.location.href='dismedlistconf.php'">บันทึกใบเบิก</button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</body>

</html>

<?php
$stmt->close();
$conn->close();
?>