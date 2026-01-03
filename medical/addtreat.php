<?php
include("conect.php");
include("navbar.php");

$idpro = $_GET['idpro'];

?>
<style>
    .treatment {
        max-width: 1000px;
        margin-left: 350px;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    h1 {
        font-size: 35px;
        margin-bottom: 20px;
        color: #333;
    }

    h3 {
        font-size: 20px;
        margin-bottom: 20px;
        color: #333;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        font-size: 16px;
        margin-bottom: 8px;
        color: #555;
    }

    input[type="text"],
    textarea,
    input[type="date"],
    input[type="file"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    textarea {
        height: 100px;
        resize: vertical;
    }

    button {
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        background-color: #198754;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        width: 20%;
        transition: background-color 0.3s;
    }

    button:hover {
        background-color: #20c997;
    }

    #imageComparison {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }

    .image-container {
        flex: 1;
        margin: 0 10px;
    }

    .image-container h2 {
        text-align: center;
        font-size: 20px;
        margin-bottom: 10px;
        color: #333;
    }

    .image-container img {
        max-width: 100%;
        height: auto;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .checkbox {
        gap: 20px;
        margin: 20px;
    }

    .checkbox label {
        margin-right: 20px;
        /* กำหนดระยะห่าง */
        margin-bottom: 10px;
        font-size: 20px;
    }
</style>

<div class="treatment">
    <h1>การรักษา</h1>
    <form id="uploadForm" method="POST" action="backaddtreat.php" enctype="multipart/form-data">
        <input type="hidden" name="idpro" value="<?= $_GET['idpro']; ?>">
        <input type="hidden" name="idcus" value="<?= $_GET['idcus']; ?>">
        <input type="hidden" name="iddoc" value="<?= $_GET['iddoc']; ?>">
        <input type="hidden" name="proname" value="<?= $_GET['proname']; ?>">
        <input type="hidden" name="name" value="<?= $_GET['name']; ?>">
        <input type="hidden" name="docname" value="<?= $_GET['docname']; ?>">
        <h3>ชื่อโปรแกรม:<?= $_GET['proname']; ?></h3>
        <h3>ชื่อลูกค้า:<?= $_GET['name']; ?></h3>
        <h3>ชื่อแพทย์:<?= $_GET['docname']; ?></h3>


        <label for="treatmentDescription">คำอธิบายการรักษา:</label>
        <textarea id="description" name="description" placeholder="กรอกรายละเอียดการรักษา" required></textarea>

        <label for="treatmentDate" class="col-sm-3 col-form-label">วันที่รับการรักษา</label>
        <div class="col-sm-9">
            <input type="date" class="form-control" id="date" name="date" required>
            <div class="invalid-feedback">กรุณากรอกวันเข้ารับบริการ</div>
        </div>

        <script>
            // กำหนดวันที่ปัจจุบันเป็นค่า min ของ input
            document.getElementById('date').setAttribute('min', new Date().toISOString().split('T')[0]);
        </script>

        <label for="image" class="col-sm-3 col-form-label">**รูปภาพ Before:</label>
        <input type="file" id="fileToUploadBefore" name="fileToUploadBefore" class="form-control" required>

        <label for="image" class="col-sm-3 col-form-label">**รูปภาพ After:</label>
        <input type="file" id="fileToUploadAfter" name="fileToUploadAfter" class="form-control" required>

        <label for="treatmentresults">ผลการรักษา:</label>
        <textarea id="results" name="results" placeholder="ผลการรักษา" required></textarea>

        <label><strong>** โปรดเลือก**</strong></label>
        <div class="checkbox">
            <label class="me-3">
                <input type="checkbox" id="receiveMedicine" name="medicineOption" value="รับยา">
                รับยา
            </label>
            <label>
                <input type="checkbox" id="noMedicine" name="medicineOption" value="ไม่รับยา">
                ไม่รับยา
            </label>
        </div>

        <button type="submit">บันทึกข้อมูล</button>
    </form>
</div>
<script>
    // กำหนดวันที่ปัจจุบันเป็นค่า min และ value ของ input
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').setAttribute('min', today);
    document.getElementById('date').setAttribute('value', today);

    // กำหนดวันที่ปัจจุบันเป็นค่า min ของ input
    document.getElementById('date').setAttribute('min', new Date().toISOString().split('T')[0]);
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const receiveMedicine = document.getElementById('receiveMedicine');
        const noMedicine = document.getElementById('noMedicine');

        // ทำให้เลือกได้เพียงหนึ่งตัวเลือก
        receiveMedicine.addEventListener('change', function() {
            if (this.checked) {
                noMedicine.checked = false;
            }
        });

        noMedicine.addEventListener('change', function() {
            if (this.checked) {
                receiveMedicine.checked = false;
            }
        });

        // Handle form submission
        const form = document.getElementById('medicineForm');
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            let selectedOption = '';

            if (receiveMedicine.checked) {
                selectedOption = 'รับยา';
            } else if (noMedicine.checked) {
                selectedOption = 'ไม่รับยา';
            }

            alert('คุณเลือก: ' + selectedOption);
        });
    });
</script>