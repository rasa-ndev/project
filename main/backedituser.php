<?php

include("conect.php");

$id = isset($_POST['id']) ? $_POST['id'] : '';
$fname = isset($_POST['fname']) ? $_POST['fname'] : '';
$lname = isset($_POST['lname']) ? $_POST['lname'] : '';
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$address = isset($_POST['address']) ? $_POST['address'] : '';

// ตรวจสอบว่ามีไฟล์อัพโหลด
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["fileToUpload"])) {
    $target_dir = "../images/users" . DIRECTORY_SEPARATOR;
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // ตรวจสอบว่าไฟล์เป็นรูปภาพจริง
    if (isset($_POST["submit"])) {
        $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
        if ($check !== false) {
            echo "ไฟล์เป็นรูปภาพ - " . $check["mime"] . ".";
            $uploadOk = 1;
        } else {
            echo "ไฟล์ไม่ใช่รูปภาพ.";
            $uploadOk = 0;
        }
    }
    // ตรวจสอบขนาดไฟล์
    if ($_FILES["fileToUpload"]["size"] > 10000000) {
        echo "<script>alert('ขออภัย, ไฟล์ของคุณมีขนาดใหญ่เกินไป.');
                window.location.href = 'user.php';
            </script>";
        $uploadOk = 0;
    }

    // จำกัดประเภทไฟล์ที่อนุญาต
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        echo  "<script>alert('อนุญาตให้เฉพาะไฟล์ JPG, JPEG, PNG เท่านั้น.');
                window.location.href = 'addu.php';
            </script>";
        $uploadOk = 0;
    }

    // ตรวจสอบสถานะการอัปโหลด
    if ($uploadOk == 0) {
        echo "<script>alert('ขออภัย, ไฟล์ของคุณไม่ได้ถูกอัปโหลด.');
                window.location.href = 'addu.php';
            </script>";
    } else {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "ไฟล์ " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " ได้ถูกอัปโหลดแล้ว.";

            // บันทึกข้อมูลรูปภาพลงในฐานข้อมูล
            $filename = $conn->real_escape_string(basename($_FILES["fileToUpload"]["name"]));

            // ใช้คำสั่ง UPDATE แบบถูกต้อง
            $sql = "UPDATE user 
                    SET U_fname = ?, 
                        U_lname = ?, 
                        Username = ?, 
                        Password = ?, 
                        U_phone = ?, 
                        U_email = ?, 
                        U_address = ?, 
                        U_pic = ? 
                    WHERE U_id = ?";

            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("ssssssssi", $fname, $lname, $username, $password, $phone, $email, $address, $filename, $id);

                if ($stmt->execute()) {
                    echo "<script>
                            alert('อัปเดตข้อมูลสำเร็จ');
                            window.location.href = 'user.php';
                        </script>";
                } else {
                    echo 
                    "<script>
                            alert('ข้อผิดพลาด');
                            window.location.href = 'user.php';
                        </script>";
                }

                $stmt->close();
            } else {
                echo  "<script>
                alert('ข้อผิดพลาด');
                window.location.href = 'user.php';
            </script>"; 
                
            }

        } else {
            echo "<script>
                alert('ขออภัย, มีข้อผิดพลาดในการอัปโหลดไฟล์ของคุณ');
                window.location.href = 'user.php';
            </script>"; 
        }
    }
}
// ปิดการเชื่อมต่อ
$conn->close();
?>
