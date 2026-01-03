<?php
include("navbar.php")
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
        <h1>โปรแกรมการรักษา</h1>
        <div class="tabs">
            <button id="btn1" class="tab-button active" onclick="showTab('tab1')">คอร์ส</button>
            <button id="btn2" class="tab-button" onclick="showTab('tab2')">ประเภทการรักษา</button>
            <button id="btn3" class="tab-button" onclick="showTab('tab3')">โปรแกรมทั้งหมด</button>
        </div>
        <div id="tab1" class="tab-content active">
            <div class="head">
                <div class="search-bar">
                    <input type="text" class="search1" placeholder="ค้นหา" id="search">
                    <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
                    <button class="btn-green"><a href="addcourse.php" style="text-decoration: none; color: #fff;">เพิ่มข้อมูลคอร์ส</a></button>

                </div>
            </div>
            <!-- ข้อมูลคอร์ส -->
            <p style="font-size: 25px;">คอร์ส</p>
            <?php
            include("conect.php");
            $sql = "SELECT * FROM program WHERE Pro_type = 'คอร์ส'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table class='table table-striped table-bordered table-hover'>
          <thead class='thead-dark'>
                <tr>
                    <th>ชื่อคอร์ส</th>
                    <th>รายละเอียดคอร์ส</th>
                    <th>ราคา</th>
                    <th>ดำเนินการ</th>
                </tr>
            </thead>
            <tbody id='tableBody1'>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                <td>" . htmlspecialchars($row["Pro_name"]) . "</td>
                <td>" . htmlspecialchars($row["Pro_detail"]) . "</td>
                <td>" . htmlspecialchars($row["Pro_price"]) . "</td>
                <td>
                    <a href='editcourse.php?id=" . $row['Pro_id'] . "&name=" . urlencode($row['Pro_name']) . "&detail=" . urlencode($row['Pro_detail']) . "&price=" . urlencode($row['Pro_price']) . "&round=" . urlencode($row['Pro_round']) ."&dates=" . urlencode($row['Pro_datestart']) ."&datee=" . urlencode($row['Pro_dateend']) . "' class='btn btn-warning btn-sm'>แก้ไข <i class='bi bi-pencil-square'></i></a> 
                    <a href='javascript:void(0);' onclick=\"confirmDelete1(" . $row['Pro_id'] . ")\" class='btn btn-danger btn-sm'>ลบ <i class='bi bi-trash'></i></a>
                </td>
              </tr>";
                }

                echo "</tbody></table>";
            } else {
                echo "ไม่มีข้อมูล";
            }
            $conn->close();
            ?>
            <script type="text/javascript">
                function confirmDelete1(id) {
                    if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?")) {
                        window.location.href = 'bdeletecourse.php?id=' + id;
                    }
                }
            </script>


        </div>
        <div id="tab2" class="tab-content">
            <div class="head">
                <div class="search-bar">
                    <input type="text" class="search2" placeholder="ค้นหา" id="search">
                    <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
                    <button class="btn-green"><a href="addtypet.php" style="text-decoration: none; color: #fff;">เพิ่มข้อมูลประเภทการรักษา</a></button>
                </div>
            </div>

            <!-- ข้อมูลวัสดุจะอยู่ที่นี่ -->
            <p style="font-size: 25px;">ประเภทการรักษา</p>
            <?php
            include("conect.php");
            $sql = "SELECT * FROM program WHERE Pro_type = 'การรักษาปกติ'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table class='table table-striped table-bordered table-hover'>
              <thead class='thead-dark'>
                        <tr>
                            <th>ชื่อประเภทการรักษา</th>
                            <th>รายละเอียดการรักษา</th>
                            <th>ราคา</th>
                            <th>ดำเนินการ</th>
                        </tr>
                    </thead>
                    <tbody id='tableBody2'>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                  
                            <td>" . $row["Pro_name"] . "</td>
                            <td>" . $row["Pro_detail"] . "</td>
                            <td>" . $row["Pro_price"] . "</td>
                            
                            <td>
                               
                                <a href='edittypet.php?id=" . $row['Pro_id'] . "&name=" . $row['Pro_name'] . "&detail=" . $row['Pro_detail'] . "&price=" . $row['Pro_price'] . "&round=" . $row['Pro_round'] ."' class='btn btn-warning btn-sm'>แก้ไข <i class='bi bi-pencil-square'></i></a> 
                                <a href='javascript:void(0);' onclick=\"confirmDelete2(" . $row['Pro_id'] . ")\" class='btn btn-danger btn-sm'>ลบ <i class='bi bi-trash'></i></a> 
                                
                            </td>
                          </tr>";
                }

                echo "</tbody></table>";
            } else {
                echo "ไม่มีข้อมูล";
            }

            $conn->close();
            ?>
            <script type="text/javascript">
                function confirmDelete2(id) {
                    if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?")) {
                        window.location.href = 'bdeletetypet.php?id=' + id;
                    }
                }
            </script>

        </div>

        <div id="tab3" class="tab-content">
            <div class="head">
                <div class="search-bar">
                    <input type="text" class="search3" placeholder="ค้นหา" id="search">
                    <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
                    <button class="btn-green"><a href="proshow.php" style="text-decoration: none; color: #fff;">โปรแกรมที่เลือก</a></button>
                </div>
            </div>

            <!-- ข้อมูลสำหรับแท็บ 3 -->
            <p style="font-size: 25px;">โปรแกรมทั้งหมด</p>
            <?php
            include("conect.php");
            $sql = "SELECT * FROM program
                        ORDER BY Pro_id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table class='table table-striped table-bordered table-hover'>
              <thead class='thead-dark'>
                              <tr>
                                  <th>ชื่อโปรแกรม</th>
                                  <th>ประเภทโปรแกรม</th>
                                  <th>ราคา</th>
                                  <th>ดำเนินการ</th>
                              </tr>
                          </thead>
                          <tbody id='tableBody3'>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                          
                      <td>" . $row["Pro_name"] . "</td>
                      <td>" . $row["Pro_type"] . "</td>
                     <td>" . $row["Pro_price"] . "</td>
                      <td>
                          <a href='program.php?id=" . $row['Pro_id'] . "&name=" . $row['Pro_name'] . "&detail=" . $row['Pro_detail'] . "&price=" . $row['Pro_price'] . "&type=" . $row['Pro_type'] . "&duration=". $row['Pro_round'] ."' class='btn btn-primary btn-sm'>เลือก<i class='bi bi-file-earmark-plus'></i></a> 
                          <a href='programdetail.php?id=" . $row["Pro_id"] . "' class='btn btn-info btn-sm'>เพิ่มเติม <i class='bi bi-card-text'></i></a> 
                                        
                        </td>
                        </tr>";
                }

                echo "</tbody></table>";
            } else {
                echo "ไม่มีข้อมูล";
            }

            $conn->close();
            ?>
        </div>
    </div>
    </div>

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
            searchTable('.search1', 'tableBody1');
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