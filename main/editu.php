<?php

include("navbar.php");

$id = isset($_GET['id']) ? $_GET['id'] : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="editu.css">
</head>

<body>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h1 {
            font-size: 10px;

        }

        .card {

            margin: 100px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 1000px;
        }

        .card-header {

            color: black;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .custom-btn {
            padding: 0.95rem 1.5rem;
            /* Adjust padding as needed */
            font-size: 80 px;
            /* Adjust font size as needed */
        }
    </style>
    <div class="container ">
        <div class="col-fp-8">
            <div class="card mt-5">
                <h2 style="font-size: 30px;  margin-top:20px; padding: 20px;">แก้ไขข้อมูลผู้ใช้</h2>
                <div class="card-body">
                    <form method="POST" action="backedituser.php" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $_GET['id']; ?>">
                        <div class="form-group row">
                            <label for="firstName" class="col-sm-3 col-form-label">ชื่อ</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="fname" placeholder="ชื่อ" value="<?= $_GET['fname']; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lastName" class="col-sm-3 col-form-label">นามสกุล</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="lname" placeholder="นามสกุล" value="<?= $_GET['lname']; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lastName" class="col-sm-3 col-form-label">ชื่อผู้ใช้</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="username" placeholder="ชื่อผู้ใช้" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lastName" class="col-sm-3 col-form-label">รหัสผ่าน</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="password" placeholder="รหัสผ่าน" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="phone" class="col-sm-3 col-form-label">เบอร์โทรศัพท์</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="phone" value="<?= $_GET['phone']; ?>" required
                                    maxlength="10" oninput="this.value=this.value.replace(/[^0-9-]/g,'');">
                                <div class="invalid-feedback">กรุณากรอกเบอร์โทรศัพท์</div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="email" class="col-sm-3 col-form-label">อีเมล</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="email" value="<?= $_GET['email']; ?>" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="address" class="col-sm-3 col-form-label">ที่อยู่</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="address" value="<?= $_GET['address']; ?>" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="image" class="col-sm-3 col-form-label">**อัพโหลดรูปภาพ</label>
                            <input type="file" name="fileToUpload" class="form-control">
                        </div>

                        <div class="custom-btn">
                            <button type="submit" class="btn btn-success mx-2">แก้ไขข้อมูล</button>
                            <button type="button" class="btn btn-danger mx-2" onclick="window.location.href='user.php'">ยกเลิก</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

</body>

</html>