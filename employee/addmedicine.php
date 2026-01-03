<?php
include("navbar.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>stockMedicine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="">
</head>

<body>


    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;

        }

        .stockmed {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-left: 400px;
            width: 80%;
            max-width: 900px;
        }

        h1 {
            text-align: left;
            margin-top: 20px;
            margin-bottom: 20px;
            font-size: 30px;
        }

        label {
            margin-bottom: 5px;
        }

        input,
        textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100px;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            background-color: #28a745;
            color: #fff;
            transition: background-color 0.3s;
            margin-top: 20px;
        }

        button:hover {
            background-color: #218838;
        }
    </style>
    <style>
         form {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
            width: 48%;
        }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    .form-group select {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #007bff;
      font-size: 16px;
      box-sizing: border-box;
      /* Ensure padding and border are included in the total width */
    }
  </style>
    <div class="stockmed">
        <h1>เพิ่มยาในคลัง</h1>
        <form action="backaddmedicine.php" method="post" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="med_code">รหัสยา:</label>
                <input type="text" id="med_code" name="code" class="form-control" required>
                <div class="invalid-feedback">กรุณากรอกรหัสยา</div>
            </div>
            <div class="form-group">
                <label for="med_name">ชื่อยา:</label>
                <input type="text" id="med_name" name="name" class="form-control" required>
                <div class="invalid-feedback">กรุณากรอกชื่อยา</div>
            </div>
            
            <div class="form-group">
                    <?php
                    include("conect.php");
                        $sql = "SELECT * FROM typemed 
                         ";
                if ($result = $conn->query($sql)) {
                    echo '<div class="form-group"  style="width: 100%;">';
                    echo '<label for="Med_type">ประเภทยา:</label>';
                    echo '<select id="Med_type" name="type">';

                    // วนลูปข้อมูลและสร้างตัวเลือก
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value=" . $row['Tmed_id'] . ">" . $row['Tmed_type'] . "</option>";
                    }

                    echo "</select>";
                    echo "</div>";
                    $result->free();
                } else {
                    echo "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $conn->error;
                }

                // ปิดการเชื่อมต่อ
                $conn->close();
                ?>
            </div>
            <div class="form-group">
                <label for="med_brand">ยี่ห้อยา:</label>
                <input type="text" id="med_brand" name="brand" class="form-control" required>
                <div class="invalid-feedback">กรุณากรอกยี่ห้อยา</div>
            </div>
            <div class="form-group">
                <label for="med_desc">รายละเอียด:</label>
                <textarea id="med_desc" name="detail" class="form-control" required></textarea>
                <div class="invalid-feedback">กรุณากรอกรายละเอียด</div>
            </div>
            <div class="form-group">
                <label for="med_qty">จำนวน:</label>
                <input type="number" id="med_qty" name="qty" class="form-control" required min="1">
                <div class="invalid-feedback">กรุณากรอกจำนวนเป็นตัวเลขที่มากกว่า 0</div>
            </div>
            <div class="form-group">
                <label for="med_price">ราคา:</label>
                <input type="number" id="med_price" name="price" class="form-control" required step="0.01" min="0">
                <div class="invalid-feedback">กรุณากรอกราคาเป็นตัวเลขที่มากกว่า 0</div>
            </div>
            <div class="form-group">
                <label for="med_lot">ล็อตยา:</label>
                <input type="text" id="med_lot" name="lot" class="form-control" required>
                <div class="invalid-feedback">กรุณากรอกล็อตยา</div>
            </div>
            <div class="form-group">
                <label for="med_exp">วันหมดอายุ:</label>
                <input type="date" id="med_exp" name="dateexp" class="form-control" required>
                <div class="invalid-feedback">กรุณากรอกวันหมดอายุ</div>
            </div>
            <div class="form-group">
                
            </div>
            <div class="button">
                <button type="submit" class="btn btn-success mx-2">เพิ่มข้อมูล</button>
                <button type="reset" class="btn btn-danger mx-2" onclick="window.location.href='mmed.php'">ยกเลิก</button>
            </div>
        </form>
    </div>
    </div>
    </div>
    </div>
    </div>
<!-- เช็คฟิดว่าเป็นตัวเลขหรือไม่ ถ้าไม่กรอกไม่ได้ ตรวจสอบว่าฟิลด์ถูกต้องหรือไม่  -->
    <script>
        function validateForm() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input, select, textarea');
            let valid = true;

            inputs.forEach(input => {
                if (!input.checkValidity()) {
                    input.classList.add('is-invalid');
                    valid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            return valid;
        }

        document.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('input', () => {
                input.classList.remove('is-invalid');
            });
        });
        document.querySelector('form').addEventListener('submit', function(event) {
           
           var qty = document.getElementById('med_qty').value;
           var price = document.getElementById('med_price').value;

           if (qty < 1 || isNaN(qty)) {
               alert('กรุณาใส่จำนวนที่ถูกต้อง');
               event.preventDefault(); 
           }

           if (price < 0 || isNaN(price)) {
               alert('กรุณาใส่ราคาที่ถูกต้อง');
               event.preventDefault(); 
           }
       });
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    </div>
</body>

</html>
</form>
</div>
</body>

</html>