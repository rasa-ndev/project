<?php
include("conect.php");
include("navbar.php");

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลการรักษา</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .tabs {
            display: flex;
            justify-content: center;
            border-bottom: 2px solid #ddd;
            margin: 0 auto;
            width: 800px;
            /* Adjust width as needed */
        }

        .tabs button {
            background-color: #f9f9f9;
            color: #333;
            border: none;
            outline: none;
            padding: 14px 20px;
            /* Increased padding for better spacing */
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 16px;
            /* Adjust font size as needed */
            border-radius: 5px 5px 0 0;
            /* Rounded corners on top */
        }

        .tabs button:hover {
            background-color: #00bfa5;
            color: #fff;
        }

        .tabs button.active {
            background-color: #00bfa5;
            color: #fff;
            border-bottom: 2px solid white;
        }

        .tab-content {
            display: none;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 0 0 5px 5px;
            /* Rounded corners at bottom */
        }

        .tab-content.active {
            display: block;
        }
    </style>
    <style>
        body {
            font-family: Arial, sans-serif;
        }


        .displaycus {

            width: 800px;
            margin-left: 400px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);

        }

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
            margin-left: 50px;
            font-size: 25px;
        }

        h1 {
            margin-top: 30px;
            margin-left: 300px;
            font-size: 25px;
        }



        form {
            margin-bottom: 20px;
        }
    </style>

    <style>
        .tabs {
            overflow: hidden;
            border-bottom: 2px solid #ddd;
            margin-left: 300px;
            width: 500px;
        }

        .search-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            width: 400px;
        }

        #searchInput {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        #searchButton {
            padding: 10px 15px;
            margin-left: 10px;
            border: none;
            background-color: #00bfa5;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
        }


        .table-tab2 {
            max-width: 1000px;
            margin-left: 300px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .table-tab3 {
            max-width: 1000px;
            margin-left: 300px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>

</head>

<body>
    <div class="treat">
        <h1>ข้อมูลการรักษา</h1>
        <div class="tabs">
            <button class="tab-button-tab1 " onclick="openTab('tab1')">ข้อมูลส่วนบุคคล</button>
            <button class="tab-button-tab2" onclick="openTab('tab2')">ประวัติการรักษา</button>
            <button class="tab-button-tab3" onclick="openTab('tab3')">โปรแกรมที่เลือก</button>
        </div>

        <div id="tab1" class="tab-content active">
            <div class="displaycus">
                <h2>ข้อมูลส่วนบุคคล</h2>
                <?php
                $sql = "SELECT * FROM customer WHERE Cus_id = $id";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<img style='border-radius: 20%;margin-left: 280px; width: 100px; height: 100px; object-fit: cover;' src='../images/customer/" . htmlspecialchars($row["Cus_pic"]) . "' alt='Profile Picture'>";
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

        </div>


        <div id="tab2" class="tab-content">
            <div class="table-tab2">
                <h2>ประวัติการรักษา</h2>
                <div class="search-container">
                    <input type="text" id="searchInput" placeholder="ค้นหาข้อมูล...">
                    <button id="searchButton">ค้นหา</button>
                </div>
                <?php
                include("conect.php");

                $sql = "SELECT treatments.Treat_id, treatments.Treat_details, treatments.Treat_date, treatments.Treat_pica, treatments.Treat_picb,
                programtreat.Prot_id, programtreat.Prot_name, programtreat.Prot_status, customer.Cus_id, customer.Cus_fname, customer.Cus_lname,
                user.U_id, user.U_fname, user.U_lname
            FROM treatments 
            INNER JOIN programtreat ON treatments.Prot_id = programtreat.Prot_id
            INNER JOIN customer ON treatments.Cus_id = customer.Cus_id
            INNER JOIN user ON treatments.U_id = user.U_id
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
                <tbody>";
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
        </div>

        <div id="tab3" class="tab-content">
            <div class="table-tab3">
                <h2>โปรแกรมที่เลือก</h2>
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
                <tbody id='tableBody'>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row["Prot_name"]) . "</td>
                    <td>" . htmlspecialchars($row["Prot_detail"]) . "</td>
                    <td>" . htmlspecialchars($row["Prot_type"]) . "</td>
                    <td><span class='badge bg-warning'>" . htmlspecialchars($row["Prot_status"]) . "</span></td>
                    <td>
                        <a href='addtreat.php?idpro=" . $row["Prot_id"] . "&idcus=" . $row["Cus_id"] . "&iddoc=" . $row["U_id"] . "&name=" . $row["Cus_fname"] . " " . $row["Cus_lname"] . "&docname=" . $row["U_fname"] . " " . $row["U_lname"] . "&proname=" . $row["Prot_name"] . "' class='btn btn-primary btn-sm'><i class='bi bi-clipboard2-pulse'></i> เพิ่มการรักษา</a> 
                        <a href='statusprot.php?idpro=" . $row["Prot_id"] . "' class='btn btn-success btn-sm'><i class='bi bi-check2-square'></i> เปลี่ยนสถานะ</a>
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

    <script>
        function openTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(function(tab) {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-button').forEach(function(button) {
                button.classList.remove('active');
            });
            document.getElementById(tabId).classList.add('active');
            document.querySelector(".tabs button[onclick='openTab(\"" + tabId + "\")']").classList.add('active');
        }
    </script>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            var input, filter, table, tr, td, i, j, txtValue;
            input = document.getElementById('searchInput');
            filter = input.value.toUpperCase();
            table = document.querySelector('#tab2 table'); // Adjusted to target the table inside tab2
            tr = table.getElementsByTagName('tr');

            for (i = 1; i < tr.length; i++) {
                tr[i].style.display = 'none';
                td = tr[i].getElementsByTagName('td');
                for (j = 0; j < td.length; j++) {
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = '';
                            break;
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>