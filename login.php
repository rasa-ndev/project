<?php
include('conect.php');

// เริ่มเซสชัน
session_start();

// ตรวจสอบว่ามีการส่งคำขอ HTTP แบบ POST มาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่า Email และ Password จากแบบฟอร์ม
    $username = $_POST["username"];
    $password = $_POST["password"];

    // คำสั่ง SQL สำหรับตรวจสอบผู้ใช้
    $stmt = $conn->prepare("SELECT U_id, Username, Password, Role_id FROM user WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    // ตรวจสอบว่ามีผู้ใช้งานหรือไม่
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($UID, $UserName, $Password, $RoleID);
        $stmt->fetch();

        // ตรวจสอบรหัสผ่าน
        if ($password == $Password) {
            // รหัสผ่านถูกต้อง - สร้างเซสชัน
            $_SESSION["UserName"] = $UserName;
            $_SESSION["RoleID"] = $RoleID;
            $_SESSION["UID"] = $UID; // เก็บค่า 'uid' ไว้ในเซสชัน

            // ตรวจสอบสถานะผู้ใช้
            if ($RoleID == "1") {
                header("Location: medical/homedoc.php"); //ตำแหน่งไฟล์ home ของแพทย์
            } elseif ($RoleID == "2") {
                header("Location: employee/home.php"); //ตำแหน่งไฟล์ home ของเจ้าหน้าที่คลินิก
            } elseif ($RoleID == "3") {
                header("Location: main/homeadmin.php"); //ตำแหน่งไฟล์ home ของแอดมิน
            }else {
                // รหัสผ่านไม่ถูกต้อง
                $errorPassword = "รหัสผ่านไม่ถูกต้อง";
            }
        } else {
            // ไม่พบบัญชีผู้ใช้งาน
            $noData = "ไม่พบบัญชีผู้ใช้งาน";
        }
    }

    // ปิดคำสั่ง SQL และปิดการเชื่อมต่อกับฐานข้อมูล
    $stmt->close();
    $conn->close();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Login</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <div class="login-container">
        <h2>Clinic Management System</h2>
        <form action="login.php" method="post">
            <div class="form-group">
                <label for="username">ชื่อผู้ใช้งาน</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">รหัสผ่าน</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" value="submit" class="btn btn-login">เข้าสู่ระบบ</button>
        </form>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var errorPassword = "<?php echo isset($errorPassword) ? $errorPassword : '' ?>";

            if (errorPassword !== "") {
                alert(errorPassword); // แสดงป็อปอัพที่เป็นตัวอักษร
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var noData = "<?php echo isset($noData) ? $noData : '' ?>";

            if (noData !== "") {
                alert(noData); // แสดงป็อปอัพที่เป็นตัวอักษร
            }
        });
    </script>
</body>

</html>