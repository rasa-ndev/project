<?php
include("conect.php");
include("navbar.php");

$sql = "SELECT programtreat.Prot_id, 
programtreat.Prot_status,
customer.Cus_id, customer.Cus_fname, customer.Cus_lname,
user.U_id, user.U_fname, user.U_lname,
program.Pro_id, program.Pro_name,program.Pro_type 
FROM programtreat
INNER JOIN customer ON programtreat.Cus_id = customer.Cus_id
INNER JOIN user ON programtreat.U_id = user.U_id
INNER JOIN program ON programtreat.Pro_id = program.Pro_id -- เข้าร่วมกับตาราง program
WHERE programtreat.Prot_status = 'ดำเนินการอยู่'
ORDER BY programtreat.Prot_id DESC ";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .prot {
            max-width: 1200px;
            margin-left: 300px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: left;
            font-size: 25px;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #00bfa5;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        td {
            color: #555;
        }
    </style>
</head>

<body>
    <div class="prot">
        <h2>โปรแกรมที่ถูกเลือก</h2>
        <?php
        $totalRows = $result->num_rows;
        if ($result->num_rows > 0) {
            echo "<table border='1'>
                <thead>
                    <tr>
                        <th>ลำดับ</th>
                        <th>ชื่อ</th>
                        <th>นามสกุล</th>
                        <th>ชื่อโปรแกรม</th>
                        <th>ประเภทโปรแกรม</th>
                    </tr>
                </thead>
                <tbody>";
            $counter = $totalRows;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                 <td>" . $counter-- . "</td>
                 <td>" . htmlspecialchars($row["Cus_fname"]) . "</td>
                 <td>" . htmlspecialchars($row["Cus_lname"]) . "</td>
                <td>" . htmlspecialchars($row["Pro_name"]) . "</td>
                <td>" . htmlspecialchars($row["Pro_type"]) . "</td>
                    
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