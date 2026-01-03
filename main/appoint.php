<?php
include 'navbar.php';
include("conect.php");
?>

<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    .appoint {
      max-width: 1200px;
      margin-left: 300px;
      background-color: #fff;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: left;
      margin-right: 850px;
      font-size: 25px;
      color: #333;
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

    .btn-icon:hover {
      background-color: gray;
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

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }
  </style>

</head>

<body>
  <div class="appoint">
    <h1>จัดการนัดหมาย</h1>
    <div class="tabs">
      <button id="btn1" class="tab-button active" onclick="showTab('tab1')">เพิ่มนัดหมาย</button>
      <button id="btn2" class="tab-button" onclick="showTab('tab2')">ข้อมูลนัดหมาย</button>
    </div>

    <div id="tab1" class="tab-content active">
      <div class="head">
        <div class="search-bar">
          <input type="text" class="search1" placeholder="ค้นหา">
          <button class="btn btn-outline-secondary" id="button-addon2"><span class="bi bi-search"></span></button>
        </div>
      </div>
      <p style="font-size: 25px;">เพิ่มข้อมูลนัดหมาย</p>
      <?php
      $sql = "SELECT programtreat.Prot_id,programtreat.Prot_name, customer.Cus_id, customer.Cus_fname, customer.Cus_lname, customer.Cus_date
            FROM programtreat 
            INNER JOIN customer ON programtreat.Cus_id = customer.Cus_id
            WHERE programtreat.Prot_status = 'ดำเนินการอยู่'
            ORDER BY customer.Cus_date DESC";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        echo "<div class='table-responsive'>
                <table class='table table-bordered table-striped'>
                    <thead class='thead-light'>
                        <tr>
                            <th>โปรแกรมการรักษา</th>
                            <th>ชื่อ</th>
                            <th>นามสกุล</th>
                            <th>วันที่เข้ารับบริการ</th>
                            <th>ดำเนินการ</th>
                        </tr>
                    </thead>
                    <tbody id='tableBody1'>";

        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                    <td>" . htmlspecialchars($row["Prot_name"]) . "</td>
                    <td>" . htmlspecialchars($row["Cus_fname"]) . "</td>
                    <td>" . htmlspecialchars($row["Cus_lname"]) . "</td>
                    <td>" . htmlspecialchars($row["Cus_date"]) . "</td>
                    <td>
                        <a href='addapp.php?id=" . urlencode($row["Cus_id"]) . "&name=" . urlencode($row["Cus_fname"] . " " . $row["Cus_lname"]) . "&protid=" . urlencode($row["Prot_id"]) . "' class='btn btn-primary btn-sm'>เพิ่มนัด <i class='bi bi-file-earmark-plus'></i></a> 
                        <a href='historyappoint.php?id=" . urlencode($row["Cus_id"]) . "' class='btn btn-info btn-sm'>ประวัตินัด <i class='bi bi-clock-history'></i></a>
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

    <div id="tab2" class="tab-content">
      <div class="head">
        <div class="search-bar">
          <input type="text" class="search2" placeholder="ค้นหา">
          <button class="btn btn-outline-secondary" id="button-addon2"><span class="bi bi-search"></span></button>
        </div>
      </div>
      <p style="font-size: 25px;">ข้อมูลนัดหมาย</p>
      <?php
      include("conect.php");
      $today = date('Y-m-d');
      $sql = "SELECT appointment.Prot_id, customer.Cus_id, customer.Cus_fname, customer.Cus_lname, appointment.App_date, appointment.App_time,programtreat.Prot_name
            FROM appointment 
            INNER JOIN customer ON appointment.Cus_id = customer.Cus_id
            INNER JOIN programtreat ON appointment.Prot_id = programtreat.Prot_id
            WHERE appointment.App_date = '$today'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        echo "<div class='table-responsive'>
                <table class='table table-striped table-bordered'>
                    <thead class='thead-light'>
                        <tr>
                            <th>โปรแกรมการรักษา</th>
                            <th>ชื่อ</th>
                            <th>นามสกุล</th>
                            <th>วันที่นัด</th>
                            <th>เวลานัด</th>
                        </tr>
                    </thead>
                    <tbody id='tableBody2'>";
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                    <td>" . htmlspecialchars($row["Prot_name"]) . "</td>
                    <td>" . htmlspecialchars($row["Cus_fname"]) . "</td>
                    <td>" . htmlspecialchars($row["Cus_lname"]) . "</td>
                    <td>" . htmlspecialchars($row["App_date"]) . "</td>
                    <td>" . htmlspecialchars($row["App_time"]) . "</td>
                  </tr>";
        }
        echo "</tbody></table></div>";
      } else {
        echo "<div class='alert alert-warning' role='alert'>ไม่มีนัดหมายสำหรับวันนี้</div>";
      }

      $conn->close();
      ?>

    </div>
  </div>

  <script>
    function showTab(tabId) {
      var tabContents = document.querySelectorAll('.tab-content');
      var tabButtons = document.querySelectorAll('.tab-button');

      // ซ่อนเนื้อหาของแท็บทั้งหมด
      tabContents.forEach(content => {
        content.classList.remove('active');
      });

      // ลบคลาส active จากปุ่มทั้งหมด
      tabButtons.forEach(button => {
        button.classList.remove('active');
      });

      // แสดงแท็บที่ถูกเลือกและเพิ่มคลาส active ให้กับปุ่ม
      document.getElementById(tabId).classList.add('active');
      document.getElementById('btn' + tabId.slice(-1)).classList.add('active');
    }

    
  </script>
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