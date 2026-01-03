<?php
include("navbar.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .main-content {
            /* display: flex; */
            margin-left: 200px;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin-top: 50px;
            flex-grow: 1;
            padding: 20px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(200px, 1fr));
            gap: 30px;
            /* ช่องว่างระหว่างการ์ด */
            width: 70%;
            margin: 0 auto;
        }

        .card {
            background-color: white;
            color: #333;
            padding: 20px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 120px;
            border-left: 5px solid #23b881;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .card i {
            font-size: 40px;
            color: #ccc;
            margin-right: 20px;
        }

        .card-content {
            display: flex;
            flex-direction: column;
        }

        .card-content p {
            font-size: 16px;
            color: #000000;
            margin-bottom: 8px;
        }

        .card-content h2 {
            font-size: 24px;
            color: #333;
        }

        /* แถบสีของการ์ดแต่ละใบ */
        .card:nth-child(1) {
            border-left-color: #4267b2;
        }

        .card:nth-child(2) {
            border-left-color: #f39c12;
        }

        .card:nth-child(3) {
            border-left-color: #e74c3c;
        }

        .card:nth-child(4) {
            border-left-color: #d63384;
        }

        .card:nth-child(5) {
            border-left-color: #23b881;
        }

        .card:nth-child(6) {
            border-left-color: #0dcaf0;
        }

        .card:nth-child(7) {
            border-left-color: #2ecc71;
        }

        .card:nth-child(8) {
            border-left-color: #ffc107;
        }

        .card:nth-child(9) {
            border-left-color: #9b59b6;
        }
    </style>
</head>

<body>
    <!-- <div class="container"> -->
        <div class="main-content">
            <!-- Card Grid -->
            <div class="card-grid">
                <div class="card" onclick="window.location.href='user.php'">
                    <i class="fas fa-user" style="color: #4267b2;"></i>
                    <div class="card-content">
                        <p>ข้อมูลสมาชิก</p>
                    </div>
                </div>
                <div class="card" onclick="window.location.href='customer.php'">
                    <i class="fas fa-users"  style="color:#f39c12;" ></i>
                    <div class="card-content">
                        <p>ข้อมูลผู้รับบริการ</p>
                    </div>
                </div>
                <div class="card" onclick="window.location.href='treatments.php'">
                    <i  class="fas fa-notes-medical" style="color: #e74c3c;"></i>
                    <div class="card-content">
                        <p>การรักษา</p>
                    </div>
                </div>
                <div class="card" onclick="window.location.href='appoint.php'">
                    <i class="fas fa-calendar" style="color: #d63384;"></i>
                    <div class="card-content">
                        <p>การนัดหมาย</p>
                    </div>
                </div>
                <div class="card" onclick="window.location.href='mmed.php'">
                    <i class="fa-solid fa-dice-d6" style="color: #23b881;"></i>
                    <div class="card-content">
                        <p>เวชภัณฑ์</p>
                    </div>
                </div>
                <div class="card" onclick="window.location.href='med.php'">
                    <i class="fas fa-pills" style="color: #0dcaf0;"></i>
                    <div class="card-content">
                        <p>การสั่งยา</p>
                    </div>
                </div>
                <div class="card" onclick="window.location.href='payment.php'">
                    <i class="fas fa-credit-card" style="color: #2ecc71;"></i>
                    <div class="card-content">
                        <p>การชำระเงิน</p>
                    </div>
                </div>
                <div class="card" onclick="window.location.href='package.php'">
                    <i  class="fas fa-file-alt" style="color: #ffc107;"></i>
                    <div class="card-content">
                        <p>โปรแกรมการรักษา</p>
                    </div>
                </div>
                <div class="card" onclick="window.location.href='report.php'">
                    <i class="fa-solid fa-chart-column" style="color: #9b59b6;"></i>
                    <div class="card-content">
                        <p>รายงาน</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Font Awesome Icon library -->
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>

</html>