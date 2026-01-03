<?php
include("conect.php");

$idpro = isset($_POST['idpro']) ? $_POST['idpro'] : '';
$idcus = isset($_POST['idcus']) ? $_POST['idcus'] : '';
$iddoc = isset($_POST['iddoc']) ? $_POST['iddoc'] : '';
$description = isset($_POST['description']) ? $_POST['description'] : '';
$date = isset($_POST['date']) ? $_POST['date'] : '';
$medicineOption = isset($_POST['medicineOption']) ? $_POST['medicineOption'] : '';
$results = isset($_POST['results']) ? $_POST['results'] : '';

$beforeImage = isset($_FILES['fileToUploadBefore']) ? $_FILES['fileToUploadBefore']['name'] : '';
$afterImage = isset($_FILES['fileToUploadAfter']) ? $_FILES['fileToUploadAfter']['name'] : '';

// ตรวจสอบว่าได้รับคำขออัปโหลดจากฟอร์มหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Directory ที่จะเก็บไฟล์อัปโหลด
    $target_dir = "../images/treat/before/";
    $target_dir1 = "../images/treat/after/";

    // จัดการอัปโหลดไฟล์ Before Image
    $target_file_before = $target_dir . basename($_FILES["fileToUploadBefore"]["name"]);
    $uploadOk = 1;
    $imageFileTypeBefore = strtolower(pathinfo($target_file_before, PATHINFO_EXTENSION));

    // จัดการอัปโหลดไฟล์ After Image
    $target_file_after = $target_dir1 . basename($_FILES["fileToUploadAfter"]["name"]);
    $imageFileTypeAfter = strtolower(pathinfo($target_file_after, PATHINFO_EXTENSION));

    // ตรวจสอบว่าไฟล์เป็นภาพจริงหรือไม่
    $checkBefore = getimagesize($_FILES["fileToUploadBefore"]["tmp_name"]);
    $checkAfter = getimagesize($_FILES["fileToUploadAfter"]["tmp_name"]);

    if ($checkBefore !== false && $checkAfter !== false) {
        echo "ไฟล์ Before Image เป็นรูปภาพ - " . $checkBefore["mime"] . ".<br>";
        echo "ไฟล์ After Image เป็นรูปภาพ - " . $checkAfter["mime"] . ".<br>";
    } else {
        echo 
        "<script>alert('ขออภัย, ไฟล์หนึ่งหรือทั้งสองไม่ใช่รูปภาพ');
                window.location.href = 'treatments.php';
            </script>";
        $uploadOk = 0;
    }

    // ตรวจสอบขนาดไฟล์
    if ($_FILES["fileToUploadBefore"]["size"] > 10000000 || $_FILES["fileToUploadAfter"]["size"] > 10000000) {
        echo 
        "<script>alert('ขออภัย, ไฟล์หนึ่งหรือทั้งสองมีขนาดใหญ่เกินไป');
                window.location.href = 'treatments.php';
            </script>";
        $uploadOk = 0;
    }

    // จำกัดประเภทไฟล์ที่อนุญาต
    if (($imageFileTypeBefore != "jpg" && $imageFileTypeBefore != "png" && $imageFileTypeBefore != "jpeg") ||
        ($imageFileTypeAfter != "jpg" && $imageFileTypeAfter != "png" && $imageFileTypeAfter != "jpeg")
    ) {
        echo "<script>alert('ขออภัย, อนุญาตให้เฉพาะไฟล์ JPG, JPEG, PNG เท่านั้น.');
                window.location.href = 'treatments.php';
            </script>";
        $uploadOk = 0;
    }

    // ตรวจสอบสถานะการอัปโหลดและทำการอัปโหลดไฟล์
    if ($uploadOk == 1) {
        if (
            move_uploaded_file($_FILES["fileToUploadBefore"]["tmp_name"], $target_file_before) &&
            move_uploaded_file($_FILES["fileToUploadAfter"]["tmp_name"], $target_file_after)
        ) {
            echo "ไฟล์ " . basename($_FILES["fileToUploadBefore"]["name"]) . " และ " . basename($_FILES["fileToUploadAfter"]["name"]) . " ถูกอัปโหลดเรียบร้อย.<br>";

            $beforeImage = basename($_FILES["fileToUploadBefore"]["name"]);
            $afterImage = basename($_FILES["fileToUploadAfter"]["name"]);

            // SQL query
            $sql = "INSERT INTO treatments (Prot_id, U_id, Cus_id, Treat_details, Treat_date,Treat_choice,Treat_results, Treat_picb, Treat_pica) 
            VALUES ('$idpro', '$iddoc', '$idcus', '$description', '$date','$medicineOption ','$results', '$beforeImage', '$afterImage')";

            // Executing the query
            if ($conn->query($sql) === TRUE) {
                echo "<script>
                alert('เพิ่มข้อมูลสำเร็จ');
                window.location.href = 'treatments.php';
              </script>";
            } else {
                echo 
                "<script>
                alert('ข้อผิดพลาด');
                window.location.href = 'treatments.php';
              </script>";
            }
        } else {
            echo  "<script>
            alert('ขออภัย, เกิดข้อผิดพลาดในการอัปโหลดไฟล์');
            window.location.href = 'treatments.php';
          </script>";
        }
    } else {
        echo 
        "<script>
            alert('ขออภัย, เกิดข้อผิดพลาดในการอัปโหลดไฟล์');
            window.location.href = 'treatments.php';
          </script>";
    }
}
