<?php
include("conect.php");

$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $owner = isset($_POST['owner']) ? $_POST['owner'] : '';

    // Check if file was uploaded
    if (isset($_FILES["fileToUpload"])) {
        $target_dir = "../images/clinics" . DIRECTORY_SEPARATOR;
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if file is an image
        $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
        } else {
            echo "The file is not an image.";
            $uploadOk = 0;
        }

        // Check file size
        if ($_FILES["fileToUpload"]["size"] > 10000000) {
            echo "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
            echo "Sorry, only JPG, JPEG, PNG files are allowed.";
            $uploadOk = 0;
        }

        // Check if upload was successful
        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        } else {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                $filename = $conn->real_escape_string(basename($_FILES["fileToUpload"]["name"]));

                // Prepare the SQL UPDATE statement
                $sql = "UPDATE clinic 
                        SET C_name = ?, 
                            C_address = ?, 
                            C_phone = ?, 
                            C_email = ?, 
                            C_own = ?, 
                            C_pic = ? 
                        WHERE C_id = ?";

                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("ssssssi", $name, $address, $phone, $email, $owner, $filename, $id);

                    if ($stmt->execute()) {
                        echo "<script>
                                alert('แก้ไขข้อมูลเรียบร้อย');
                                window.location.href = 'setting.php';
                            </script>";
                    } else {
                        echo "Error: " . $stmt->error;
                    }

                    $stmt->close();
                } else {
                    echo "Error preparing SQL statement: " . $conn->error;
                }
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        // No file uploaded, just update other details
        $sql = "UPDATE clinic 
                SET C_name = ?, 
                    C_address = ?, 
                    C_phone = ?, 
                    C_email = ?, 
                    C_own = ? 
                WHERE C_id = ?";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssssi", $name, $address, $phone, $email, $owner, $id);

            if ($stmt->execute()) {
                echo "<script>
                        alert('แก้ไขข้อมูลเรียบร้อย');
                        window.location.href = 'setting.php';
                    </script>";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing SQL statement: " . $conn->error;
        }
    }
}

// Fetch the current clinic data
$clinic = [];
if ($id) {
    $sql = "SELECT * FROM clinic WHERE C_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $clinic = $result->fetch_assoc();
        $stmt->close();
    } else {
        echo "Error preparing SQL statement: " . $conn->error;
    }
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Clinic Information</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .clinic {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .h2 {
            font-size: 15px;
        }
    </style>
</head>

<body>
    <div class="clinic">
        <h2>แก้ไขข้อมูลคลินิก</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($clinic['C_id']); ?>">
            <div class="form-group">
                <label for="name">Clinic Name:</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($clinic['C_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="address" name="address" class="form-control" value="<?php echo htmlspecialchars($clinic['C_address']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($clinic['C_phone']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($clinic['C_email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="owner">Owner:</label>
                <input type="text" id="owner" name="owner" class="form-control" value="<?php echo htmlspecialchars($clinic['C_own']); ?>" required>
            </div>
            <div class="form-group">
                <label for="fileToUpload">Upload New Picture:</label>
                <input type="file" id="fileToUpload" name="fileToUpload" class="form-control-file">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-success">แก้ไขข้อมูล</button>
                <button type="reset" class="btn btn-danger" onclick="window.location.href='setting.php'">ยกเลิก</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>