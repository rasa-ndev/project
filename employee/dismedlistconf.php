<?php
include("conect.php");
include("navbar.php");

$currentDate = date('Y-m-d');
$searchDate = isset($_GET['search_date']) ? $_GET['search_date'] : $currentDate;

$sql = "
    SELECT 
        d.Med_id AS item_id, 
        d.Dmed_qty AS quantity, 
        m.Med_name AS item_name, 
        m.Med_price AS price, 
        d.Dmed_qty * m.Med_price AS total_price, 
        d.Dmed_date AS requisition_date, 
        d.remed_id AS requisition_id
    FROM dismed d
    LEFT JOIN medicine m ON d.Med_id = m.Med_id
    WHERE DATE(d.Dmed_date) = ?
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}
$stmt->bind_param('s', $searchDate);
$stmt->execute();
$result = $stmt->get_result();
if (!$result) {
    die('Query failed: ' . $conn->error);
}

$total_sum = 0; // Variable to hold the total sum
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการเบิก</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Custom CSS to style Flatpickr (optional) -->
    <style>
        .flatpickr-calendar {
            font-family: 'Arial', sans-serif;
        }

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
</head>

<body>
    <div class="med">
        <h1>ประวัติการเบิกยา</h1>
        <form action="" method="GET" class="mb-4">
            <div class="form-row">
                <div class="col">
                    <input type="text" id="datepicker" name="search_date" class="form-control" value="<?php echo htmlspecialchars($searchDate); ?>" placeholder="เลือกวันที่" />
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
                        <th>รหัสยา</th>
                        <th>ชื่อยา</th>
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
                            $total_sum += $row['total_price']; // Add total_price to the sum
                            echo "<tr>
                                    <td>" . htmlspecialchars($row['requisition_id']) . "</td>
                                    <td>" . htmlspecialchars($row['item_id']) . "</td>
                                    <td>" . htmlspecialchars($row['item_name']) . "</td>
                                    <td>" . htmlspecialchars($row['quantity']) . "</td>
                                    <td>" . htmlspecialchars($row['price']) . "</td>
                                    <td>" . htmlspecialchars($row['total_price']) . "</td>
                                    <td>" . htmlspecialchars($row['requisition_date']) . "</td>
                                  </tr>";
                        }
                        echo "<tr>
                                <td colspan='5'><strong>ราคารวมทั้งหมด:</strong></td>
                                <td><strong>" . number_format($total_sum, 2) . "</strong></td>
                                <td></td>
                              </tr>";
                    } else {
                        echo "<tr><td colspan='7'>ไม่มีรายการเบิก</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        // Initialize Flatpickr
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