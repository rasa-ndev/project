<?php
include("navbar.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลประเภทการรักษา</title>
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
            max-width: 800px;
            
           
        }

        h1 {
            text-align: left;
            margin-top: 20px;
            margin-bottom: 20px;
            font-size: 30px;
        }

        form {
            /* display: flex; */
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
            width: 100%;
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
            width: 120px;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            background-color: #00bfa5 ;
           
            transition: background-color 0.3s;
            margin-top: 20px;
        }

        button:hover {
            background-color:#00bfa5;
        }
    </style>
    <div class="typet">
        <h1>แก้ไขข้อมูลประเภทการรักษา</h1>
        <form action="backedittypet.php" method="post" >
        <input type="hidden" name="id" value="<?= $_GET['id']; ?>">
            <div class="form-group">
                <label for="typet_name">ชื่อประเภทการรักษา:</label>
                <input type="text"  name="name" value="<?= $_GET['name']; ?>">
            </div>
            <div class="form-group">
                <label for="typet_det">รายละเอียด:</label>
                <input type="text"  name="detail" value="<?= $_GET['detail']; ?>">
            </div>
           
            <div class="form-group">
                <label for="typet_price">ราคา:</label>
                <input type="number" step="1.00" id="price" name="price"  value="<?= $_GET['price']; ?>">
            </div>
            <div class="form-group">
                <label for="typet_round">รอบการักษา:</label>
                <input type="text" id="round" name="round"  value="<?= $_GET['round']; ?>">
            </div>

            <div class="button" style="justify-content: center;">
                <button type="submit" class="btn btn-success mx-2">แก้ไขข้อมูล</button>
                <button type="reset" class="btn btn-danger mx-2" onclick="window.location.href='package.php'">ยกเลิก</button>
            </div>


        </form>
    </div>
</body>

</html>
</form>
</div>
</body>

</html>