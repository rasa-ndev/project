<?php
include("conect.php");
include("navbar.php");


$treat_id = $_GET['id'];

$sql = "SELECT treatments.Treat_id, treatments.Treat_details, treatments.Treat_picb, treatments.Treat_pica, treatments.Treat_date, 
               programtreat.Prot_name, user.U_fname, user.U_lname
        FROM treatments 
        INNER JOIN programtreat ON treatments.Prot_id = programtreat.Prot_id
        INNER JOIN user ON treatments.U_id = user.U_id
        WHERE treatments.Treat_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $treat_id);
$stmt->execute();
$result = $stmt->get_result();

// ตรวจสอบว่ามีข้อมูลหรือไม่
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $treat_details = $row['Treat_details'];
    $treat_picb = $row['Treat_picb'];
    $treat_pica = $row['Treat_pica'];
    $treat_date = $row['Treat_date'];
    $prot_name = $row['Prot_name'];
    $u_fname = $row['U_fname'];
    $u_lname = $row['U_lname'];
} else {
    echo "ไม่พบข้อมูลการรักษานี้";
    exit();
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดการรักษา</title>
    <style>
        .treatdet {
            
            width: 60%;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            text-align: center;
            font-size: 25px;
        }
        
        .image-gallery {
            display: flex;
            justify-content: space-around;
        }

        .image-gallery {
            text-align: center;
            
        }
        h3{
            text-align: center;
            margin-top: 30px;
            font-size: 20px;
        }

        img {
            max-width: 100%;
            height: 350px;
        }
        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background-color: #FF3333;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            margin-top: 50px;
        }

        .btn-back:hover {
            background-color: #FF6666;
        }
    </style>
</head>
<body>
    <div class="treatdet">
        <h1>รายละเอียดการรักษา</h1>
        <p><strong>ชื่อโปรแกรมการรักษา:</strong> <?php echo htmlspecialchars($prot_name); ?></p>
        <p><strong>รายละเอียดการรักษา:</strong> <?php echo htmlspecialchars($treat_details); ?></p>
        <p><strong>วันที่รักษา:</strong> <?php echo htmlspecialchars($treat_date); ?></p>
        <p><strong>ผู้ทำการรักษา:</strong> <?php echo htmlspecialchars($u_fname . " " . $u_lname); ?></p>

        <h2>ภาพก่อนและหลังการรักษา</h2>
        <div class="image-gallery">
            <div>
                <h3>ก่อนการรักษา</h3>
                <img src="../images/treat/before/<?php echo htmlspecialchars($treat_picb); ?>" alt="Before Image">
            </div>
            <div>
                <h3>หลังการรักษา</h3>
                <img src="../images/treat/after/<?php echo htmlspecialchars($treat_pica); ?>" alt="After Image">
            </div>
        </div>
        <a href="treatments.php" class="btn-back">กลับไปหน้าก่อน</a>
    </div>
</body>
</html>
