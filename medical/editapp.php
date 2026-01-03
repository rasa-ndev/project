<?php
include("conect.php");
include("navbar.php");

$ida = $_GET['ida'];
$idc = $_GET['idc'];
$name = $_GET['name'];
$date = $_GET['date'];
$time = $_GET['time'];
$detail = $_GET['detail'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตารางนัดหมาย</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f9;
        }

        .editeapp {
            margin: 20px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 600px;
        }

        h1 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 20px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input[type="text"],
        input[type="date"],
        input[type="time"],
        select,
        button {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }

        input:focus,
        select:focus {
            border-color: #4CAF50;
            outline: none;
        }

        button {
            background-color: #4CAF50;
            width: 150px;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #45a049;
        }

        .cancel-button {
            background-color: #ec4f4f;
        }

        .cancel-button:hover {
            background-color: #d63939;
        }
    </style>
</head>

<body>
    <div class="editeapp">
        <h1>แก้ไขนัดหมาย</h1>
        <form id="appointmentForm" method="POST" action="backeditapp.php">
            <input type="hidden" name="ida" value="<?= htmlspecialchars($ida); ?>">
            <input type="hidden" name="idc" value="<?= htmlspecialchars($idc); ?>">
            <input type="text" name="name" value="<?= htmlspecialchars($name); ?>" required placeholder="ชื่อผู้ป่วย">
            <input type="date" name="date" value="<?= htmlspecialchars($date); ?>" required>
            <input type="time" name="time" value="<?= htmlspecialchars($time); ?>" required>
            <input type="text" name="detail" value="<?= htmlspecialchars($detail); ?>" placeholder="หมายเหตุ" required>

            <div class="form-group">
                <button type="submit" class="btn btn-success mx-2">แก้ไขข้อมูล</button>
                <button type="reset" class="btn btn-danger" onclick="window.location.href='appoint.php'">ยกเลิก</button>
            </div>
        </form>
    </div>
    <script src="script.js"></script>
</body>

</html>
