<?php
include("navbar.php");
include("conect.php");
// Prepare SQL statement
$sql = "SELECT C_id, C_name, C_address, C_phone, C_email, C_own, C_pic FROM clinic";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Information</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .clinic {
            max-width: 1000px;
            margin-left: 350px;
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }

        .card {
            display: flex;
            /* Enable Flexbox */
            align-items: center;
            /* Center items vertically */
            border: none;
            border-radius: 10px;

            background-color: #fff;
            padding: 15px;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card-img {
            max-width: 400px;
            /* Adjusted size */
            height: auto;
            border-radius: 10px;
            margin-right: 20px;
            /* Space between image and text */
        }

        .card-body {
            flex: 1;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .card-text {
            font-size: 1rem;
            color: #495057;
        }

        .no-results {
            text-align: center;
            font-size: 1.25rem;
            color: #6c757d;
            padding: 20px;
        }

        h2 {
            font-size: 2rem;
            font-weight: 700;
        }

        .btn-edit {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="clinic mt-5">
        <h2 class="text-center mb-4">ข้อมูลคลินิก</h2>
        <div class="row">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='col-md-12 mb-4'>";
                    echo "<div class='card'>";
                    echo "<div class='d-flex align-items-start'>";
                    echo "<img src='../images/clinics/" . $row["C_pic"] . "' class='card-img' alt='Clinic Picture'>";
                    echo "<div class='card-body'>";
                    echo "<h5 class='card-title'>" . $row["C_name"] . "</h5>";
                    echo "<p class='card-text'><strong>เลขที่ทะเบียน:</strong> " . $row["C_id"] . "</p>";
                    echo "<p class='card-text'><strong>ที่ตั้ง:</strong> " . $row["C_address"] . "</p>";
                    echo "<p class='card-text'><strong>เบอร์:</strong> " . $row["C_phone"] . "</p>";
                    echo "<p class='card-text'><strong>อีเมล:</strong> " . $row["C_email"] . "</p>";
                    echo "<p class='card-text'><strong>เจ้าของคลินิก:</strong> " . $row["C_own"] . "</p>";
                    echo "<a href='edit_clinic.php?id=" . $row["C_id"] . "&name=" . $row["C_name"] . "' class='btn btn-primary btn-edit'>แก้ไขข้อมูล</a>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<div class='col-12 no-results'>ไม่มีข้อมูลคลินิก</div>";
            }
            $conn->close();
            ?>
        </div>
    </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>