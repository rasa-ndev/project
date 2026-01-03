<?php
include("conect.php");
include("navbar.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatment Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .Treatment {
            width: 60%;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .treatment-details {
            margin: 20px 0;
        }

        .treatment-details h3 {
            color: #555;
            margin-bottom: 10px;
        }

        .treatment-details p {
            color: #666;
            line-height: 1.2;
        }

        .treatment-details label {
            font-weight: bold;
            color: #333;
        }

        .treatment-summary {
            margin-top: 30px;
        }

        .treatment-summary h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .treatment-summary table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .treatment-summary table,
        th,
        td {
            border: 1px solid #ddd;
        }

        .treatment-summary th,
        td {
            padding: 10px;
            text-align: left;
        }

        .treatment-summary th {
            color: #fff;
            background-color: #00bfa5;
        }

        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background-color: #FF3333;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }

        .btn-back:hover {
            background-color: #FF6666;
        }
    </style>
</head>

<body>

    <div class="Treatment">
        <h2>การรักษาทั้งหมด</h2>

        <div class="treatment-details">
            <h3>ข้อมูลส่วนบุคคล</h3>
            <p><label>ชื่อ: <?= $_GET['name']; ?></label></p>
            <p><label>เบอร์โทรติดต่อ: <?= $_GET['phone']; ?></label></p>
            <p><label>โรคประจำตัว: <?= $_GET['dis']; ?></label></p>
            <p><label>วันที่เริ่มการรักษา: <?= $_GET['date']; ?></label></p>
        </div>

        <div class="treatment-summary">
            <h3>สรุปการรักษา</h3>
            <?php
            include("conect.php");
            $id = $_GET['id'];

            // Query นับจำนวนการรักษาที่ผ่านมาของแต่ละโปรแกรม
            $sql ="SELECT 
            treatments.Treat_id, 
            treatments.Treat_results, 
            treatments.Treat_details, 
            treatments.Treat_date, 
            programtreat.Prot_name,
            programtreat.Prot_id, 
            programtreat.prot_durat,
            COUNT(t2.Treat_id) AS round_num
        FROM 
            treatments 
        INNER JOIN 
            programtreat ON treatments.Prot_id = programtreat.Prot_id
        INNER JOIN 
            customer ON treatments.Cus_id = customer.Cus_id
        LEFT JOIN 
            treatments AS t2 ON t2.Prot_id = treatments.Prot_id AND t2.Cus_id = treatments.Cus_id
        WHERE 
            customer.Cus_id = '$id'
        GROUP BY 
            treatments.Treat_id
        ORDER BY 
            Treat_date ASC";
        
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                echo "<table border='1'>
                        <tr>
                            <th>ชื่อโปรแกรมรักษา</th>
                            <th>วันที่รักษา</th>
                            <th>ผลการรักษา</th>
                            <th>รอบการรักษา</th>
                        </tr>";

                // ใช้ตัวแปรนี้เพื่อเช็คการนับรอบ
                $display_round = 1; // ตัวแปรเริ่มต้นสำหรับการแสดงหมายเลขรอบ
                $previous_prot_id = null; // ตัวแปรเก็บ ID ของโปรแกรมก่อนหน้า

                while ($row = $result->fetch_assoc()) {
                    $round_num = $row['round_num']; // ค่าจากฐานข้อมูล
                    $prot_durat = $row['prot_durat'];

                    // เช็คว่าเป็นโปรแกรมใหม่หรือไม่
                    if ($previous_prot_id !== $row['Prot_id']) {
                        $display_round = 1; // เริ่มนับใหม่ถ้าเป็นโปรแกรมใหม่
                    }

                    // แสดงรอบการรักษา และตรวจสอบว่าครบหรือยัง
                    if ($round_num >= $prot_durat) {
                        $round_status = "ครบรอบการรักษา";
                    } else {
                        // แสดงหมายเลขรอบตามวันที่
                        $round_status = "รอบที่ $display_round จากทั้งหมด $prot_durat";
                        $display_round++; // เพิ่มค่า display_round สำหรับรอบถัดไป
                    }

                    echo "<tr>
                            <td>" . $row['Prot_name'] . "</td>
                            <td>" . $row['Treat_date'] . "</td>
                            <td>" . $row['Treat_results'] . "</td>
                            <td>" . $round_status . "</td>
                          </tr>";

                    $previous_prot_id = $row['Prot_id']; // อัปเดต ID ของโปรแกรมล่าสุด
                }

                echo "</table>";
            } else {
                echo "ไม่พบข้อมูลประวัติการรักษา.";
            }
            $conn->close();
            ?>
        </div>

        <a href="treatments.php" class="btn-back">กลับไปหน้าก่อน</a>
    </div>

</body>

</html>
