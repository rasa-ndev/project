<?php

include("navbar.php");
include("conect.php");

$id = $_GET['id'];

$sql ="SELECT U_id,U_lic, U_fname, U_lname, Username, Password, Role_name, U_phone, U_email, U_address, U_birth, U_sex,U_pic 
        FROM user 
        JOIN role ON user.Role_id = role.Role_id 
        where U_id = $id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="userprof.css">
</head>

<body>
    
    <div class="displayuser">
        <h2 style="margin-top: 30px;">ข้อมูลส่วนบุคคล</h2>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<img style='border-radius: 50%; width: 150px; height: 150px; object-fit: cover; display: block; margin: 0 auto;' src='../images/users/" . $row["U_pic"] . "'>";

                echo "<div class='showuser'>";
                echo "<label for='number'>เลขที่ใบอนุญาต: </label>";
                echo  $row["U_lic"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='U_fname'>ชื่อ: </label>";
                echo $row["U_fname"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='U_lname'>นามสกุล: </label>";
                echo  $row["U_lname"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='Username'>ชื่อผู้ใช้ในระบบ: </label>";
                echo $row["Username"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='password'>รหัสผ่าน: </label>";
                echo $row["Password"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='position'>ตำเเหน่ง: </label>";
                echo $row["Role_name"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='phone'>เบอร์โทรศัพท์: </label>";
                echo $row["U_phone"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='email'>อีเมล: </label>";
                echo $row["U_email"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='address'>ที่อยู่: </label>";
                echo $row["U_address"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='birth'>วันเดือนปีเกิด: </label>";
                echo $row["U_birth"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='gender'>เพศ: </label>";
                echo $row["U_sex"];
                echo "</div>";
            }
        } else {
            echo "ไม่มีข้อมูล";
        }

        ?>
    </div>