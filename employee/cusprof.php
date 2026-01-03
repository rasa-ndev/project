<?php
include("conect.php");
include("navbar.php");
$id = $_GET['id'];

// echo $id;


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href=>
</head>
<style>
    body {
        font-family: Arial, sans-serif;


    }


    .displaycus {
        background-color: #fff;
        justify-content: center;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        width: 1000px;
        /* ปรับขนาดความกว้างของ container */
        margin-left: 400px;

    }

    h2 {
        margin-bottom: 20px;
        text-align: center;
        /* จัดการจัดตำแหน่งข้อความกลางแนว */
        color: #333;
        /* สีของข้อความ */
    }

    .showimg img {
        border-radius: 50%;
        width: 150px;
        /* Adjust size as needed */
        height: 150px;
        /* Adjust size as needed */
        object-fit: cover;
        align-items: center;
    }

    .showuser {
        margin-bottom: 5px;
        padding: 5px;
        border-bottom: 1px solid #ddd;
    }

    .showuser label {
        font-weight: bold;
        margin-right: 10px;
    }

    .showuser {
        font-size: 20px;
        color: #333;
    }

    .showuser:nth-child(odd) {
        background-color: #f9f9f9;
    }

    .showuser img {
        max-width: 100px;
        height: auto;
    }


    label {
        margin-top: 10px;
        font-weight: bold;
        /* ทำให้ตัวหนังสือตัวอักษรหนาขึ้น */
    }

    input[type="text"],
    input[type="email"] {
        width: 500px;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 3px;
    }

    .button {
        justify-content: center;
        align-items: center;
        margin: center;
    }

    .tabs {
        margin-bottom: 20px;
    }

    .tab-button {
        padding: 10px 20px;
        cursor: pointer;
        background-color: #ddd;
        color: #000;
        border: none;
        border-radius: 5px 5px 0 0;
        margin-right: 5px;
    }

    .tab-button.active {
        background-color: #00bfa5;
    }

    .tab-content {
        display: none;
        padding: 20px;
        border-radius: 0 0 5px 5px;
    }

    .tab-content.active {
        display: block;
    }

    .showuser {
        margin-bottom: 10px;
    }

    .showuser label {
        font-weight: bold;
    }
</style>

<body>

    <div class="displaycus">
        <h2 style="margin-top: 30px;">ข้อมูลส่วนบุคคล</h2>
        <div class="tabs">
            <button id="btn1" class="tab-button active" onclick="showTab('tab1')">ประวัติส่วนบุคคล</button>
            <button id="btn2" class="tab-button" onclick="showTab('tab2')">ประวัติการรักษา</button>
        </div>
        <div id="tab1" class="tab-content active">
            <?php
            include("conect.php");

            // Assume you have $conn established
            $id = $_GET['id']; // or however you are retrieving the ID
            $sql = "SELECT * FROM customer WHERE Cus_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<img style='border-radius: 50%; width: 150px; height: 150px; object-fit: cover; display: block; margin: 0 auto;' src='../images/customer/" . htmlspecialchars($row["Cus_pic"]) . "'>";

                    echo "<div class='showuser'><label>ชื่อ: </label>" . htmlspecialchars($row["Cus_fname"]) . "</div>";
                    echo "<div class='showuser'><label>นามสกุล: </label>" . htmlspecialchars($row["Cus_lname"]) . "</div>";
                    echo "<div class='showuser'><label>วันเข้ารับบริการ: </label>" . htmlspecialchars($row["Cus_date"]) . "</div>";
                    echo "<div class='showuser'><label>เพศ: </label>" . htmlspecialchars($row["Cus_sex"]) . "</div>";
                    echo "<div class='showuser'><label>ที่อยู่: </label>" . htmlspecialchars($row["Cus_address"]) . "</div>";
                    echo "<div class='showuser'><label>เบอร์โทรศัพท์: </label>" . htmlspecialchars($row["Cus_phone"]) . "</div>";
                    echo "<div class='showuser'><label>น้ำหนัก: </label>" . htmlspecialchars($row["Cus_weight"]) . "</div>";
                    echo "<div class='showuser'><label>ส่วนสูง: </label>" . htmlspecialchars($row["Cus_height"]) . "</div>";
                    echo "<div class='showuser'><label>กรุ๊ปเลือด: </label>" . htmlspecialchars($row["Cus_blood"]) . "</div>";
                    echo "<div class='showuser'><label>รายละเอียดเพิ่มเติม: </label>" . htmlspecialchars($row["Cus_detail"]) . "</div>";
                    echo "<div class='showuser'><label>การแพ้ยา: </label>" . htmlspecialchars($row["Cus_allergic"]) . "</div>";
                    echo "<div class='showuser'><label>โรคประจำตัว: </label>" . htmlspecialchars($row["Cus_disease"]) . "</div>";
                }
            } else {
                echo "ไม่มีข้อมูล";
            }
            ?>
        </div>

        <div id="tab2" class="tab-content">

            <style>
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

                .treatment-details {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                }

                h3 {
                    color: #333;
                }

                p {
                    margin: 10px 0;
                }

                label {
                    font-weight: bold;
                }
            </style>


            <div class="Treatment">
                <div class="treatment-summary">
                    <h3>ประวัติการรักษา</h3>
                    <?php
                    include("conect.php");
                    $id = $_GET['id'];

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

                    </table>
                </div>

                <a href="customer.php" class="btn-back">กลับไปหน้าก่อน</a>
            </div>

</body>

</html>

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
</body>

</html>