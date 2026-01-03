<?php
include("navbar.php");
?>
<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="user.css">

</head>
<style>
    .appoint {
        max-width: 1200px;
        margin-left: 300px;
        background-color: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    h1{
        font-size: 25px;
        margin-bottom: 20px;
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
        border: none;
        padding: 10px 15px;
        cursor: pointer;
        outline: none;
        border-radius: 5px;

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

    .btn-green:hover {
        background-color: green;
        /* สีพื้นหลังเมื่อวางเมาส์บนปุ่ม */
    }
</style>

<body style="margin: 0;">

    <div class="appoint">
        <h1>ประวัติการนัดหมาย</h1>
        <div class="head">
            <div class="search-bar">
                <input type="text" class="search1" placeholder="ค้นหา" id="search">
                <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
            </div>
        </div>
        <?php
        include("conect.php");

        $id = $_GET['id'];

        $stmt = $conn->prepare("SELECT * 
        FROM appointment 
        JOIN customer ON appointment.Cus_id = customer.Cus_id 
        JOIN user ON appointment.U_id = user.U_id 
        WHERE appointment.Cus_id = ? 
        ORDER BY appointment.App_date DESC");
        $stmt->bind_param("i", $id);  // Bind the integer parameter
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<table class='table table-striped table-bordered table-hover'>
              <thead class='thead-dark'>
                  <tr>
                      <th>ชื่อ</th>
                      <th>สกุล</th>
                      <th>วันนัด</th>
                      <th>เวลานัด</th>
                      <th>หมายเลขโทรศัพท์</th>
                      <th>สถานะ</th>
                      <th>ดำเนินการ</th>
                  </tr>
              </thead>
              <tbody id='tableBody'>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>" . htmlspecialchars($row["Cus_fname"]) . "</td>
                    <td>" . htmlspecialchars($row["Cus_lname"]) . "</td>
                    <td>" . htmlspecialchars($row["App_date"]) . "</td>
                    <td>" . htmlspecialchars($row["App_time"]) . "</td>
                    <td>" . htmlspecialchars($row["Cus_phone"]) . "</td>
                    <td>" . ($row['App_status'] == 'สำเร็จ' ? '<span class="badge bg-success">เสร็จสิ้น</span>' : '<span class="badge bg-warning">ดำเนินการอยู่</span>') . "</td>
                    <td>
                      <a href='editapp.php?idc=" . $row["Cus_id"] . "&ida=" . $row["App_id"] . "&name=" . urlencode($row["Cus_fname"] . " " . $row["Cus_lname"]) . "&date=" . $row["App_date"] . "&time=" . $row["App_time"] . "&detail=" . urlencode($row["App_detail"]) . "'class='btn btn-warning btn-sm'>แก้ไข <i class='bi bi-pencil-square'></i></a> 
                      <a href='javascript:void(0);' onclick=\"confirmDelete(" . $row['App_id'] . ", " . $row['Cus_id'] . ")\" class='btn btn-danger btn-sm'>ลบ <i class='bi bi-trash'></i></a> 
                      <a href='statusappoint.php?ida=" . $row["App_id"] . "&idc=" . $row["Cus_id"] . "'class='btn btn-success btn-sm'>เสร็จสิ้น <i class='bi bi-check2-square'></i></a> 
                      <a href='appprint.php?ida=" . $row["App_id"] . "&idc=" . $row["Cus_id"] . "'class='btn btn-info btn-sm'>พิมพ์ <i class='bi bi-printer'></i></a>
                    </td>
                </tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<p class='text-center'>ไม่มีข้อมูล</p>";
        }

        $conn->close();
        ?>


    </div>
</body>

</html>

<script type="text/javascript">
    function confirmDelete(ida, idc) {
        if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?")) {
            window.location.href = 'backdeleteapp.php?ida=' + ida + '&idc=' + idc;
        }
    }
</script>
<!-- สคริปต์ JavaScript เพื่อค้นหา -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // ค้นหาตาราง
    const searchInput = document.querySelector('.search1'); // เลือกอินพุตที่มีคลาส 'search1'
    const tableBody = document.getElementById('tableBody'); // เลือกตารางโดยใช้ ID 'tableBody'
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

<script>
    function showTab(tabName) {
        // ซ่อนทุกเนื้อหาของแท็บ
        var tabContents = document.getElementsByClassName('tab-content');
        for (var i = 0; i < tabContents.length; i++) {
            tabContents[i].classList.remove('active');
        }

        // ปรับสถานะปุ่มแท็บ
        var tabButtons = document.getElementsByClassName('tab-button');
        for (var i = 0; i < tabButtons.length; i++) {
            tabButtons[i].classList.remove('active');
        }

        // แสดงเนื้อหาของแท็บที่ถูกคลิกและเปิด
        document.getElementById(tabName + '-content').classList.add('active');
        event.currentTarget.classList.add('active');
    }
</script>