<?php
include("conect.php");


$fName = isset($_POST['fName']) ? $_POST['fName'] : '';
$lName = isset($_POST['lName']) ? $_POST['lName'] : '';
$date = isset($_POST['date']) ? $_POST['date'] : '';
$gender = isset($_POST['gender']) ? $_POST['gender'] : '';
$address = isset($_POST['address']) ? $_POST['address'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$weight = isset($_POST['weight']) ? $_POST['weight'] : '';
$height = isset($_POST['height']) ? $_POST['height'] : '';
$blood = isset($_POST['blood']) ? $_POST['blood'] : '';
$detail = isset($_POST['detail']) ? $_POST['detail'] : '';
$allergic = isset($_POST['allergic']) ? $_POST['allergic'] : '';
$disease = isset($_POST['disease']) ? $_POST['disease'] : '';



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $target_dir = "../images/customer" . DIRECTORY_SEPARATOR;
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
                window.location.href = 'customer.php';
            </script>";
        $uploadOk = 0;
    }

    // จำกัดประเภทไฟล์ที่อนุญาต
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        echo "<script>alert('อนุญาตให้เฉพาะไฟล์ JPG, JPEG, PNG เท่านั้น.');
                window.location.href = 'addc.php';
            </script>";
        $uploadOk = 0;
    }

    // ตรวจสอบสถานะการอัปโหลด
    if ($uploadOk == 0) {
        echo "ขออภัย, ไฟล์ของคุณไม่ได้ถูกอัปโหลด.";
    } else {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "ไฟล์ " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " ได้ถูกอัปโหลดแล้ว.";

            // บันทึกข้อมูลรูปภาพลงในฐานข้อมูล
            $filename = $conn->real_escape_string(basename($_FILES["fileToUpload"]["name"]));
            $sql = "INSERT INTO  customer (Cus_fname,Cus_lname,Cus_date,Cus_sex,Cus_address, Cus_phone, Cus_weight ,Cus_height,Cus_blood, Cus_detail,Cus_allergic,Cus_disease,Cus_pic) VALUES ('$fName', '$lName', '$date','$gender','$address', '$phone', '$weight','$height' ,'$blood', '$detail','$allergic','$disease','$filename')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>
                      alert('เพิ่มข้อมูลสำเร็จ');
                      window.location.href = 'customer.php';
                  </script>";
            } else {
                echo "<script>
                      alert('เกิดข้อผิดพลาด');
                      window.location.href = 'customer.php';
                  </script>";
            }
        } else {
            echo "<script>
                      alert('เกิดข้อผิดพลาดในการอัพโหลดไฟล์');
                      window.location.href = 'addc.php';
                  </script>";
        }
    }
}


$conn->close();
