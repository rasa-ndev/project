<?php
include("conect.php");
include("navbar.php");

$currentDate = date('Y-m-d');
$searchDate = isset($_GET['search_date']) ? $_GET['search_date'] : $currentDate;
if (isset($_POST['delete'])) {
    $item_id = $_POST['item_id'];
    $Dmat_date = $_POST['Dmat_date']; // ต้องตรงตามชื่อคอลัมน์ในฐานข้อมูล

    $sql_delete = "DELETE FROM dismat WHERE Mat_id = ? AND Dmat_date = ?";
    $stmt_delete = $conn->prepare($sql_delete);

    if ($stmt_delete) {
        // ผูกค่ากับ query
        $stmt_delete->bind_param('ss', $item_id, $Dmat_date);
        // ดำเนินการคำสั่งลบ
        if ($stmt_delete->execute()) {
            echo "<script>alert('ลบรายการสำเร็จ'); window.location.href='';</script>"; // reload page after delete
        } else {
            echo "<script>alert('เกิดข้อผิดพลาดในการลบรายการ');</script>";
        }
        $stmt_delete->close();
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดในการเตรียมคำสั่งลบ');</script>";
    }
}


// ดึงใบเบิกล่าสุด
$sql_latest_remat = "SELECT remat_id 
                      FROM dismat 
                      ORDER BY Dmat_date DESC, remat_id DESC 
                      LIMIT 1";

$stmt_latest_remat = $conn->prepare($sql_latest_remat);
if (!$stmt_latest_remat) {
    die('Prepare failed: ' . $conn->error);
}
$stmt_latest_remat->execute();
$result_latest_remat = $stmt_latest_remat->get_result();
if (!$result_latest_remat) {
    die('Query failed: ' . $conn->error);
}

$latest_remat_id = null;
if ($row_latest_remat = $result_latest_remat->fetch_assoc()) {
    $latest_remat_id = $row_latest_remat['remat_id'];
}
$stmt_latest_remat->close();

// ดึงข้อมูลรายการเบิกที่มี remat_id เท่ากับใบเบิกล่าสุด
$sql = "SELECT d.*, 
               ma.Mat_name, Mat_price, 
               rm.remat_date, remat_totalp 
        FROM dismat d
        INNER JOIN requisition_mat rm ON d.remat_id = rm.remat_id  
        LEFT JOIN material ma ON d.Mat_id = ma.Mat_id             
        WHERE d.remat_id = ?                                 
        ORDER BY d.Dmat_date DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}
$stmt->bind_param('s', $latest_remat_id); // Binding the latest remat_id
$stmt->execute();
$result = $stmt->get_result();
if (!$result) {
    die('Query failed: ' . $conn->error);
}

$total_sum = 0;

$confirmationDate = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการเบิก</title>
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
</style>

<body>
    <div class="med">
        <h1 class="mb-4">รายการเบิกวัสดุ</h1>
        <div class="mb-4">
            <strong>วันที่ยืนยัน:</strong> <?php echo htmlspecialchars($confirmationDate); ?>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>รหัสใบเบิก</th>
                        <th>รหัสวัสดุ</th>
                        <th>ชื่อวัสดุ</th>
                        <th>จำนวนที่เบิก</th>
                        <th>ราคา</th>
                        <th>ราคารวม</th>
                        <th>วันที่เบิก</th>
                        <th>การดำเนินการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $total_sum += $row['Dmat_totalp'];
                            echo "<tr>
                                    <td>" . htmlspecialchars($row['remat_id']) . "</td>
                                    <td>" . htmlspecialchars($row['Mat_id']) . "</td>
                                    <td>" . htmlspecialchars($row['Mat_name']) . "</td>
                                    <td>" . htmlspecialchars($row['Dmat_qty']) . "</td>
                                    <td>" . htmlspecialchars($row['Mat_price']) . "</td>
                                    <td>" . htmlspecialchars($row['Dmat_totalp']) . "</td>
                                    <td>" . htmlspecialchars($row['Dmat_date']) . "</td>
                                    <td>
                                        <form action='' method='POST' onsubmit='return confirm(\"คุณแน่ใจว่าต้องการลบรายการนี้?\");'>
                                            <input type='hidden' name='item_id' value='" . htmlspecialchars($row['Mat_id']) . "'>
                                            <input type='hidden' name='Dmat_date' value='" . htmlspecialchars($row['Dmat_date']) . "'>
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
                        echo "<tr><td colspan='8'>ไม่มีรายการเบิก</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-success" onclick="window.location.href='dismatlistconf.php'">บันทึกใบเบิก</button>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        flatpickr("#datepicker", {
            dateFormat: "Y-m-d",
            enableTime: false,
            altInput: true,
            altFormat: "F j, Y",
            locale: "th"
        });
    </script>
</body>

</html>

<?php
$stmt->close();
$conn->close(); // Close the database connection
?>
