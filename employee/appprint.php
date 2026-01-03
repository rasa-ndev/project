<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบนัดหมาย</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .appointment-card {
            padding: 30px;
            margin: 40px auto;
            max-width: 700px;
            background-color: #fff;
            font-size: 1.2rem;
            border: 2px solid #000;
            /* เพิ่มเส้นขอบ */
        }

        .clinic-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .clinic-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .clinic-header p {
            font-size: 20px;
            color: #555;
        }

        .appointment-details h4 {
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 25px;
            text-align: center;
        }

        .appointment-info {
            margin-bottom: 20px;

        }

        .appointment-info p {
            margin: 0;
            margin-top: 10px;
        }

        .contact-info {
            margin-top: 80px;
            text-align: center;
            font-size: 1rem;
            color: #555;
        }

        .contact-info p {
            margin-top: 20px;
        }

        @media print {

            /* ซ่อนปุ่มพิมพ์ */
            .btn-print {
                display: none;
            }

            /* กำหนดขนาดหน้ากระดาษ A5 */
            @page {
                size: A5 portrait;
                margin: 10mm;
            }

            /* ปรับแต่งขอบเขตของเนื้อหาให้พอดีกับหน้ากระดาษ */
            body {
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .appointment-card {
                margin: 0;
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="appointment-card">
            <div class="clinic-header">
                <h1>Clinic ABC</h1>
                <p>ที่อยู่: 123/45 ถนนศรีสวัสดิ์ มหาสารคาม 10100</p>
                <p>โทร: 02-123-4567</p>
            </div>

            <div class="appointment-details">
                <h4>ใบนัดหมาย</h4>
                <?php
                include('conect.php');

                $appointment_id = isset($_GET['ida']) ? $_GET['ida'] : 1;
                $customer_id = isset($_GET['idc']) ? $_GET['idc'] : 1;

                $sql = $conn->prepare("SELECT * FROM appointment 
                                        JOIN customer ON appointment.Cus_id = customer.Cus_id 
                                        JOIN user ON appointment.U_id = user.U_id 
                                        WHERE appointment.App_id = ? AND appointment.Cus_id = ?");
                $sql->bind_param('ii', $appointment_id, $customer_id);
                $sql->execute();
                $result = $sql->get_result();
                $row = $result->fetch_assoc();

                if ($row) {
                    echo "
                    <div class='appointment-info'>
                        <p><strong>ชื่อ-นามสกุลผู้เข้ารับบริการ:</strong> {$row['Cus_fname']} {$row['Cus_lname']}</p>
                        <p><strong>วันที่นัดหมาย:</strong> " . date("d-m-Y", strtotime($row['App_date'])) . "</p>
                        <p><strong>เวลานัดหมาย:</strong> " . date("H:i", strtotime($row['App_time'])) . " น.</p>
                        <p><strong>แพทย์ผู้ดูแล:</strong>  {$row['U_fname']} {$row['U_lname']}</p>
                    </div>";
                } else {
                    echo "<p>ไม่พบข้อมูลการนัดหมาย</p>";
                }
                ?>
            </div>

            <div class="contact-info">
                <p>หากมีคำถามเพิ่มเติม</p>
                <p>โปรดติดต่อคลินิกที่หมายเลข: 02-123-4567</p>
            </div>
        </div>

        <!-- ปุ่มพิมพ์ -->
        <div class="text-center">
            <button class="btn btn-primary btn-print mt-3" onclick="window.print()">พิมพ์ใบนัด</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>