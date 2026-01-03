<?php
include("conect.php");
include("navbar.php");
?>

<!DOCTYPE html>
<html>

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href=".css">

</head>

<body>
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    .treatments {
      max-width: 1200px;
      margin-left: 300px;
      background-color: #fff;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }


    h1 {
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

    table {
      width: 100%;
      border-collapse: collapse;
      border-radius: 10px;
      /* กำหนดขอบโค้ง */
      overflow: hidden;
      /* ป้องกันขอบเขตของขอบ */
      margin: 20px 0;
    }

    th,
    td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
      border-right: 1px solid #ddd;
    }

    th {
      background-color: #00bfa5;
      /* สีพื้นหลังหัวตารางเข้ม */
      color: white;
      /* สีขอบหัวตาราง */
    }

    tr:hover {
      background-color: #f5f5f5;
    }
  </style>
  <div class="treatments">
    <h1>รายชื่อการรักษา</h1>

    <div class="head">
      <div class="search-bar">
        <input type="text" class="search1" placeholder="ค้นหา" id="search">
        <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
      </div>
    </div>
    <?php
    include("conect.php");

    $sql = "SELECT * FROM customer ORDER BY Cus_date DESC"; 
    $result = $conn->query($sql);

    $totalRows = $result->num_rows; 
    if ($result->num_rows > 0) {
      echo "<div class='table-responsive'>";
      echo "<table class='table table-striped table-bordered'>
        <thead class='thead-dark'>
            <tr>
                <th>ชื่อ</th>
                <th>นามสกุล</th>
                <th>เบอร์โทร</th>
                <th>วันเข้ารับบริการ</th>
                <th>ดำเนินการ</th>
            </tr>
        </thead>
        <tbody id='tableBody'>";

      while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . htmlspecialchars($row["Cus_fname"]) . "</td>
            <td>" . htmlspecialchars($row["Cus_lname"]) . "</td>
            <td>" . htmlspecialchars($row["Cus_phone"]) . "</td>
            <td>" . htmlspecialchars($row["Cus_date"]) . "</td>
            <td>
                <a href='treathis.php?id=" . $row["Cus_id"] . "&name=" . $row["Cus_fname"] . " " . $row["Cus_lname"] . "' class='btn btn-primary btn-sm'>เพิ่มข้อมูล <i class='bi bi-file-earmark-plus'></i></a> 
                <a href='treatdetailall.php?id=" . $row["Cus_id"] . "&name=" . $row["Cus_fname"] . " " . $row["Cus_lname"] . "&phone=" . $row["Cus_phone"] . "&date=" . $row["Cus_date"] . "&dis=" . $row["Cus_disease"] . "' class='btn btn-info btn-sm'>ประวัติ <i class='bi bi-card-text'></i></a>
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
</body>

</html>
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