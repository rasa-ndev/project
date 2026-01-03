<?php
include("conect.php");
include("navbar.php");


$id = $_GET['id'];

$sql = "SELECT * FROM course where Co_id = $id";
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
    <link rel="stylesheet" href="">
</head>

<body>
    
    <body>
        <style>
            body {
                font-family: 'Roboto', sans-serif;

            }

            .coursedetail {
                max-width: 800px;
                /* width: 100%; */
                margin-left: 400px;
                padding: 20px;
                background-color: #ffffff;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                border-radius: 8px;
            }

            .title {
                font-size: 2em;
                color: #333;
                text-align: left;
                margin-bottom: 20px;
            }

            .course-details {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));

                gap: 20px;
            }

            .course-item {
                background-color: #eef1f8;
                padding: 15px;
                border-radius: 8px;

            }

            .course-item h2 {
                font-size: 1.2em;
                color: #555;
                margin-bottom: 10px;
            }

            .course-item p {
                font-size: 1em;
                color: #777;
                margin: 0;
            }



            .submit-button {
                display: block;
                width: 150px;
                margin: 8px auto 0;
                padding: 10px 20px;
                font-size: 1em;
                color: #fff;
                background-color: #1abc9c;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                transition: background-color 0.3s;
                justify-self: start;
            }

            .submit-button:hover {
                background-color: #16a085;
                justify-self: end;
                margin-left: auto;
            }
        </style>
        <div class="coursedetail">
            <?php

            if ($result->num_rows > 0) {
                // แสดงข้อมูลใน HTML
                echo '<div class="container">';
                echo '<h1 class="title">รายละเอียดคอร์สเพิ่มเติม</h1>';


                while ($row = $result->fetch_assoc()) {
                    echo '<div class="course-details">';
                    echo '<h2>' . htmlspecialchars($row["Co_name"], ENT_QUOTES, 'UTF-8') . '</h2>';
                    echo '<div class="">';
                    echo '</div>';
                    echo '<div class="course-item">';
                    echo '<h2>ราคา</h2>';
                    echo '<p>' . htmlspecialchars($row["Co_price"], ENT_QUOTES, 'UTF-8') . '</p>';
                    echo '</div>';
                    echo '<div class="course-item">';
                    echo '<h2>ส่วนลด</h2>';
                    echo '<p>' . htmlspecialchars($row["Co_discount"], ENT_QUOTES, 'UTF-8') . '</p>';
                    echo '</div>';
                    echo '<div class="course-item">';
                    echo '<h2>วัน เริ่มคอร์ส</h2>';
                    echo '<p>' . htmlspecialchars($row["Co_datestart"], ENT_QUOTES, 'UTF-8') . '</p>';
                    echo '</div>';
                    echo '<div class="course-item">';
                    echo '<h2>วัน จบคอร์ส</h2>';
                    echo '<p>' . htmlspecialchars($row["Co_datefinish"], ENT_QUOTES, 'UTF-8') . '</p>';
                    echo '</div>';
                    echo '<div class="course-item">';
                    echo '<h2>รายละเอียด</h2>';
                    echo '<p>' . htmlspecialchars($row["Co_detail"], ENT_QUOTES, 'UTF-8') . '</p>';
                    echo '</div>';
                    echo '</div>'; 
                }

                echo '<a href="addtreat.php?id=" . $row["Co_id"] ." class="submit-button">เลือกคอร์ส</a>';
                echo '</div>'; 
            } else {
                echo "No records found.";
            }

            // ปิดการเชื่อมต่อ
            $conn->close();
            ?>
        </div>
    </body>

</html>