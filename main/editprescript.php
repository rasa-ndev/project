<?php
include("conect.php");
include("navbar.php");

$id = $_GET['id'] ?? null;
$idt = $_GET['idt'] ?? null;
$prot_name = $_GET['protname'] ?? null; // รับค่าชื่อโปรแกรม

// ตรวจสอบค่า ID
if (!isset($id) || !is_numeric($id)) {
    echo "<script>
    alert('รหัสผู้ป่วยไม่ถูกต้อง');
    window.location.href = 'med.php';
  </script>";
    exit;
}

// ดึงข้อมูลประเภทยา
$medTypes = [];
$sql = "SELECT DISTINCT Tmed_type FROM medicine JOIN typemed ON medicine.Tmed_id = typemed.Tmed_id";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $medTypes[] = $row['Tmed_type'];
    }
}

// ดึงข้อมูลยาจากฐานข้อมูล
$medicines = [];
$sql = "SELECT *, Tmed_type
        FROM medicine
        JOIN typemed ON medicine.Tmed_id = typemed.Tmed_id";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $medicines[] = $row;
    }
}

// ดึงข้อมูลใบสั่งยาและรายการยา
$sql = "SELECT p.Prot_name, p.Pre_date, pl.Prel_name, pl.Prel_qty, pl.Prel_price, p.Pre_totalp
        FROM prescriptions p
        JOIN prescriptionlist pl ON p.Pre_id = pl.Pre_id
        WHERE p.Cus_id = ? AND p.Prot_name = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}
$stmt->bind_param("is", $id, $prot_name);
$stmt->execute();
$result = $stmt->get_result();

$prescriptionItems = [];
while ($row = $result->fetch_assoc()) {
    $prescriptionItems[] = $row;
}

