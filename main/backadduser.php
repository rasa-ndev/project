<?php

include("conect.php");

$number = isset($_POST['number']) ? $_POST['number'] : '';
$fName = isset($_POST['fName']) ? $_POST['fName'] : '';
$lName = isset($_POST['lName']) ? $_POST['lName'] : '';
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$position = isset($_POST['position']) ? $_POST['position'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$address = isset($_POST['address']) ? $_POST['address'] : '';
$birth = isset($_POST['birth']) ? $_POST['birth'] : '';
$gender = isset($_POST['gender']) ? $_POST['gender'] : '';
// $image = isset($_POST['image']) ? $_POST['image'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
            echo "<script>
            alert('ขออภัย, ไฟล์ของคุณมีขนาดใหญ่เกินไป.');
            window.location.href = 'user.php';
        </script>";
        $uploadOk = 0;
    }

    // จำกัดประเภทไฟล์ที่อนุญาต
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        echo "ขออภัย, อนุญาตให้เฉพาะไฟล์ JPG, JPEG, PNG เท่านั้น.";
        $uploadOk = 0;
    }

    // ตรวจสอบสถานะการอัปโหลด
    if ($uploadOk == 0) {
        echo "<script>
            alert('ขออภัย, ไฟล์ของคุณไม่ได้ถูกอัปโหลด.');
            window.location.href = 'user.php';
        </script>";
    } else {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "ไฟล์ " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " ได้ถูกอัปโหลดแล้ว.";

            // บันทึกข้อมูลรูปภาพลงในฐานข้อมูล
            $filename = $conn->real_escape_string(basename($_FILES["fileToUpload"]["name"]));
            $sql = "INSERT INTO  user (U_lic,U_fname, U_lname, Username, Password, Role_id, U_phone, U_email, U_address, U_birth, U_sex, U_pic) VALUES ('$number','$fName', '$lName', '$username', '$password', '$position', '$phone', '$email', '$address', '$birth', '$gender', '$filename')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>
                        alert('เพิ่มข้อมูลสำเร็จ');
                        window.location.href = 'user.php';
                    </script>";
            } else {
                echo "<script>
                        alert('เกิดข้อผิดพลาด');
                        window.location.href = 'user.php';
                    </script>";
            }
        } else {
            echo "<script>
            alert('ขออภัย, มีข้อผิดพลาดในการอัปโหลดไฟล์ของคุณ.');
            window.location.href = 'user.php';
            </script>";
            
        }
    }
}

$conn->close();
