<?php
include("conect.php");
include("navbar.php");

$id = $_GET['id'];
$idt = $_GET['idt'];
$protname = $_GET['protname'];
$name = $_GET['name'];
$allergic = $_GET['allergic'];
$date = $_GET['date'];

// Get the current page number from the query parameter
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5; // Number of items per page
$offset = ($page - 1) * $limit; // Calculate the offset

// Check if a filter for medicine type is set
$typeFilter = isset($_GET['med_type']) ? $_GET['med_type'] : '';

// Fetch medicine types for the filter dropdown
$typeSql = "SELECT * FROM typemed";
$typeResult = $conn->query($typeSql);
$types = [];
if ($typeResult->num_rows > 0) {
    while ($row = $typeResult->fetch_assoc()) {
        $types[] = $row;
    }
}

// Prepare the main query with pagination and filtering
$sql = "SELECT medicine.*, typemed.Tmed_type 
        FROM medicine 
        JOIN typemed ON medicine.Tmed_id = typemed.Tmed_id 
        WHERE ('' = ? OR typemed.Tmed_id = ?) 
        LIMIT ? OFFSET ?";

// Prepare statement to avoid SQL injection
$stmt = $conn->prepare($sql);
$stmt->bind_param('siii', $typeFilter, $typeFilter, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$medicines = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $medicines[] = $row;
    }
}

// Fetch total number of medicines for pagination
$totalSql = "SELECT COUNT(*) as count 
             FROM medicine 
             JOIN typemed ON medicine.Tmed_id = typemed.Tmed_id 
             WHERE ('' = ? OR typemed.Tmed_id = ?)";
