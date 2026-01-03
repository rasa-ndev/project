<?php
include("navbar.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลประเภทการรักษา</title>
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


        .typet {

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
            background-color: #28a745;
            color: #fff;
            transition: background-color 0.3s;
            margin-top: 20px;
        }

        button:hover {
            background-color: #218838;
        }
    </style>
    <div class="typet">
        <h1>เพิ่มข้อมูลประเภทการรักษา</h1>
        <form action="backaddtypet.php" method="post">
            <div class="form-group">
                <label for="typet">ชื่อประเภทการรักษา</label required>
                <input type="text" name="name">
            </div>
            <div class="form-group">
                <label for="typet_datail">รายละเอียด</label>
                <textarea name="detail"></textarea>
            </div>
            <div class="form-group">
                <label for="pro_type">ประเภท</label>
                <input type="text" id="type" name="type" value="การรักษาปกติ" style="height: 45px;" readonly required>
            </div>
            <div class="form-group">
                <label for="medpro">ยาที่ใช้ในโปรแกรมนี้</label>
                <textarea id="medpro" name="medpro"></textarea>
            </div>
            <div class="form-group">
                <label for="typet_price">ราคา</label>
                <input type="number" step="1.00" id="price" name="price" required>
            </div>
            <div class="form-group">
                <label for="round">รอบการรักษา</label>
                <input type="text"  id="round" name="round" required>
            </div>
            <div class="form-group"></div>
            <div class="button" style="justify-content: center;">
                <button type="submit" class="btn btn-success mx-2">เพิ่มข้อมูล</button>
                <button type="reset" class="btn btn-danger mx-2" onclick="window.location.href='package.php'">ยกเลิก</button>
            </div>
        </form>


        </form>
    </div>
</body>

</html>
</form>
</div>
</body>

</html>