<?php
include("conect.php");
include("navbar.php");
?>

<!DOCTYPE html>
<html>

<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    .pay {
      max-width: 1200px;
      margin-left: 300px;
      background-color: #fff;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }


    h3 {
      font-size: 25px;
      margin-bottom: 20px;
      text-align: center;
    }

    button {
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      background-color: #198754;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      width: 100px;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #20c997;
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

    .table th,
    .table td {
      vertical-align: middle;
    }
  </style>
  </style>
  <div class="pay">

    <h3>เลือกโปรแกรมการชำระเงิน</h3>
    <form method="POST" action="addpay.php">
      <div class="text-center mt-4" style="margin-top: 20px; margin-bottom:30px">
        <a href="payment_list.php" class="btn btn-secondary">รายการชำระเงินแล้ว</a>
      </div>
      <table class="table">
        <thead>
          <tr>
            <th>เลือก</th>
            <th>ลำดับ</th>
            <th>โปรแกรมการรักษา</th>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>เบอร์โทร</th>
            <th>สถานะ</th>

          </tr>
        </thead>
        <tbody>
          <?php
          $query =  "SELECT 
                treatments.Treat_id,  -- ไอดีการรักษา
                treatments.Treat_date, -- วันที่รักษา
                programtreat.Prot_id, 
                programtreat.Prot_name, 
                programtreat.Prot_detail, 
                programtreat.Prot_price, 
                programtreat.Prot_type, 
                customer.Cus_id, 
                customer.Cus_fname, 
                customer.Cus_lname, 
                customer.Cus_phone, 
                payitem.Payi_status 
            FROM treatments 
            INNER JOIN programtreat ON treatments.Prot_id = programtreat.Prot_id
            INNER JOIN customer ON treatments.Cus_id = customer.Cus_id
            LEFT JOIN payitem ON treatments.Treat_id = payitem.Treat_id  -- เชื่อมกับ Treat_id
            ORDER BY treatments.Treat_id DESC";  // แสดงรายการล่าสุดตามไอดีการรักษา (Treat_id)

          $result = $conn->query($query);
          if ($result->num_rows > 0) {
            $sequence = $result->num_rows;
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                <td><input type='checkbox' name='selectedItems[]' value='" . $row["Prot_id"] . "|" . $row["Cus_id"] . "|" . $row["Treat_id"] . "'></td>
                <td>" . $sequence . "</td>
                <td>" . htmlspecialchars($row["Prot_name"]) . "</td>
                <td>" . htmlspecialchars($row["Cus_fname"]) . "</td>
                <td>" . htmlspecialchars($row["Cus_lname"]) . "</td>
                <td>" . htmlspecialchars($row["Cus_phone"]) . "</td>
                <td>" . ($row["Payi_status"] ? htmlspecialchars($row["Payi_status"]) : 'รอชำระเงิน') . "</td>
            </tr>";
              $sequence--;
            }
          }
          ?>

        </tbody>
      </table>
      <button type="submit" class="btn btn-success" onclick="return validateForm()">ชำระเงิน</button>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
      function validateForm() {
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        const anyChecked = Array.from(checkboxes).some(chk => chk.checked);

        if (!anyChecked) {
          alert('กรุณาเลือกรายการชำระเงิน');
          return false; // ป้องกันการส่งฟอร์ม
        }
        return true; // อนุญาตให้ส่งฟอร์ม
      }
    </script>



  </div>
</body>

</html>