$stmt->close();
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
        .dropdown-container {
            position: relative;
            width: 100%;
        }

        .dropdown-container select {
            width: 100%;
            height: 40px;
            padding: 10px;
            appearance: none; /* ซ่อนลูกศรดั้งเดิม */
            -webkit-appearance: none;
            -moz-appearance: none;
            position: relative;
        }

        .dropdown-container::after {
            content: 'v'; /* ใช้ 'v' เป็นสัญลักษณ์ลูกศร */
            margin-right: 20px;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none; /* ป้องกันการคลิกที่ลูกศร */
            font-size: 14px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="med">
        <h2>แก้ไขใบจ่ายยา</h2>
        <form action="backeditprescript.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">
            <input type="hidden" name="idt" value="<?= htmlspecialchars($idt); ?>">
            <!-- ข้อมูลผู้ป่วย -->
            <div class="card mb-4">
                <div class="card-header">ข้อมูลผู้รับบริการ</div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="protname" class="col-sm-2 col-form-label">โปรแกรม:</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" name="protname" value="<?= htmlspecialchars($prot_name); ?>" readonly>
                        </div>
                        <label for="Cus_fname" class="col-sm-2 col-form-label">ชื่อ-นามสกุล:</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($_GET['name'] ?? ''); ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">รายละเอียดใบจ่ายยา</div>
                <div class="card-body">
                    <div id="medicine-container">
                        <?php foreach ($prescriptionItems as $item): ?>
                            <div class="medicine-item">
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">ประเภทยา:</label>
                                    <div class="col-sm-4 dropdown-container">
                                        <select class="form-control med-type-filter">
                                            <option value="">ทั้งหมด</option>
                                            <?php foreach ($medTypes as $type): ?>
                                                <option value="<?= htmlspecialchars($type); ?>"><?= htmlspecialchars($type); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">ชื่อยา:</label>
                                    <div class="col-sm-4 dropdown-container">
                                        <select class="form-control medicine-select" name="medicines[]" required>
                                            <option value="">เลือกยา</option>
                                            <?php foreach ($medicines as $medicine): ?>
                                                <option value="<?= htmlspecialchars($medicine['Med_id']); ?>"
                                                    data-name="<?= htmlspecialchars($medicine['Med_name']); ?>"
                                                    data-type="<?= htmlspecialchars($medicine['Tmed_type']); ?>"
                                                    data-price="<?= htmlspecialchars($medicine['Med_price']); ?>"
                                                    <?= ($medicine['Med_name'] == $item['Prel_name']) ? 'selected' : ''; ?>>
                                                    <?= htmlspecialchars($medicine['Med_name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <label class="col-sm-2 col-form-label">จำนวน:</label>
                                    <div class="col-sm-4">
                                        <input type="number" class="form-control quantity" name="quantities[]" value="<?= htmlspecialchars($item['Prel_qty']); ?>" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">ราคา:</label>
                                    <div class="col-sm-4">
                                        <input type="text" class="form-control price" name="prices[]" value="<?= htmlspecialchars($item['Prel_price']); ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">ราคารวม:</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control price" name="totalprice" value="<?= htmlspecialchars($prescriptionItems[0]['Pre_totalp']); ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-secondary" id="add-medicine">เพิ่มยา</button>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-success">แก้ไข</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function calculateTotalPrice() {
            let totalPrice = 0;

            document.querySelectorAll('.medicine-item').forEach(item => {
                const quantity = parseInt(item.querySelector('.quantity').value) || 0;
                const pricePerUnit = parseFloat(item.querySelector('.medicine-select').selectedOptions[0].getAttribute('data-price')) || 0;

                const subTotal = quantity * pricePerUnit;
                item.querySelector('.price').value = subTotal.toFixed(2);

                totalPrice += subTotal;
            });

            document.querySelector('input[name="totalprice"]').value = totalPrice.toFixed(2);
        }

        document.addEventListener('change', function(event) {
            if (event.target.matches('.medicine-select') || event.target.matches('.quantity')) {
                calculateTotalPrice();
            }
        });
    </script>
    <script>
        document.getElementById('add-medicine').onclick = function() {
            const container = document.getElementById('medicine-container');
            const newItem = document.createElement('div');
            newItem.className = 'medicine-item';
            newItem.innerHTML = `
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">ประเภทยา:</label>
                <div class="col-sm-4 dropdown-container">
                    <select class="form-control med-type-filter" onchange="filterMedicines(this)">
                        <option value="">ทั้งหมด</option>
                        <?php foreach ($medTypes as $type): ?>
                            <option value="<?= htmlspecialchars($type); ?>"><?= htmlspecialchars($type); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">ชื่อยา:</label>
                <div class="col-sm-4 dropdown-container">
                    <select class="form-control medicine-select" name="medicines[]" required>
                        <option value="">เลือกยา</option>
                        <?php foreach ($medicines as $medicine): ?>
                            <option value="<?= htmlspecialchars($medicine['Med_id']); ?>"
                                data-name="<?= htmlspecialchars($medicine['Med_name']); ?>"
                                data-type="<?= htmlspecialchars($medicine['Tmed_type']); ?>"
                                data-price="<?= htmlspecialchars($medicine['Med_price']); ?>">
                                <?= htmlspecialchars($medicine['Med_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <label class="col-sm-2 col-form-label">จำนวน:</label>
                <div class="col-sm-4">
                    <input type="number" class="form-control quantity" name="quantities[]" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">ราคา:</label>
                <div class="col-sm-4">
                    <input type="text" class="form-control price" name="prices[]" readonly>
                </div>
            </div>
        `;
            container.appendChild(newItem);
        };

        document.addEventListener('change', function(event) {
            if (event.target.matches('.medicine-select')) {
                const selectedOption = event.target.selectedOptions[0];
                const priceInput = event.target.closest('.medicine-item').querySelector('.price');
                priceInput.value = selectedOption.getAttribute('data-price') || 0;
                calculateTotalPrice(); // คำนวณราคาใหม่
            }

            if (event.target.matches('.quantity')) {
                calculateTotalPrice(); // คำนวณราคาใหม่
            }
        });
    </script>
    <script>
    // ฟังก์ชันกรองรายการยา
    function filterMedicines(typeSelect) {
        const type = typeSelect.value; // ประเภทยาที่เลือก
        const medicineSelect = typeSelect.closest('.medicine-item').querySelector('.medicine-select'); // ช่องเลือกชื่อยา

        // ทำให้ยาทั้งหมดถูกซ่อนและโชว์ตามประเภทยา
        Array.from(medicineSelect.options).forEach(option => {
            if (type === "" || option.getAttribute('data-type') === type) {
                option.style.display = ''; // แสดงยาที่ตรงกับประเภท
            } else {
                option.style.display = 'none'; // ซ่อนยาที่ไม่ตรงกับประเภท
            }
        });

        // รีเซ็ตช่องเลือกชื่อยา
        medicineSelect.value = "";
        medicineSelect.dispatchEvent(new Event('change'));
    }

    // กรณีที่มีการเลือกประเภทของยาในตอนเริ่มต้นหรือเปลี่ยน
    document.addEventListener('change', function(event) {
        if (event.target.matches('.med-type-filter')) {
            filterMedicines(event.target);
        }
    });
</script>

</body>

</html>