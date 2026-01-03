<?php
include("conect.php");
include("navbar.php");

// รับข้อมูลรายการที่เลือก
$selectedItems = $_POST['selectedItems'] ?? [];

if (empty($selectedItems)) {
    echo "ไม่มีรายการที่เลือก";
    exit;
}

$items = [];
foreach ($selectedItems as $item) {
    list($prot_id, $cus_id, $treat_id) = explode('|', $item);
    $items[] = ['Prot_id' => $prot_id, 'Cus_id' => $cus_id, 'Treat_id' => $treat_id];
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าคำนวณการชำระเงิน - คลินิกเสริมความงาม</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .pay {
            max-width: 1000px;
            margin-left: 400px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .additional-item {
            margin-bottom: 15px;
        }

        .qr-code {
            margin-top: 20px;
            text-align: center;
        }
        .dropdown-container {
        position: relative;
        width: 100%;
     
    }

    .dropdown-container select {
        width: 100%;
        height: 40px;
        padding: 10px;
        appearance: none;
        /* Hides the default arrow */
        -webkit-appearance: none;
        -moz-appearance: none;
    }

    .dropdown-container::after {
        content: 'v'; /* Using 'v' for the down arrow */
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none; /* Prevents clicking the arrow */
            font-size: 14px; /* Adjust size of the 'v' */
            color: #666; /* Adjust color of the 'v' */
    }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
</head>

<body>
    <div class="pay">
        <h1 class="text-center">หน้าคำนวณการชำระเงิน</h1>
        <form id="paymentForm" method="POST" action="backaddpay.php">
            <?php foreach ($items as $item): ?>
                <?php
                $prot_id = $item['Prot_id'];
                $cus_id = $item['Cus_id'];
                $treat_id = $item['Treat_id'];
                $query = "SELECT Prot_name, Prot_price FROM programtreat WHERE Prot_id = '$prot_id'";
                $result = $conn->query($query);
                $program = $result->fetch_assoc();
                ?>
                <input type="hidden" name="items[<?= $prot_id ?>][Cus_id]" value="<?= htmlspecialchars($cus_id) ?>">
                <input type="hidden" name="items[<?= $prot_id ?>][Prot_id]" value="<?= htmlspecialchars($prot_id) ?>">
                <input type="hidden" name="items[<?= $prot_id ?>][Treat_id]" value="<?= htmlspecialchars($treat_id) ?>">
                <input type="hidden" name="items[<?= $prot_id ?>][price]" value="<?= htmlspecialchars($program['Prot_price']) ?>">
                <div class="card mb-4">
                    <div class="card-header"><?= htmlspecialchars($program['Prot_name']) ?></div>
                    <div class="card-body">
                        <p>ราคา: <?= htmlspecialchars($program['Prot_price']) ?> บาท</p>
                    </div>
                </div>
            <?php endforeach; ?>
            <div id="additionalItems">
                <h4>รายการที่ต้องจ่ายเพิ่มเติม</h4>
                <!-- รายการจะถูกเพิ่มที่นี่ -->
            </div>
            <button type="button" id="addItemButton" class="btn btn-secondary mt-3">เพิ่มรายการ</button>

            <div class="form-group">
                <label for="totalAmount">ราคาโปรแกรม </label>
                <input type="number" id="totalAmount" name="totalAmount" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="grandTotal">ยอดรวมทั้งหมด</label>
                <input type="text" id="grandTotal" name="grandTotal" class="form-control" readonly>
            </div>

            <div class="form-group">
                <label for="paidAmount">ยอดที่ชำระ</label>
                <input type="number" id="paidAmount" name="paidAmount" class="form-control" placeholder="กรอกยอดที่ชำระแล้ว" required>
            </div>

            <div class="form-group">
                <label for="paymentMethod">วิธีการชำระเงิน</label>
                <div class="dropdown-container">
                    <select id="paymentMethod" name="paymentMethod" class="form-control">
                        <option value="">เลือกวิธีการชำระเงิน</option>
                        <option value="โอนผ่านธนาคาร">โอนผ่านธนาคาร</option>
                        <option value="เงินสด">เงินสด</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="dateTime">วันที่และเวลา</label>
                <input type="formatted DateTime" id="dateTime" name="dateTime" class="form-control" required>
            </div>



            <button type="submit" class="btn btn-success">บันทึกการชำระเงิน</button>
        </form>


    </div>

    <script>
        // ตั้งค่าวันที่และเวลาให้กับ input เมื่อโหลดหน้า
        document.addEventListener('DOMContentLoaded', setCurrentDateTime);

        function setCurrentDateTime() {
            const dateTimeInput = document.getElementById('dateTime');
            const now = new Date();

            // ตั้งค่าวันที่เป็นวันที่ปัจจุบัน และเวลาเป็นเวลาปัจจุบัน
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0'); // +1 เนื่องจากเดือนเริ่มต้นที่ 0
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');

            // สร้างค่าที่จะแสดงใน input
            const formattedDateTime = `${year}-${month}-${day} เวลา: ${hours}:${minutes}`;
            dateTimeInput.value = formattedDateTime;
        }

        // เพิ่มรายการใหม่
        function updateTotals() {
            const totalAmount = parseFloat(document.getElementById('totalAmount').value) || 0;
            const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;

            let additionalTotal = 0;
            const additionalItems = document.querySelectorAll('.additional-item');
            additionalItems.forEach(item => {
                const amountInput = item.querySelector('.item-amount');
                const amount = parseFloat(amountInput.value) || 0;
                additionalTotal += amount;
            });

            const grandTotal = totalAmount + additionalTotal;
            document.getElementById('grandTotal').value = grandTotal.toFixed(2); // แสดงยอดรวม
        }

        // เพิ่มรายการใหม่
        document.getElementById('addItemButton').addEventListener('click', function() {
            const itemId = Date.now(); // ใช้ timestamp เพื่อให้แน่ใจว่าเป็นเอกลักษณ์
            const newItem = `
            <div class="form-group additional-item" id="item-${itemId}">
                <input type="text" name="additionalItems[${itemId}][description]" class="form-control item-description" placeholder="คำอธิบายรายการ" required>
                <input type="number" name="additionalItems[${itemId}][amount]" class="form-control item-amount mt-2" placeholder="ยอดเงิน" required>
            </div>
        `;
            document.getElementById('additionalItems').insertAdjacentHTML('beforeend', newItem);

            // เพิ่ม listener สำหรับ input ของ amount
            document.querySelector(`input[name="additionalItems[${itemId}][amount]"]`).addEventListener('input', updateTotals);

            // เรียกใช้การคำนวณยอดรวมเมื่อมีการเพิ่มรายการ
            updateTotals();
        });

        // เรียกใช้การคำนวณยอดรวมเมื่อมีการเปลี่ยนแปลง totalAmount และ paidAmount
        document.getElementById('totalAmount').addEventListener('input', updateTotals);
        document.getElementById('paidAmount').addEventListener('input', updateTotals);
    </script>

</body>

</html>