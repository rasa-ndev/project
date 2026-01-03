<?php
include("navbar.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสต๊อกอุปกรณ์</title>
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

        .stockmat {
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
            background-color: #00bfa5;

            transition: background-color 0.3s;
            margin-top: 20px;
        }

        button:hover {
            background-color: #00bfa5;
        }
    </style>
    <div class="stockmat">
        <h1>เพิ่มวัสดุในคลัง</h1>
        <form action="backaddmaterial.php" method="post">
            <div class="form-group">
                <label for="mat_code">รหัสวัสดุ:</label>
                <input type="text" name="code" id="mat_code" required>
            </div>
            <div class="form-group">
                <label for="mat_name">ชื่อวัสดุ:</label>
                <input type="text" name="name" id="mat_name">
            </div>
            <div class="form-group">
                <label for="mat_type">ประเภทยา:</label>
                <select id="mat_type" name="type" required style="height: 45px;">
                    <option value="">-- กรุณาเลือกประเภท --</option>
                    <option value="วัสดุฉีดยาและดูแลแผล">วัสดุฉีดยาและดูแลแผล</option>
                    <option value="อุปกรณ์ป้องกันการติดเชื้อ">อุปกรณ์ป้องกันการติดเชื้อ</option>
                    <option value="วัสดุอุปกรณ์อื่นๆ">วัสดุอุปกรณ์อื่นๆ</option>
                </select>
            </div>
            <div class="form-group">
                <label for="mat_det">รายละเอียด:</label>
                <textarea id="mat_det" name="detail"></textarea>
            </div>
            <div class="form-group">
                <label for="mat_qty">จำนวน:</label>
                <input type="number" name="qty" id="mat_qty" min="1" step="1" required>
            </div>
            <div class="form-group">
                <label for="mat_price">ราคา:</label>
                <input type="number" name="price" id="mat_price" min="0" step="0.01" required>
            </div>

            <div class="button" style="justify-content: center;">
                <button type="submit" class="btn btn-success mx-2">เพิ่มข้อมูล</button>
                <button type="reset" class="btn btn-danger mx-2" onclick="window.location.href='mmed.php'">ยกเลิก</button>
            </div>
        </form>

    </div>
    <!-- เช็คฟิดว่าเป็นตัวเลขหรือไม่ ถ้าไม่กรอกไม่ได้ -->
    <script>
        document.querySelector('form').addEventListener('submit', function(event) {
           
            var qty = document.getElementById('mat_qty').value;
            var price = document.getElementById('mat_price').value;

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

</body>

</html>
</form>
</div>
</body>

</html>