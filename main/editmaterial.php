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
    <div class="stockmed">
        <h1>แก้ไขข้อมูลวัสดุ</h1>
        <form action="backeditematerial.php" method="post">
            <div class="form-group">
                <label for="med_code">รหัสวัสดุ:</label>
                <input type="text" name="code"  value="<?= $_GET['id']; ?>">
            </div>
            <div class="form-group">
                <label for="med_name">ชื่อวัสดุ:</label>
                <input type="text" name="name" value="<?= $_GET['name']; ?>">
            </div>
            <div class="form-group">
                <label for="med_type">ประเภทวัสดุ:</label>
                <input type="text" name="type" value="<?= $_GET['type']; ?>">
            </div>
            <div class="form-group">
                <label for="med_desc">รายละเอียด:</label>
                <input type="text" name="detail" value="<?= $_GET['detail']; ?>"></input>
            </div>
            <div class="form-group">
                <label for="med_qty">จำนวน:</label>
                <input type="number" name="qty" value="<?= $_GET['qty']; ?>" >
            </div>
            <div class="form-group">
                <label for="med_price">ราคา:</label>
                <input type="number" step="1.00" id="price" name="price"  value="<?= $_GET['price']; ?>">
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