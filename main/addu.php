<?php
include("navbar.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="addu.css">
</head>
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
        margin-right: 20px;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none; /* Prevents clicking the arrow */
            font-size: 14px; /* Adjust size of the 'v' */
            color: #666; /* Adjust color of the 'v' */
    }
</style>

<body>
    <div class="container ">

        <div class="col-fp-8">
            <div class="card mt-5">
                <h2 style="font-size: 30px;  margin-top:20px; padding: 20px;">เพิ่มข้อมูลผู้ใช้</h2>
                <div class="card-body">
                    <form method="POST" action="backadduser.php" enctype="multipart/form-data">
                        <div class="form-group row">
                            <label for="number" class="col-sm-3 col-form-label">เลขที่ใบอนุญาติ</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="number" name="number" placeholder="xxx-xx" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="firstName" class="col-sm-3 col-form-label">ชื่อ</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="fName" name="fName" placeholder="ชื่อ" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lastName" class="col-sm-3 col-form-label">นามสกุล</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="lName" name="lName" placeholder="นามสกุล" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="username" class="col-sm-3 col-form-label">ชื่อผู้ใช้</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="username" name="username" placeholder="ชื่อผู้ใช้" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="password" class="col-sm-3 col-form-label">**รหัสผ่าน</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="password" name="password" placeholder="รหัสผ่าน" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="position" class="col-sm-3 col-form-label">ตำแหน่ง</label>
                            <div class="col-sm-9 dropdown-container">
                                <select class="form-control" name="position">
                                    <option value="">เลือกตำแหน่ง</option>
                                    <option value="1">แพทย์</option>
                                    <option value="2">เจ้าหน้าที่คลินิก</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="phone" class="col-sm-3 col-form-label">เบอร์โทรศัพท์</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="xxx-xxx-xxxx" required
                                    maxlength="10" oninput="this.value=this.value.replace(/[^0-9-]/g,'');">
                                <div class="invalid-feedback">กรุณากรอกเบอร์โทรศัพท์</div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="email" class="col-sm-3 col-form-label">อีเมล</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="email" name="email" placeholder="xxxx@gmail.com" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="address" class="col-sm-3 col-form-label">ที่อยู่</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="address" name="address" placeholder="รายละเอียดที่อยู่" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="birth" class="col-sm-3 col-form-label">วันเดือนปีเกิด</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="birth" name="birth" placeholder="dd/mm/yyyy" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="gender" class="col-sm-3 col-form-label">เพศ</label>
                            <div class="col-sm-9 dropdown-container">
                                <select class="form-control" id="gender" name="gender">
                                    <option> เลือกเพศ</option>
                                    <option>หญิง</option>
                                    <option>ชาย</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="image" class="col-sm-3 col-form-label">**อัพโหลดรูปภาพ</label>
                            <input type="file" id="fileToUpload" name="fileToUpload" class="form-control">
                        </div>
                        <div class="custom-btn">
                            <button type="submit" class="btn btn-success mx-2">เพิ่มข้อมูล</button>
                            <button type="button" class="btn btn-danger mx-2" onclick="window.location.href='user.php'">ยกเลิก</button>

                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

</body>

</html>