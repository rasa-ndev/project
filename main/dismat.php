<?php
include("conect.php");
include("navbar.php");
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบเบิก</title>
    <!-- เพิ่มลิงก์ไปยัง Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<style>
    body {
        font-family: Arial, sans-serif;
    }


    .med {
        max-width: 1200px;
        margin-left: 300px;
        background-color: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .head {
        display: flex;
        margin-bottom: 20px;

    }

    h1 {
        font-size: 30px;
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
</style>

<body>
    <div class="med">
        <?php
        // ตรวจสอบว่ามีข้อความสถานะหรือไม่
        if (isset($_GET['status']) && $_GET['status'] == 'success') {
            echo '<div class="alert alert-success" role="alert">บันทึกข้อมูลสำเร็จ!</div>';
        }
        ?>
        <form action="backdismat.php" method="POST">
            <!-- เบิกข้อมูลยา -->
            <div id="tab1" class="tab-content active">
                <h1>ข้อมูลวัสดุ</h1>
                <div class="head">
                    <div class="search-bar">
                        <input type="text" class="search1" placeholder="ค้นหา" id="search">
                        <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>

                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th></th>
                                <th>รหัสวัสดุ</th>
                                <th>ชื่อวัสดุ</th>
                                <th>ประเภทวัสดุ</th>
                                <th>จำนวนที่เบิก</th>
                            </tr>
                        </thead>
                        <tbody id='tableBody1'>
                            <?php
                            // คำสั่ง SQL เพื่อดึงข้อมูลจากตาราง medical
                            $sql = "SELECT * FROM material";
                            $result = $conn->query($sql);

                            // ตรวจสอบว่าการดึงข้อมูลสำเร็จหรือไม่
                            if (!$result) {
                                die("Query Failed: " . $conn->error); // แสดงข้อผิดพลาดหากดึงข้อมูลล้มเหลว
                            }

                            // ตรวจสอบว่ามีข้อมูลในตารางหรือไม่
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            
                                            <td>" . htmlspecialchars($row["Mat_id"]) . "</td>
                                            <td>" . htmlspecialchars($row["Mat_name"]) . "</td>
                                            <td>" . htmlspecialchars($row["Mat_type"]) . "</td>
                                            <td><input type='checkbox' name='mat_ids[]' value='" . htmlspecialchars($row["Mat_id"]) . "'></td>
                                            <td><input type='number' name='qty[" . htmlspecialchars($row["Mat_id"]) . "]' min='0' max='" . htmlspecialchars($row["Mat_qty"]) . "' value='0'style='width: 50px;'></td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5'>ไม่มีข้อมูล</td></tr>";
                            }

                            // ปิดการเชื่อมต่อฐานข้อมูล
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- ปุ่มเบิก -->
            <button type="submit" class="btn btn-success mt-4">เพิ่มใบเบิก</button>
        </form>
    </div>

    <!-- เพิ่มลิงก์ไปยัง Bootstrap JS และ jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- สคริปต์ JavaScript เพื่อค้นหา -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ค้นหาตาราง
            const searchInput = document.querySelector('.search1'); // เลือกอินพุตที่มีคลาส 'search1'
            const tableBody = document.getElementById('tableBody1'); // เลือกตารางโดยใช้ ID 'tableBody'
            const originalRows = Array.from(tableBody.getElementsByTagName('tr')); // ดึงแถวต้นฉบับทั้งหมด

            searchInput.addEventListener('keyup', function() {
                const searchValue = this.value.toLowerCase(); // ค่าที่ใส่ในช่องค้นหาเป็นตัวพิมพ์เล็กทั้งหมด
                tableBody.innerHTML = ''; // ล้างเนื้อหาของ tableBody
                let foundAtLeastOne = false; // ตัวแปรเพื่อตรวจสอบว่ามีแถวไหนที่พบ
                // วนลูปผ่านแถวต้นฉบับทั้งหมด
                originalRows.forEach(function(row, index) {
                    const tdValues = row.getElementsByTagName('td'); // ดึงค่าในเซลล์ทั้งหมดของแถวนั้น
                    let found = false;
                    Array.from(tdValues).forEach(function(td) {
                        if (td.textContent.toLowerCase().indexOf(searchValue) > -1) { // หากพบข้อความที่ตรงกับค่าที่ค้นหา
                            found = true;
                        }
                    });

                    if (found) {
                        foundAtLeastOne = true; // มีการพบแถวที่ตรงกับการค้นหา
                        tableBody.appendChild(row.cloneNode(true)); // เพิ่มแถวที่ตรงกับการค้นหาเข้าไปใน tableBody
                    }
                });

                // หากไม่พบแถวไหนเลย ให้แสดงข้อความ "ไม่มีข้อมูล"
                if (!foundAtLeastOne && searchValue) {
                    const noDataRow = document.createElement('tr');
                    const noDataCell = document.createElement('td');
                    noDataCell.colSpan = originalRows[0].cells.length; // กำหนดให้เซลล์ครอบคลุมทุกคอลัมน์
                    noDataCell.className = 'text-center'; // เพิ่ม class สำหรับจัดกึ่งกลาง
                    noDataCell.textContent = 'ไม่มีข้อมูลที่ตรงกับการค้นหา'; // ข้อความเมื่อไม่มีข้อมูล
                    noDataRow.appendChild(noDataCell);
                    tableBody.appendChild(noDataRow); // เพิ่มแถวที่แสดงข้อความเข้าไปใน tableBody
                }
            });
        });
    </script>
</body>

</html>