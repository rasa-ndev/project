<?php

include("navbar.php");
include("conect.php");

// ดึงข้อมูลทั้งหมดจากฐานข้อมูล
$sql = "SELECT Ad_id, Ad_fname, Ad_lname, Ad_phone, Ad_email, Ad_user, Ad_pw FROM admin";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>การตั้งค่า</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>

<body style="margin: 0;">
    <style >
    body {

    font-family: 'Arial', sans-serif;

}

.displayadmin {
    background-color: #fff;
    justify-content: center;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 800px;
    /* ปรับขนาดความกว้างของ container */
     margin-left: 400px; 
}
h1 {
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
    margin-bottom: 10px;
    padding: 5px;
    border-bottom: 1px solid #ddd;
}

.showuser label {
    font-weight: bold;
    margin-right: 10px;
}

.showuser {
    margin-bottom: 20px;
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
        
    </style>

     <div class="navbar1">
        <a href="home.php">หน้าหลัก</a>
        <a href="#services">คู่มือ</a>
        <a href="#contact">ติดต่อ</a>
    </div>
    <div class="navbar2">
        <div class="logo">
            <img src="../images/logo.png" alt="" style="width: 50px; height: 50px;" >
            <p style="margin-left: 15px; color:white; font-size: 20px;">Clinic ABC</p>
        </div>
        <a href="admin.php">ผู้ดูแลระบบ</a>
        <a href="setting.php">ข้อมูลคลินิก</a>
        <a href="login.php">ออกจากระบบ</a>
    </div> 
    <div class="displayadmin">
        <h1>ผู้ดูเเลระบบ</h1>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                echo "<div class='showuser'>";
                echo "<label for='number'>ชื่อ: </label>";
                echo $row["Ad_fname"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='name'>นามสกุล: </label>";
                echo $row["Ad_lname"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='phone'>เบอร์โทรศัพท์ติดต่อ: </label>";
                echo $row["Ad_phone"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='email'>อีเมลล์: </label>";
                echo $row["Ad_email"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='username'>ชื่อผู้ใช้: </label>";
                echo $row["Ad_user"];
                echo "</div>";

                echo "<div class='showuser'>";
                echo "<label for='password'>รหัสผ่าน: </label>";
                echo $row["Ad_pw"];
                echo "</div>";
            }
        } else {
            echo "0 results";
        }
        $conn->close();
        ?>
    </div>


</body>

</html>