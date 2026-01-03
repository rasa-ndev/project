<?php
include("conect.php");
include("navbar.php");

$id = $_GET['id'];
$name = $_GET['name'];
$protid = $_GET['protid'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ตารางนัดหมาย</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      /* เปลี่ยนพื้นหลังให้ดูนุ่มนวล */
    }

    .addapp {
      max-width: 800px;
      margin-left: 450px;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      width: 80%;
    }

    h1 {
      text-align: center;
      font-size: 25px;
      margin-top: 20px;
      margin-bottom: 20px;
    }

    button {
      width: 100px;
      color: white;
      cursor: pointer;
    }

    button:hover {
      opacity: 0.9;
      /* เพิ่มความนุ่มนวลเมื่อhover */
    }
  </style>
</head>

<body>
  <div class="addapp">
    <h1>เพิ่มนัดหมาย</h1>
    <form id="appointmentForm" method="POST" action="baddapp.php">
      <input type="hidden" name="id" value="<?= $_GET['id']; ?>">
      <input type="hidden" name="protid" value="<?= $protid; ?>">
      <div class="mb-3">
        <label for="name" class="form-label">ชื่อผู้ป่วย</label>
        <input type="text" class="form-control" name="name" value="<?php echo $name; ?>" required>
      </div>
      <div class="mb-3">
        <label for="doctor" class="form-label">เลือกแพทย์</label>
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
          echo "<select class='form-select' id='doctor' name='doctor' required>";
          echo "<option value=''>-- กรุณาเลือกแพทย์ --</option>";

          // วนลูปข้อมูลและสร้างตัวเลือก
          while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['U_id'] . "'>" . $row['U_fname'] . " " . $row['U_lname'] . "</option>";
          }

          echo "</select>";

          // ปิดผลลัพธ์
          $result->free();
        } else {
          echo "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $conn->error;
        }

        // ปิดการเชื่อมต่อ
        $conn->close();
        ?>
      </div>

      <!-- <div class="mb-3">
        <label for="protname" class="form-label">ชื่อโปรแกรมการรักษา</label>
        <input type="text" class="form-control" id="protname" name="protname" placeholder="ชื่อโปรแกรมการรักษา" value="<?= $_GET['protname']; ?>" required>
      </div> -->

      <div class="mb-3">
        <label for="date" class="form-label">วันที่นัดหมาย</label>
        <input type="date" class="form-control" id="date" name="date" required>
        <div class="invalid-feedback">กรุณากรอกวันเข้ารับบริการ</div>
      </div>

      <div class="mb-3">
        <label for="time" class="form-label">เวลานัดหมาย</label>
        <input type="time" class="form-control" name="time" required>
      </div>

      <div class="mb-3">
        <label for="title" class="form-label">หมายเหตุ</label>
        <input type="text" class="form-control" name="title" placeholder="หมายเหตุ">
      </div>

      <div class="form-group">
        <button type="submit" class="btn btn-success">เพิ่มข้อมูล</button>
        <button type="reset" class="btn btn-danger" onclick="window.location.href='appoint.php'">ยกเลิก</button>
      </div>
    </form>
  </div>

  <script>
    // กำหนดวันที่ปัจจุบันเป็นค่า min ของ input
    document.getElementById('date').setAttribute('min', new Date().toISOString().split('T')[0]);
  </script>
</body>

</html>