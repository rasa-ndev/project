<?php
include("conect.php");
include("navbar.php");

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="package.css">

    <style>
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }
    </style>
    <style>
        .horizontal-info {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .info-item {
            flex: 1;
            min-width: 200px;
        }

        .info-item label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .info-item div {
            color: #777;
        }

        .program-block {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            background-color: #f9f9f9;
            margin-bottom: 15px;
        }

        .showuser {

            justify-content: center;
            text-align: left;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .showuser label {
            font-weight: bold;
            margin-right: 10px;
            color: #555;
            margin-left: 15px;
        }

        .showuser div {
            color: #777;
        }

        h2 {
            margin-top: 5px;
            text-align: left;
            margin-left: 50px;
            font-size: 25px;
        }

        h1 {
            margin-top: 30px;
            margin-left: 20px;
            font-size: 25px;
        }

        form {
            margin-bottom: 20px;
        }
    </style>

</head>

<body style="margin: 0;">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .package {
            max-width: 1200px;
            margin-left: 300px;
            background-color: #fff;
            font-display: #000;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: left;
            font-size: 30px;
            color: #000;
        }

        .head {
            display: flex;
            margin-bottom: 20px;

        }


        .search-bar input {
            padding: 10px 20px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-left: 10px;
        }

        .btn-icon {
            background-color: #f0f0f0;
            /* สีพื้นหลังเริ่มต้น */
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            outline: none;
            border-radius: 5px;

        }

        .btn-icon:hover {
            background-color: gray;
            /* สีพื้นหลังเมื่อวางเมาส์บนปุ่ม */
        }



        .buttons {
            padding: 10px 20px;
            margin-bottom: 20px;
        }

        .btn-green {
            background-color: #00bfa5;
            padding: 10px 20px;
            margin: 0 5px;
            border: none;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            color: #000;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
            color: #000;
        }

        tfoot {
            font-weight: bold;
        }

        .tabs {
            display: flex;
            margin-bottom: 20px;
        }

        .tab-button {
            flex: 1;
            padding: 10px;
            border: none;
            background-color: #f0f0f0;
            cursor: pointer;
        }

        .tab-button.active {
            background-color: #00bfa5;
            color: #fff;
        }

        .action-icons {
            margin-top: 10px;
            display: flex;
            justify-content: flex-end;
            margin-top: 10px;

            bottom: 20px;
            /* Adjust as needed */
            right: 20px;
            /* Adjust as needed */
        }

        .action-icons a {
            margin: 0 5px;
            align-items: right;
            text-decoration: none;
            color: black;
        }
    </style>
    <div class="package">
        <h1>ข้อมูลการรักษา</h1>
        <div class="tabs">
            <button id="btn1" class="tab-button active" onclick="showTab('tab1')">ข้อมูลผู้รับบริการ</button>
            <button id="btn2" class="tab-button" onclick="showTab('tab2')">ประวัติการรักษา</button>
            <button id="btn3" class="tab-button" onclick="showTab('tab3')">โปรแกรมที่เลือก</button>
        </div>
        <div id="tab1" class="tab-content active">
            <p style="font-size: 25px;">ข้อมูลผู้รับบริการ</p>
            <?php
            $sql = "SELECT * FROM customer WHERE Cus_id = $id";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<img style='border-radius: 20%;margin-left: 50px; width: 100px; height: 100px; margin-bottom: 40px; margin-top: 20px; object-fit: cover;' src='../images/customer/" . htmlspecialchars($row["Cus_pic"]) . "' alt='Profile Picture'>";
                    echo "<div class='horizontal-info'>";
                    echo "<div class='info-item'>";
                    echo "<label for='fname'>ชื่อ-นามสกุล:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_fname"]) . " " . htmlspecialchars($row["Cus_lname"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='date'>วันเข้ารับบริการ:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_date"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='gender'>เพศ:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_sex"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='blood'>กรุ๊ปเลือด:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_blood"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='address'>ที่อยู่:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_address"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='phone'>เบอร์โทรศัพท์:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_phone"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='weight'>น้ำหนัก:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_weight"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='height'>ส่วนสูง:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_height"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='detail'>รายละเอียดเพิ่มเติม:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_detail"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='allergic'>การแพ้ยา:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_allergic"]) . "</div>";
                    echo "</div>";
                    echo "<div class='info-item'>";
                    echo "<label for='disease'>โรคประจำตัว:</label>";
                    echo "<div>" . htmlspecialchars($row["Cus_disease"]) . "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p>ไม่มีข้อมูล</p>";
            }
            ?>


        </div>
        <div id="tab2" class="tab-content">
            <div class="head">
                <div class="search-bar">
                    <input type="text" class="search2" placeholder="ค้นหา" id="search">
                    <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
                </div>
            </div>
            <p style="font-size: 25px;">ประวัติการรักษา</p>
            <?php
            include("conect.php");

            $sql = "SELECT treatments.Treat_id, 
            treatments.Treat_details, 
            treatments.Treat_date, 
            treatments.Treat_pica, 
            treatments.Treat_picb,
            programtreat.Prot_id, 
            programtreat.Prot_name, 
            programtreat.Prot_status, 
            customer.Cus_id, 
            customer.Cus_fname, 
            customer.Cus_lname,
            user.U_id, 
            user.U_fname, 
            user.U_lname,
            program.Pro_id,  
            program.Pro_name 
            FROM treatments 
            INNER JOIN programtreat ON treatments.Prot_id = programtreat.Prot_id
            INNER JOIN customer ON treatments.Cus_id = customer.Cus_id
            INNER JOIN user ON treatments.U_id = user.U_id
            INNER JOIN program ON programtreat.Pro_id = program.Pro_id 
            WHERE customer.Cus_id = '$id'
            ORDER BY treatments.Treat_date DESC";

            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo "<div class='table-responsive'>";
                echo "<table class='table table-bordered table-hover'>
                <thead class='thead-dark'>
                    <tr>
                        <th>ชื่อโปรแกรมรักษา</th>
                        <th>วันที่รักษา</th>
                        <th>ผู้รักษา</th>
                        <th>สถานะการรักษา</th>
                        <th>ดำเนินการ</th>
                    </tr>
                </thead>
                <tbody id='tableBody2'>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                    <td>" . $row['Prot_name'] . "</td>
                    <td>" . date("d/m/Y", strtotime($row['Treat_date'])) . "</td>
                    <td>" . $row['U_fname'] . " " . $row['U_lname'] . "</td>
                    <td>" . ($row['Prot_status'] == 'สำเร็จ' ? '<span class="badge bg-success">เสร็จสิ้น</span>' : '<span class="badge bg-warning">ระหว่างดำเนินการ</span>') . "</td>
                    <td>
                        <a href='treatdetail.php?id=" . $row["Treat_id"] . "' class='btn btn-info btn-sm'><i class='bi bi-card-text'></i> รายละเอียด</a> 
                        <a href='edittreat.php?id=" . $row["Treat_id"] . "&idpro=" . $row["Prot_id"] . "&idcus=" . $row["Cus_id"] . "&iddoc=" . $row["U_id"] . "&name=" . $row["Cus_fname"] . " " . $row["Cus_lname"] . "&docname=" . $row["U_fname"] . " " . $row["U_lname"] . "&proname=" . $row["Prot_name"] . "' class='btn btn-warning btn-sm'><i class='bi bi-pencil-square'></i> แก้ไข</a>
                    </td>
                </tr>";
                }
                echo "</tbody></table></div>";
            } else {
                echo "<div class='alert alert-warning'>ไม่พบข้อมูลประวัติการรักษา.</div>";
            }
            $conn->close();
            ?>


        </div>

        <div id="tab3" class="tab-content">
            <div class="head">
                <div class="search-bar">
                    <input type="text" class="search3" placeholder="ค้นหา" id="search">
                    <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
                </div>
            </div>
            <!-- ข้อมูลสำหรับแท็บ 3 -->
            <p style="font-size: 25px;">โปรแกรมที่เลือก</p>
            <?php
            include("conect.php");

            $sql = "SELECT programtreat.Prot_id, programtreat.Prot_name, 
                programtreat.Prot_detail, programtreat.Prot_type, programtreat.Prot_status,
                customer.Cus_id, customer.Cus_fname, customer.Cus_lname,
                user.U_id, user.U_fname, user.U_lname
            FROM programtreat
            INNER JOIN customer ON programtreat.Cus_id = customer.Cus_id
            INNER JOIN user ON programtreat.U_id = user.U_id
            WHERE customer.Cus_id = $id
            AND programtreat.Prot_status = 'ดำเนินการอยู่'
            ORDER BY programtreat.Prot_id DESC";

            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<div class='table-responsive'>";
                echo "<table class='table table-striped table-bordered'>
                    <thead class='thead-light'>
                        <tr>
                            <th>ชื่อโปรแกรม</th>
                            <th>รายละเอียดโปรแกรม</th>
                            <th>ประเภทโปรแกรม</th>
                            <th>สถานะ</th>
                            <th>ดำเนินการ</th>
                        </tr>
                    </thead>
                    <tbody id='tableBody3'>";
            
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>" . htmlspecialchars($row["Prot_name"]) . "</td>
                        <td>" . htmlspecialchars($row["Prot_detail"]) . "</td>
                        <td>" . htmlspecialchars($row["Prot_type"]) . "</td>
                        <td><span class='badge bg-warning' id='status_" . $row["Prot_id"] . "'>" . htmlspecialchars($row["Prot_status"]) . "</span></td>
                        <td>
                            <a href='addtreat.php?idpro=" . $row["Prot_id"] . "&idcus=" . $row["Cus_id"] . "&iddoc=" . $row["U_id"] . "&name=" . $row["Cus_fname"] . " " . $row["Cus_lname"] . "&docname=" . $row["U_fname"] . " " . $row["U_lname"] . "&proname=" . $row["Prot_name"] . "' class='btn btn-primary btn-sm'><i class='bi bi-clipboard2-pulse'></i> เพิ่มการรักษา</a> 
                            <button class='btn btn-success btn-sm changeStatusBtn' data-idpro='" . $row["Prot_id"] . "'><i class='bi bi-check2-square'></i> เปลี่ยนสถานะ</button>
                        </td>
                    </tr>";
                }
            
                echo "</tbody></table></div>";
            } else {
                echo "<div class='alert alert-warning'>ไม่มีข้อมูล</div>";
            }
            

            $conn->close();
            ?>
        </div>
    </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // เมื่อคลิกปุ่มเปลี่ยนสถานะ
    $('.changeStatusBtn').click(function() {
        var idpro = $(this).data('idpro'); // ดึงค่า idpro จาก data-idpro
        
        // ส่งข้อมูลผ่าน AJAX
        $.ajax({
            url: 'statusprot.php', // ไฟล์ PHP สำหรับเปลี่ยนสถานะ
            type: 'POST',
            data: { idpro: idpro },
            success: function(response) {
                // เปลี่ยนแปลงสถานะในหน้าเว็บโดยไม่ต้องโหลดใหม่
                $('#status_' + idpro).text('สำเร็จ').removeClass('bg-warning').addClass('bg-success');
                alert('เปลี่ยนสถานะสำเร็จ');
            },
            error: function() {
                alert('เกิดข้อผิดพลาดในการเปลี่ยนสถานะ');
            }
        });
    });
});
</script>

    <script>
        function showTab(tabId) {
            var tabContents = document.getElementsByClassName('tab-content');
            for (var i = 0; i < tabContents.length; i++) {
                tabContents[i].classList.remove('active');
            }

            var tabButtons = document.getElementsByClassName('tab-button');
            for (var i = 0; i < tabButtons.length; i++) {
                tabButtons[i].classList.remove('active');
            }

            document.getElementById(tabId).classList.add('active');
            document.getElementById('btn' + tabId.charAt(tabId.length - 1)).classList.add('active');
        }

        function confirmDelete(id) {
            if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?")) {
                window.location.href = 'bdelete.php?id=' + id; // Adjust this URL based on your needs
            }
        }
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Function to search a table based on input
            function searchTable(searchInputClass, tableBodyId) {
                const searchInput = document.querySelector(searchInputClass);
                const table = document.getElementById(tableBodyId);
                const originalRows = Array.from(table.rows); // Store original rows for reset

                searchInput.addEventListener('keyup', function() {
                    const searchValue = this.value.toLowerCase();
                    let foundAtLeastOne = false; // Track if any row is found

                    // Clear the table before filtering
                    Array.from(originalRows).forEach(function(row, index) {
                        if (index === 0) return; // Skip header row if present
                        const tdValues = row.getElementsByTagName('td');

                        let found = false;
                        Array.from(tdValues).forEach(function(td) {
                            if (td.textContent.toLowerCase().indexOf(searchValue) > -1) {
                                found = true;
                            }
                        });

                        if (found) {
                            row.style.display = ''; // Show row
                            foundAtLeastOne = true; // At least one match found
                        } else {
                            row.style.display = 'none'; // Hide row
                        }
                    });

                    // Check if any row was found and display a message if not
                    if (!foundAtLeastOne && searchValue) {
                        table.innerHTML = "<tr><td colspan='" + (originalRows[0].cells.length) + "' class='text-center'>ไม่มีข้อมูลที่ตรงกับการค้นหา</td></tr>";
                    }

                    // If search input is empty, show all rows
                    if (searchValue === '') {
                        table.innerHTML = ''; // Clear current table
                        originalRows.forEach(function(row) {
                            table.appendChild(row.cloneNode(true)); // Clone original rows back to table
                        });
                    }
                });
            }

            // Apply search function to each tab's table
            // searchTable('.search1', 'tableBody1');
            searchTable('.search2', 'tableBody2');
            searchTable('.search3', 'tableBody3');
        });

        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // Open the first tab by default
        document.querySelector(".tablinks").click();
    </script>


</body>

</html>