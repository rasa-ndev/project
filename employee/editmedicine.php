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
    <link rel="stylesheet" href="matstock.css">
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
            width: 150px;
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
            width: 45%;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group select {
            width: 100%;
            height: 50px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #007bff;
            font-size: 16px;
            box-sizing: border-box;
            /* Ensure padding and border are included in the total width */
        }
    </style>
    <div class="stockmed">
        <h1>แก้ไขคลังยา</h1>
        <form action="backeditemedicine.php" method="post">
            <div class="form-group">
                <label for="med_code">รหัสยา:</label>
                <input type="text" name="code" value="<?= $_GET['id']; ?>">
            </div>
            <div class="form-group">
                <label for="med_name">ชื่อยา:</label>
                <input type="text" name="name" value="<?= $_GET['name']; ?>">
            </div>
            <div class="form-group">
                <?php
                include("conect.php");

                // ตรวจสอบว่ามีค่า tid ถูกส่งมาจาก URL หรือไม่
                $tid = isset($_GET['tid']) ? $_GET['tid'] : '';

                // ดึงข้อมูลประเภทยา
                $sql = "SELECT * FROM typemed";

                if ($result = $conn->query($sql)) {
                    echo '<label for="type">ประเภทยา:</label>';
                    echo '<select id="type" name="type" class="form-control" required>';
                    // วนลูปข้อมูลและสร้างตัวเลือก
                    while ($row = $result->fetch_assoc()) {
                        // ตั้งค่า selected หาก ID ตรงกัน
                        $selected = ($row['Tmed_id'] == $tid) ? 'selected' : '';
                        echo "<option value=\"" . $row['Tmed_id'] . "\" $selected>" . $row['Tmed_type'] . "</option>";
                    }
                    echo "</select>";
                    $result->free();
                } else {
                    echo "เกิดข้อผิดพลาดในการดึงข้อมูล: ";
                }
                // ปิดการเชื่อมต่อ
                $conn->close();
                ?>
            </div>

            <div class="form-group">
                <label for="med_brand">ยี่ห้อยา:</label>
                <input type="text" name="brand" value="<?= $_GET['brand']; ?>">
            </div>
            <div class="form-group">
                <label for="med_desc">รายละเอียด:</label>
                <input type="text" name="detail" value="<?= $_GET['detail']; ?>"></input>
            </div>
            <div class="form-group">
                <label for="med_qty">จำนวน:</label>
                <input type="number" name="qty" value="<?= $_GET['qty']; ?>">
            </div>
            <div class="form-group">
                <label for="med_price">ราคา:</label>
                <input type="number" step="1.00" id="price" name="price" value="<?= $_GET['price']; ?>">
            </div>
            <div class="form-group">
                <label for="med_lot">ล็อตยา:</label>
                <input type="text" id="lot" name="lot" value="<?= $_GET['lot']; ?>">
            </div>



            <div class="button" style="justify-content: center;">
                <button type="submit" class="btn btn-success mx-2">แก้ไขข้อมูล</button>
                <button type="reset" class="btn btn-danger mx-2">ยกเลิก</button>
            </div>
        </form>

    </div>
</body>

</html>
</form>
</div>
</body>

</html>