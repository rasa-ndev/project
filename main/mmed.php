<?php
include("navbar.php");
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="mmed.css">
  <style>
    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }


    body {
      font-family: Arial, sans-serif;
    }

    .sup {
      max-width: 1200px;
      margin-left: 300px;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: left;
      font-size: 30px;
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
  </style>
</head>

<body style="margin: 0;">

  <div class="sup">
    <h1>เวชภัณฑ์</h1>
    <div class="tabs">
      <button id="btn1" class="tab-button active" onclick="showTab('tab1')">ข้อมูลยา</button>
      <button id="btn2" class="tab-button" onclick="showTab('tab2')">ข้อมูลวัสดุ</button>
    </div>
    <div id="tab1" class="tab-content active">
      <div class="head">
        <div class="search-bar">
          <input type="text" class="search1" placeholder="ค้นหา" id="search">
          <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
          <button class="btn-green"><a href="addmedicine.php" style="text-decoration: none; color: #fff;">เพิ่มข้อมูลยา</a></button>
          <button class="btn-green"><a href="addtype.php" style="text-decoration: none; color: #fff;">เพิ่มประเภทยา</a></button>
          <button class="btn-green"><a href="dismed.php" style="text-decoration: none; color: #fff;">เบิกยา</a></button>
          <button class="btn-green"><a href="dismedlistconf.php" style="text-decoration: none; color: #fff;">ประวัติการเบิกยา</a></button>
        </div>
      </div>
      <!-- ข้อมูลยาจะอยู่ที่นี่ -->
      <p style="font-size: 25px;">ข้อมูลยา</p>
      <?php
      include("conect.php");

            $sql = "SELECT *, Tmed_type
      FROM medicine
      JOIN typemed ON medicine.Tmed_id = typemed.Tmed_id ";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        echo "<table class='table table-striped table-bordered table-hover'>
              <thead class='thead-dark'>
                  <tr>
                      <th>รหัสยา</th>
                      <th>ชื่อยา</th>
                      <th>ประเภทยา</th>
                      <th>จำนวน</th>
                      <th>ราคา</th>
                      <th>ดำเนินการ</th>
                  </tr>
              </thead>
              <tbody id='tableBody1'>";

        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                    <td>" . htmlspecialchars($row["Med_id"]) . "</td>
                    <td>" . htmlspecialchars($row["Med_name"]) . "</td>
                    <td>" . htmlspecialchars($row["Tmed_type"]) . "</td>
                    <td>" . htmlspecialchars($row["Med_qty"]) . "</td>
                    <td>" . htmlspecialchars($row["Med_price"]) . "</td>
                    <td>
                        <a href='editmedicine.php?id=" . urlencode($row["Med_id"]) . "&name=" . urlencode($row["Med_name"]) . "&tid=" . urlencode($row["Tmed_id"]) . "&qty=" . urlencode($row["Med_qty"]) . "&price=" . urlencode($row["Med_price"]) . "&detail=" . urlencode($row["Med_detail"]) . "&brand=" . urlencode($row["Med_brand"]) . "&lot=" . urlencode($row["Med_lot"]) . "' class='btn btn-warning btn-sm''>แก้ไข <i class='bi bi-pencil-square'></i></a> 
                        <a href='javascript:void(0);' onclick=\"confirmDelete1(" . $row['Med_id'] . ")\" class='btn btn-danger btn-sm'>ลบ <i class='bi bi-trash'></i></a>
                    </td>
                </tr>";
        }

        echo "</tbody></table>";
      } else {
        echo "<p class='text-center'>ไม่มีข้อมูล</p>";
      }

      $conn->close();
      ?>


      <script type="text/javascript">
        function confirmDelete1(id) {
          if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?")) {
            window.location.href = 'bdeletemedicine.php?id=' + id;
          }
        }
      </script>
    </div>
    <div id="tab2" class="tab-content">
      <div class="head">
        <div class="search-bar">
          <input type="text" class="search2" placeholder="ค้นหา" id="search">
          <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
          <button class="btn-green"><a href="addmaterial.php" style="text-decoration: none; color: #fff;">เพิ่มข้อมูลวัสดุ</a></button>
          <button class="btn-green"><a href="dismat.php" style="text-decoration: none; color: #fff;">เบิกวัสดุ</a></button>
          <button class="btn-green"><a href="dismatlistconf.php" style="text-decoration: none; color: #fff;">ประวัติการเบิกวัสดุ</a></button>
        </div>
      </div>
      <!-- ข้อมูลวัสดุจะอยู่ที่นี่ -->
      <p style="font-size: 25px;">ข้อมูลวัสดุ</p>
      <?php
      include("conect.php");

      $sql = "SELECT * FROM material";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        echo "<table class='table table-striped table-bordered table-hover'>
              <thead class='thead-dark'>
              <tr>
                  <th>รหัสวัสดุ</th>
                  <th>ชื่อวัสดุ</th>
                  <th>ประเภทวัสดุ</th>
                  <th>จำนวน</th>
                  <th>ราคา</th>
                  <th>ดำเนินการ</th>
              </tr>
          </thead>
          <tbody id='tableBody2'>";

        while ($row = $result->fetch_assoc()) {
          echo "<tr>
        
                  <td>" . $row["Mat_id"] . "</td>
                  <td>" . $row["Mat_name"] . "</td>
                  <td>" . $row["Mat_type"] . "</td>
                  <td>" . $row["Mat_qty"] . "</td>
                  <td>" . $row["Mat_price"] . "</td>
                  
                  <td>
                      <a href='editmaterial.php?id=" . $row["Mat_id"] . "&name=" . $row["Mat_name"] . "&type=" . $row["Mat_type"] . "&qty=" . $row["Mat_qty"] . "&price=" . $row["Mat_price"] . "&detail=" . $row["Mat_detail"] . "'' class='btn btn-warning btn-sm''>แก้ไข <i class='bi bi-pencil-square'></i></a> 
                      <a href='javascript:void(0);' onclick=\"confirmDelete2(" . $row['Mat_id'] . ")\" class='btn btn-danger btn-sm'>ลบ <i class='bi bi-trash'></i></a> 
                     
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
            window.location.href = 'bdeletematerial.php?id=' + id;
          }
        }
      </script>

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
  document.addEventListener('DOMContentLoaded', function() {
    // ค้นหาตาราง
    const searchInput = document.querySelector('.search2'); // เลือกอินพุตที่มีคลาส 'search1'
    const tableBody = document.getElementById('tableBody2'); // เลือกตารางโดยใช้ ID 'tableBody'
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