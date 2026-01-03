<?php
include("navbar.php");
?>
<!DOCTYPE html>
<html>

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- <link rel="stylesheet" href="customer.css"> -->
</head>

<body style="margin: 0;">
  <style>
    .cus {
      max-width: 900px;
      margin: 0 auto;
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
      color: #000;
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

    /* Optional: Icons style */
    .bi {
      font-size: 1.2rem;
      margin-right: 5px;
    }
  </style>

  <div class="cus">
    <h1>โปรแกรมทั้งหมด</h1>
    <div class="head">
      <div class="search-bar">
        <input type="text" class="search1" placeholder="ค้นหา" id="search">
        <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
        <!-- <button class="btn-green"><a href="program.php" style="text-decoration: none; color: #fff;">เลือกโปรแกรมรักษา</button> -->
      </div>
    </div>
    <!-- <div class="datesearch" style="margin-left: 650px;">
      <form method="post" action="test1.php" id="dateForm">
        <label for="date">เลือกวันที่:</label>
        <input type="date" id="date" name="date" onchange="submitForm()">
      </form>
    </div> -->

    <!-- สคริปต์ JavaScript เพื่อค้นหา -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // ค้นหาตาราง
        const searchInput = document.querySelector('.search1'); // เลือกอินพุตที่มีคลาส 'search1'
        const table = document.getElementById('tableBody'); // เลือกตารางโดยใช้ ID 'tableBody'
        const tableRows = table.getElementsByTagName('tr'); // ดึงแถวของตารางทั้งหมด

        searchInput.addEventListener('keyup', function() {
          const searchValue = this.value.toLowerCase(); // ค่าที่ใส่ในช่องค้นหาเป็นตัวพิมพ์เล็กทั้งหมด

          Array.from(tableRows).forEach(function(row) { // วนลูปผ่านแถวของตาราง
            const tdValues = row.getElementsByTagName('td'); // ดึงค่าในเซลล์ทั้งหมดของแถวนั้น

            let found = false;
            Array.from(tdValues).forEach(function(td) { // วนลูปผ่านค่าในเซลล์แต่ละตัว
              if (td.textContent.toLowerCase().indexOf(searchValue) > -1) { // หากพบข้อความที่ตรงกับค่าที่ค้นหา
                found = true;
              }
            });

            if (found) {
              row.style.display = ''; // แสดงแถวนั้น
            } else {
              row.style.display = 'none'; // ซ่อนแถวนั้น
            }
          });
        });
      });
    </script>



    <?php
    include("conect.php");
    $sql = "SELECT * FROM program
                    ORDER BY Pro_id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      echo "<table border='1'>
                    <thead >
                        <tr>
                            <th>ชื่อโปรแกรม</th>
                            <th>รายละเอียดโปรแกรม</th>
                            <th>ประเภทโปรแกรม</th>
                            <th>ราคา</th>
                            <th>ดำเนินการ</th>
                        </tr>
                    </thead>
                    <tbody id='tableBody'>";

      while ($row = $result->fetch_assoc()) {
        echo "<tr>
                    
                <td>" . $row["Pro_name"] . "</td>
                <td>" . $row["Pro_detail"] . "</td>
                <td>" . $row["Pro_type"] . "</td>
               <td>" . $row["Pro_price"] . "</td>
                <td>
                    <a href='program.php?id=" . $row['Pro_id'] . "&name=" . $row['Pro_name'] . "&detail=" . $row['Pro_detail'] . "&price=" . $row['Pro_price'] . "&type=" . $row['Pro_type'] . "'><i class='bi bi-file-earmark-plus'></i></a> |
                    <a href='programdetail.php?id=" . $row["Pro_id"] ."'><i class='bi bi-card-text'></i></a> 
                                  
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
  

</body>

</html>

<script type="text/javascript">
  function confirmDelete(id) {
    if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?")) {
      window.location.href = 'bdeletecus.php?id=' + id;
    }
  }
</script>