$totalStmt = $conn->prepare($totalSql);
$totalStmt->bind_param('si', $typeFilter, $typeFilter);
$totalStmt->execute();
$totalResult = $totalStmt->get_result();
$totalRow = $totalResult->fetch_assoc();
$totalMedicines = $totalRow['count'];
$totalPages = ceil($totalMedicines / $limit);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบจ่ายยา</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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


        .search-bar input {
            padding: 10px 20px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-left: 10px;
            margin-bottom: 30px;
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

        .filter {
            margin: 20px;
            display: flex;
            align-items: center;
        }

        .filter-select {
            width: 250px;
            /* ปรับความกว้างตามต้องการ */
            height: 40px;
            /* ปรับความสูงตามต้องการ */
            padding: 10px;
            /* ระยะห่างภายในกล่อง */
            font-size: 16px;
            /* ขนาดตัวอักษร */
            border: 1px solid #ddd;
            /* สีกรอบ */
            border-radius: 5px;
            /* ขอบโค้ง */
            outline: none;
            transition: border-color 0.3s;
            /* เพิ่มการเปลี่ยนสีกรอบ */
            margin-top: -30px;
            
        }

        .filter-select:focus {
            border-color: #0056b3;
            /* สีกรอบเมื่อโฟกัส */
        }
    </style>
</head>

<body>
    <div class="med">
        <h2>ใบจ่ายยา</h2>
        <form action="addprescript.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">
            <input type="hidden" name="idt" value="<?= htmlspecialchars($idt); ?>">
            <div class="card mb-4">
                <div class="card-header">ข้อมูลผู้รับบริการ</div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="protname" class="col-sm-2 col-form-label">โปรแกรม:</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" name="protname" value="<?= htmlspecialchars($protname); ?>" readonly>
                        </div>
                        <label for="name" class="col-sm-2 col-form-label">ชื่อ-นามสกุล:</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($name); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="allergic" class="col-sm-2 col-form-label">แพ้ยา:</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" name="allergic" value="<?= htmlspecialchars($allergic); ?>" readonly>
                        </div>
                        <label for="date" class="col-sm-2 col-form-label">วันที่รักษา:</label>
                        <div class="col-sm-4">
                            <input type="date" class="form-control" name="date" value="<?= htmlspecialchars($date); ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">ข้อมูลยา</div>
                <div class="card-body">
                    <div class="head">
                        <div class="filter">
                            <select id="typeFilter" class="filter-select" onchange="filterByType()">
                                <option value="&id=<?= htmlspecialchars($id); ?>&idt=<?= htmlspecialchars($idt); ?>
                                            &protname=<?= htmlspecialchars($protname); ?>&name=<?= htmlspecialchars($name); ?>&allergic=<?= htmlspecialchars($allergic); ?>&date=<?= htmlspecialchars($date); ?>">--เลือกประเภทยา--</option>
                                <?php foreach ($types as $type): ?>
                                    <option value="<?= htmlspecialchars($type['Tmed_id']); ?>&id=<?= htmlspecialchars($id); ?>&idt=<?= htmlspecialchars($idt); ?>
                                    &protname=<?= htmlspecialchars($protname); ?>&name=<?= htmlspecialchars($name); ?>&allergic=<?= htmlspecialchars($allergic); ?>&date=<?= htmlspecialchars($date); ?>" 
                                    <?= ($type['Tmed_id'] == $typeFilter) ? 'selected' : ''; ?>><?= htmlspecialchars($type['Tmed_type']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="search-bar">

                            <input type="text" class="search1" placeholder="ค้นหา" id="search">
                            <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
                        </div>
                    </div>
                    <div id="medicine-container">
                        <table class='table table-striped table-bordered table-hover' id="medicineTable">
                            <thead>
                                <tr>
                                    <th>รหัสยา</th>
                                    <th>ชื่อยา</th>
                                    <th>ประเภทยา</th>
                                    <th>ราคา</th>
                                    <th>เลือก</th>
                                    <th>เลือกจำนวน</th>
                                </tr>
                            </thead>
                            <tbody id='tableBody'>
                                <?php if (!empty($medicines)): ?>
                                    <?php foreach ($medicines as $row): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row["Med_id"]); ?></td>
                                            <td><?= htmlspecialchars($row["Med_name"]); ?></td>
                                            <td><?= htmlspecialchars($row["Tmed_type"]); ?></td>
                                            <td><?= htmlspecialchars($row["Med_price"]); ?></td>
                                            <td><input type='checkbox' name='med_ids[]' value='<?= htmlspecialchars($row["Med_id"]); ?>'></td>
                                            <td><input type='number' name='qty[<?= htmlspecialchars($row["Med_id"]); ?>]' min='0' value='0' style='width: 50px;'></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan='6' class='text-center'>ไม่มีข้อมูล</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <button type="submit" class="btn btn-success" style="margin-left: 1000px;" onclick="return validateForm()">เพิ่มใบจ่ายยา</button>
                        <nav>
                            <ul class="pagination">
                                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page - 1 ?>&med_type=<?= htmlspecialchars($typeFilter) ?>&id=<?= htmlspecialchars($id); ?>&idt=<?= htmlspecialchars($idt); ?>
                                    &protname=<?= htmlspecialchars($protname); ?>&name=<?= htmlspecialchars($name); ?>&allergic=<?= htmlspecialchars($allergic); ?>&date=<?= htmlspecialchars($date); ?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>&med_type=<?= htmlspecialchars($typeFilter) ?>&id=<?= htmlspecialchars($id); ?>&idt=<?= htmlspecialchars($idt); ?>
                                        &protname=<?= htmlspecialchars($protname); ?>&name=<?= htmlspecialchars($name); ?>&allergic=<?= htmlspecialchars($allergic); ?>&date=<?= htmlspecialchars($date); ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page + 1 ?>&med_type=<?= htmlspecialchars($typeFilter) ?>&id=<?= htmlspecialchars($id); ?>&idt=<?= htmlspecialchars($idt); ?>
                                    &protname=<?= htmlspecialchars($protname); ?>&name=<?= htmlspecialchars($name); ?>&allergic=<?= htmlspecialchars($allergic); ?>&date=<?= htmlspecialchars($date); ?>" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <script>
                function filterByType() {
                    const selectedType = document.getElementById('typeFilter').value;
                    window.location.href = `?page=1&med_type=${selectedType}`; // Redirect to the same page with the selected type
                }

                // JavaScript for searching
                document.addEventListener('DOMContentLoaded', function() {
                    const searchInput = document.querySelector('.search1'); // Select the search input
                    const tableBody = document.getElementById('tableBody'); // Select the table body
                    const originalRows = Array.from(tableBody.querySelectorAll('tr')); // Store original rows

                    searchInput.addEventListener('input', function() {
                        const searchTerm = this.value.toLowerCase(); // Get the current search term

                        // Filter rows based on the search term
                        const filteredRows = originalRows.filter(row => {
                            const cells = Array.from(row.querySelectorAll('td')); // Get all cells in the row
                            return cells.some(cell => cell.textContent.toLowerCase().includes(searchTerm)); // Check if any cell matches the search term
                        });

                        // Clear current table body and append filtered rows
                        tableBody.innerHTML = '';
                        filteredRows.forEach(row => tableBody.appendChild(row)); // Append filtered rows to the table body
                    });
                });

                function validateForm() {
                    const checkboxes = document.querySelectorAll('input[name="med_ids[]"]:checked');
                    const qtyInputs = document.querySelectorAll('input[name^="qty"]');
                    let valid = true;

                    // Check if at least one checkbox is checked and has a corresponding quantity
                    checkboxes.forEach(checkbox => {
                        const medId = checkbox.value;
                        const qtyInput = document.querySelector(`input[name="qty[${medId}]"]`);
                        if (parseInt(qtyInput.value) <= 0) {
                            valid = false; // Mark as invalid if quantity is not greater than zero
                        }
                    });

                    if (!valid) {
                        alert('กรุณาเลือกยาและระบุจำนวนที่ถูกต้อง');
                        return false; // Prevent form submission
                    }
                    return true; // Allow form submission
                }
            </script>
        </form>
    </div>
</body>

</html>