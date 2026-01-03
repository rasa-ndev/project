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
    <style>
    .form-group {
      width: 100%;
      margin-bottom: 15px;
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
      color: #000;
      /* Ensure padding and border are included in the total width */
    }
  </style>
    <div class="stockmed">
        <h1>เพิ่มประเภทยา</h1>
        <form action="backaddtype.php" method="post" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="med_type">ประเภทยา</label>
                <input type="text" id="med_type" name="type" class="form-control" required>
                <div class="invalid-feedback">กรุณากรอกชื่อยา</div>
            </div>
           

            <div class="button">
                <button type="submit" class="btn btn-success mx-2">เพิ่มข้อมูล</button>
                <button type="reset" class="btn btn-danger mx-2" onclick="window.location.href='mmed.php'">ยกเลิก</button>
            </div>
        </form>
    </div>

  
</body>

</html>