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
    <div class="formcus">
        <h2 style="font-size: 30px; margin-top: 20px; padding: 20px;">เพิ่มข้อมูลส่วนบุคคล</h2>
        <div class="card-body">
            <form method="POST" action="baddcus.php" enctype="multipart/form-data" onsubmit="return validateForm('โปรดกรอกข้อมูลให้ถูกต้อง')">
                <div class="form-group row">
                    <label for="fName" class="col-sm-3 col-form-label">ชื่อ</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="fName" name="fName" placeholder="ชื่อ" required pattern="[A-Za-zก-์]+">
                        <div class="invalid-feedback">กรุณากรอกชื่อเป็นตัวอักษรเท่านั้น</div>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="lName" class="col-sm-3 col-form-label">นามสกุล</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="lName" name="lName" placeholder="นามสกุล" required pattern="[A-Za-zก-์]+">
                        <div class="invalid-feedback">กรุณากรอกนามสกุลเป็นตัวอักษรเท่านั้น</div>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="date" class="col-sm-3 col-form-label">วันเข้ารับบริการ</label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" id="date" name="date" required>
                        <div class="invalid-feedback">กรุณากรอกวันเข้ารับบริการ</div>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="gender" class="col-sm-3 col-form-label">เพศ</label>
                    <div class="col-sm-9">
                        <div class="dropdown-container">
                            <select class="form-control" name="gender" required>
                                <option value="">เลือกเพศ</option>
                                <option>หญิง</option>
                                <option>ชาย</option>
                            </select>
                            <div class="invalid-feedback">กรุณาเลือกเพศ</div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="address" class="col-sm-3 col-form-label">ที่อยู่</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="address" name="address" placeholder="ที่อยู่" required>
                        <div class="invalid-feedback">กรุณากรอกที่อยู่</div>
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
                    <label for="weight" class="col-sm-3 col-form-label">น้ำหนัก</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input type="text" class="form-control" id="weight" name="weight" placeholder="00" required pattern="^\d{1,3}$" maxlength="3">
                            <span class="input-group-text">kg</span>
                        </div>
                        <div class="invalid-feedback">กรุณากรอกน้ำหนักเป็นตัวเลข</div>
                    </div>

                    <label for="height" class="col-sm-3 col-form-label">ส่วนสูง</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input type="text" class="form-control" id="height" name="height" placeholder="000" required pattern="^\d{1,3}$" maxlength="3">
                            <span class="input-group-text">cm</span>
                        </div>
                        <div class="invalid-feedback">กรุณากรอกส่วนสูงเป็นตัวเลข</div>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="blood" class="col-sm-3 col-form-label">กรุ๊ปเลือด</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="blood" required>
                            <option value="">เลือกกรุ๊ปเลือด</option>
                            <option>A</option>
                            <option>B</option>
                            <option>O</option>
                            <option>AB</option>
                        </select>
                        <div class="invalid-feedback">กรุณาเลือกกรุ๊ปเลือด</div>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="detail" class="col-sm-3 col-form-label">รายละเอียดเพิ่มเติม</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="detail" name="detail" placeholder="รายละเอียดเพิ่มเติม"></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="allergic" class="col-sm-3 col-form-label">**ประวัติการแพ้ยา</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="allergic" name="allergic" placeholder="แพ้ยาหรือไม่" required></textarea>
                        <div class="invalid-feedback">กรุณากรอกประวัติการแพ้ยา</div>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="disease" class="col-sm-3 col-form-label">**โรคประจำตัว</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="disease" name="disease" placeholder="มีโรคประจำตัวหรือไม่" required></textarea>
                        <div class="invalid-feedback">กรุณากรอกโรคประจำตัว</div>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="fileToUpload" class="col-sm-3 col-form-label">**อัพโหลดรูปภาพ</label>
                    <div class="col-sm-9">
                        <input type="file" id="fileToUpload" name="fileToUpload" class="form-control">
                    </div>
                </div>
                <div class="custom-btn">
                    <button type="submit" class="btn btn-success mx-2">เพิ่มข้อมูล</button>
                    <button type="button" class="btn btn-danger mx-2" onclick="window.location.href='customer.php'">ยกเลิก</button>
                </div>
            </form>
        </div>
    </div>
    </div>
    </div>
    </div>

    <script>
        // กำหนดวันที่ปัจจุบันเป็นค่า min และ value ของ input
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('date').setAttribute('min', today);
        document.getElementById('date').setAttribute('value', today);
    </script>


    <script>
        // กำหนดวันที่ปัจจุบันเป็นค่า min ของ input
        document.getElementById('date').setAttribute('min', new Date().toISOString().split('T')[0]);
    </script>
    <!-- ตรวจสอบว่าฟิลด์ถูกต้องหรือไม่ -->
    <script>
        function validateForm() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input, select, textarea');
            let valid = true;

            inputs.forEach(input => {
                if (!input.checkValidity()) {
                    input.classList.add('is-invalid');
                    valid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            return valid;
        }

        document.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('input', () => {
                input.classList.remove('is-invalid');
            });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>