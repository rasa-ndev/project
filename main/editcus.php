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
    <link rel="stylesheet" href="addc.css">
</head>
<style>
    body {
        font-family: Arial, sans-serif;
    }

    .formcus {
        max-width: 1000px;
        margin-left: 300px;
        background-color: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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

<body>

    <div class="formcus">
        <h2 style="font-size: 30px;  margin-top:20px; padding: 20px;">แก้ไขข้อมูลส่วนบุคคคล</h2>
        <div class="card-body">
            <form method="POST" action="beditcus.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $_GET['id']; ?>">
                <div class="form-group row">
                    <label for="firstName" class="col-sm-3 col-form-label">ชื่อ</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="fName" value="<?= $_GET['fname']; ?>">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="lastName" class="col-sm-3 col-form-label">นามสกุล</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="lName" value="<?= $_GET['lname']; ?>">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="date" class="col-sm-3 col-form-label">วันเข้ารับบริการ</label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" name="date" value="<?= $_GET['date']; ?>" min="<?= date('Y-m-d'); ?>">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="gender" class="col-sm-3 col-form-label">เพศ</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="gender" value="<?= $_GET['gender']; ?>">
                            <option>หญิง</option>
                            <option>ชาย</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="address" class="col-sm-3 col-form-label">ที่อยู่</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="address" value="<?= $_GET['address']; ?>">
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
                    <label for="weight" class="col-sm-3 col-form-label">น้ำหนัก</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input type="text" class="form-control" id="weight" name="weight" placeholder="00" required maxlength="3" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                            <span class="input-group-text">kg</span>
                        </div>
                        <div class="invalid-feedback">กรุณากรอกน้ำหนักเป็นตัวเลข</div>
                    </div>

                    <label for="height" class="col-sm-3 col-form-label">ส่วนสูง</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input type="text" class="form-control" id="height" name="height" placeholder="000" required maxlength="3" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                            <span class="input-group-text">cm</span>
                        </div>
                        <div class="invalid-feedback">กรุณากรอกส่วนสูงเป็นตัวเลข</div>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="blood" class="col-sm-3 col-form-label">กรุ๊ปเลือด</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="blood" required>
                            <option>A</option>
                            <option>B</option>
                            <option>O</option>
                            <option>AB</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="additionalInfo" class="col-sm-3 col-form-label">รายละเอียดเพิ่มเติม</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="detail" name="detail" placeholder="รายละเอียดเพิ่มเติม"></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="allergic" class="col-sm-3 col-form-label">**ประวัติการแพ้ยา</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="allergic" name="allergic" placeholder="แพ้ยาหรือไม่" required></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="disease" class="col-sm-3 col-form-label">**โรคประจำตัว</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="disease" name="disease" placeholder="มีโรคประจำตัวหรือไม่" required></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="image" class="col-sm-3 col-form-label">**อัพโหลดรูปภาพ</label>
                    <input type="file" name="fileToUpload" class="form-control">
                </div>
                <div class="custom-btn">
                    <button type="submit" class="btn btn-success mx-2">แก้ไขข้อมูล</button>
                    <button type="button" class="btn btn-danger mx-2" onclick="window.location.href='customer.php'">ยกเลิก</button>
                </div>
            </form>
        </div>
    </div>
    </div>
    </div>
    </div>

</body>

</html>
