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
  <link rel="stylesheet" href="program.css">

</head>

<body>
  <style>
    body {
      font-family: Arial, sans-serif;
    }



    .sup {
      max-width: 900px;
      margin: 0 auto;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: left;
      font-size: 30px;
      color: #333;
      margin-bottom: 55px;
    }

    .form-group {
      margin-top: 20px;
      margin-bottom: 15px;


    }

    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
      color: #555;
    }

    .form-group input[type="text"],
    .form-group textarea,
    .form-group input[type="file"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-sizing: border-box;
    }

    .form-group textarea {
      resize: vertical;
    }



    button {
      background-color: #198754;
      color: white;
      border: none;
      border-radius: 4px;
      padding: 10px 15px;
      cursor: pointer;
      font-size: 16px;
      margin-right: 10px;
    }

    button:hover {
      background-color: #555;
    }

    button[type="button"] {
      background-color: #dc3545;
    }

    button[type="button"]:hover {
      background-color: #555;
    }
  </style>
  <style>
    .form-group {
      width: 100%;
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    .form-group select {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #007bff;
      font-size: 16px;
      box-sizing: border-box;
      /* Ensure padding and border are included in the total width */
    }
  </style>

  <div class="sup">
    <h1>โปรแกรมที่ต้องการ</h1>
    <form action="backaddprogram.php" method="post">
      <input type="hidden" name="id" value="<?= $_GET['id']; ?>">
      <?php
      include("conect.php");
      // ดึงข้อมูลจากฐานข้อมูล
      $sql = "SELECT Cus_id,Cus_fname,Cus_lname FROM customer";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        // สร้าง dropdown list
        echo '<div class="form-group"  style="width: 100%;">';
        echo '<label for="idc">ชื่อลูกค้า:</label>';
        echo '<select id="idc" name="idc">';

        // ใช้ loop เพื่อสร้างตัวเลือก
        while ($row = $result->fetch_assoc()) {
          echo '<option value="' . $row["Cus_id"] . '">' . $row["Cus_fname"] . '  ' . $row["Cus_lname"] . '</option>';
        }

        echo '</select>';
        echo '</div>';
      } else {
        echo "0 results";
      }

      $conn->close();
      ?>
      <?php
      // เชื่อมต่อฐานข้อมูล
      include("conect.php");

      // คำสั่ง SQL เพื่อดึงข้อมูลแพทย์
      $sql = "SELECT U_id, U_fname ,U_lname 
        FROM user  
        JOIN role ON user.Role_id = role.Role_id 
        WHERE Role_name = 'แพทย์'";

      // เตรียมและดำเนินการคำสั่ง SQL
      if ($result = $conn->query($sql)) {
        echo '<div class="form-group"  style="width: 100%;">';
        echo '<label for="idu">แพทย์ที่รับผิดชอบ:</label>';
        echo '<select id="idu" name="idu">';

        // วนลูปข้อมูลและสร้างตัวเลือก
        while ($row = $result->fetch_assoc()) {
          echo "<option value='" . $row['U_id'] . "'>" . $row['U_fname'] . "  " . $row['U_lname'] . "</option>";
        }

        echo "</select>";
        echo "</div>";

        // ปิดผลลัพธ์
        $result->free();
      } else {
        echo "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $conn->error;
      }

      // ปิดการเชื่อมต่อ
      $conn->close();
      ?>

      <div class="form-group">
        <label for="proname">ชื่อโปรแกรมการรักษา:</label>
        <input type="text" id="proname" name="proname" value="<?= $_GET['name']; ?>" readonly required>
      </div>
      <div class="form-group">
        <label for="price">ราคา:</label>
        <input type="text" id="price" name="price" value="<?= $_GET['price']; ?>" readonly required>
      </div>
      <div class="form-group">
        <label for="type">ประเภทโปรแกรม:</label>
        <input type="text" id="type" name="type" value="<?= $_GET['type']; ?>" readonly required>
      </div>
      <div class="form-group">
        <label for="prodetail">คำอธิบายโปรแกรม:</label>
        <input type="text" id="prodetail" name="prodetail" value="<?= $_GET['detail']; ?>" readonly required>
      </div>
      <div class="form-group">
        <label for="duration">ระยะเวลา:</label>
        <input type="text" id="duration" name="duration" value="<?= $_GET['duration']; ?>" readonly required>
      </div>

      <div class="form-group row">
        <label for="date" class="col-sm-3 col-form-label">วันเข้ารับบริการ</label>
        <input type="date" class="form-control" id="date" name="date" required>
        <div class="invalid-feedback">กรุณากรอกวันเข้ารับบริการ</div>
      </div>

      <button type="submit">บันทึก</button>
      <button type="button" onclick="window.location.href='programhome.php'">ยกเลิก</button>
    </form>

</body>

</html>


<script>
  // กำหนดวันที่ปัจจุบัน
  const today = new Date().toISOString().split('T')[0];
  document.getElementById('date').setAttribute('min', today); // ตั้งค่า min เป็นวันปัจจุบัน
  document.getElementById('date').value = today; // ตั้งค่าเริ่มต้นเป็นวันปัจจุบัน
</script>