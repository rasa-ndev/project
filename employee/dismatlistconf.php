<?php
include("conect.php");
include("navbar.php");


$currentDate = date('Y-m-d');
$searchDate = isset($_GET['search_date']) ? $_GET['search_date'] : $currentDate;


// SQL query to retrieve data from `dismat` table with price calculation and filtering by date
$sql = "SELECT * ,Mat_name,remat_date
        FROM dismat d
        INNER JOIN requisition_mat rm ON d.remat_id = rm.remat_id  
        LEFT JOIN material ma ON d.Mat_id = ma.Mat_id             
        WHERE DATE(d.Dmat_date) = ?                                
        ORDER BY d.Dmat_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $searchDate);
$stmt->execute();
$result = $stmt->get_result();

$total_sum = 0; // ตัวแปรสำหรับเก็บยอดรวม
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการเบิกวัสดุ</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.9/flatpickr.min.css">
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

    .table {
        margin-top: 30px;
    }
</style>

<body>
    <div class="med">
        <h1>ประวัติการเบิกวัสดุ</h1>

        <!-- Date Search Form -->
        <form action="" method="GET" class="mb-4">
            <div class="form-row">
                <div class="col">
                    <input type="text" name="search_date" class="form-control" id="datePicker" value="<?php echo htmlspecialchars($searchDate); ?>" placeholder="เลือกวันที่" />
                </div>
                <div class="col">
                    <button type="submit" class="btn btn-success">ค้นหา</button>
                </div>
            </div>
        </form>

        <div class="table">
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
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $total_sum += $row['Dmat_totalp']; // เพิ่มราคารวมเข้าสู่ยอดรวม
                            echo "<tr>
                                    <td>" . htmlspecialchars($row['remat_id']) . "</td>
                                    <td>" . htmlspecialchars($row['Mat_id']) . "</td>
                                    <td>" . htmlspecialchars($row['Mat_name']) . "</td>
                                    <td>" . htmlspecialchars($row['Dmat_qty']) . "</td>
                                    <td>" . htmlspecialchars($row['Mat_price']) . "</td>
                                    <td>" . htmlspecialchars($row['Dmat_totalp']) . "</td>
                                    <td>" . htmlspecialchars($row['remat_date']) . "</td>
                                  </tr>";
                        }
                        echo "<tr>
                                <td colspan='6'><strong>ราคารวมทั้งหมด:</strong></td>
                                <td><strong>" . number_format($total_sum, 2) . "</strong></td>
                              </tr>";
                    } else {
                        echo "<tr><td colspan='8'>ไม่มีรายการเบิก</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.9/flatpickr.min.js"></script>
    <script>
        flatpickr("#datePicker", {
            dateFormat: "Y-m-d",
            defaultDate: "<?php echo htmlspecialchars($currentDate); ?>"
        });

        flatpickr("#requisitionDate", {
            dateFormat: "Y-m-d",
            defaultDate: "<?php echo htmlspecialchars($currentDate); ?>"
        });
    </script>
</body>

</html>

<?php
$stmt->close();
$conn->close(); // ปิดการเชื่อมต่อฐานข้อมูล
?>