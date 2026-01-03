<?php
include ('navbar.php');
include ('conect.php');


$pro_id = $_GET['id'];

// คำสั่ง SQL เพื่อดึงข้อมูลการรักษา
$sql = "SELECT * FROM program
        WHERE Pro_id = ?";

// เตรียมและดำเนินการคำสั่ง SQL
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $pro_id);
$stmt->execute();
$result = $stmt->get_result();

// ตรวจสอบว่ามีข้อมูลหรือไม่
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $details = $row['Pro_detail'];
    $name = $row['Pro_name'];
    $type = $row['Pro_type'];
    $price = $row['Pro_price'];
    $round = $row['Pro_round'];
    $dates = $row['Pro_datestart'];
    $datee = $row['Pro_dateend'];
    $med = $row['Pro_med'];
} else {
    echo "ไม่พบข้อมูลการรักษานี้";
    exit();
}
$stmt->close();
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="">
</head>

<body>

<style>
    body {
      font-family: Arial, sans-serif;
    }
        .program {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-left: 400px;
            width: 80%;
            max-width: 900px;
        }

        h1 {
            text-align: left;
            margin-top: 20px;
            margin-bottom: 20px;
            font-size: 30px;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
            width: 48%;
        }

        label {
            margin-bottom: 5px;
        }

        input,
        textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            resize: vertical;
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
    <div class="program">
        <h1>ข้อมูลโปรแกรม</h1>
        <form>
            <div class="form-group">
                <label for="course_name">ชื่อโปรแกรม</label>
                <input value=<?php echo htmlspecialchars($name); ?> readonly>
            </div>
            <div class="form-group">
                <label for="course_datail">รายละเอียด</label>
                <textarea readonly><?php echo htmlspecialchars($details); ?></textarea>
            </div>
            <div class="form-group">
                <label for="pro_type">ประเภทโปรแกรม</label>
                <input value=<?php echo htmlspecialchars($type); ?> readonly>

            </div>
            <div class="form-group">
                <label for="course_price">ราคา</label>
                <input value=<?php echo htmlspecialchars($price); ?> readonly>
            </div>
            <div class="form-group">
                <label for="round">รอบการรักษา</label>
                <input value=<?php echo htmlspecialchars($round); ?> readonly>
            </div>
            <div class="form-group">
                <label for="medpro">ยาที่ใช้ในโปรแกรมนี้</label>
                <textarea readonly><?php echo htmlspecialchars($med); ?></textarea>
            </div>

            <div class="form-group">
                <label for="course_datestart">วันเริ่มแคมเปญ</label>
                <input value=<?php echo htmlspecialchars($dates); ?> readonly>
            </div>

            <div class="form-group">
                <label for="course_datefinish">วันสิ้นสุดแคมเปญ</label>
                <input value=<?php echo htmlspecialchars($datee); ?> readonly>
            </div>

            <a href="programhome.php" class="btn-back">กลับไปหน้าก่อน</a>
        </form>

    </div>
</body>

</html>
</form>
</div>
</body>

</html>