<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Custom CSS -->
    <link href="" rel="stylesheet">
    <style>
        /* Custom CSS */
        .sidebar {
            transition: transform 0.3s ease, width 0.3s ease;
            height: 100vh;
            width: 250px;
            background-color: #556386;
            color: white;
            position: fixed;
            padding: 20px;
            overflow-y: auto;
            transform: translateX(0);
            /* Show sidebar by default */
            z-index: 1000;
            /* Ensure sidebar stays above content */
        }

        .sidebar.closed {
            transform: translateX(-250px);
            /* Hide sidebar */
        }

        .sidebar.open {
            transform: translateX(0);
            /* Show sidebar */
        }

        .sidebar-toggler {
            cursor: pointer;
            background-color: white;
            /* Set background color to white */
            border: none;
            /* Remove border */
            color: #556386;
            /* Set icon color to match your theme */
            padding: 10px;
            border-radius: 5px;
            /* Optional: rounded corners */
        }

        .sidebar-toggler i {
            font-size: 1.25rem;
            /* Adjust icon size if needed */
        }

        .sidebar-brand {
            font-size: 1.5rem;
            /* Adjust font size */
        }

        .sidebar-brand sup {
            font-size: 0.75rem;
            /* Adjust font size of superscript */
        }

        .sidebar a {
            color: white;
            /* Color of links in Sidebar */
            text-decoration: none;
            padding: 10px 0;
            display: block;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .sidebar a:hover {
            background-color: #495057;
            /* Background color on hover */
            border-radius: 5px;
        }

        /* Top Bar styles */
        .top-bar {
            background-color: #556386;
            color: white;
            padding: 10px 20px;
            text-align: center;
            font-size: 1.25rem;
            /* Fixed position for top bar */
            position: fixed;
            width: calc(100% - 250px);
            top: 0;
            left: 250px;
            z-index: 1000;
            transition: width 0.3s ease, left 0.3s ease;
        }

        .top-bar.expanded {
            width: calc(100% - 250px);
        }

        .top-bar.collapsed {
            width: 100%;
            left: 0;
            /* Full width when sidebar is closed */
        }

        /* Navbar styles */
        .navbar-custom {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-left: 0;
            padding: 15px;
            font-size: 1rem;
            height: 60px;
            /* Adjust navbar height */
        }
        .navbar span {
            /* background-color: white; */
            /* เอาพื้นหลังออก */
            border: none;
            /* เอากรอบออก */
            /* width: 100%; */
            font-size: 15px;
            /* ขนาดฟอนต์ */
            color: white;
            /* สีข้อความ */
            /* margin-left: 1000px; */
            /* เพิ่มช่องว่างทางขวาเล็กน้อย */
        }

        .custom-navbar .navbar-nav .nav-link {
            margin-right: 15px;
            /* Adjust spacing between menu links */
            font-size: 0.95rem;
            /* Adjust font size of menu links */
        }

        /* Content Wrapper */
        .content-wrapper {
            transition: margin-left 0.3s ease, width 0.3s ease;
            margin-left: 250px;
            padding-top: 70px;
            /* To account for the fixed top bar */
            width: calc(100% - 250px);
            /* Default width when sidebar is open */
        }

        .content-wrapper.full-width {
            margin-left: 0;
            width: 100%;
            /* Full width when sidebar is closed */
        }
        .bottom-bar {
            background-color: #556386;
            color: white;
            padding: 10px 20px;
            text-align: center;
            font-size: 1rem;
            position: fixed;
            bottom: 0;
            left: 0;
            z-index: 1000;
            width: 250px;
        }
    </style>
</head>

<body>
    <div class="d-flex flex-column">
        <!-- Top Bar -->
        <div class="top-bar">
            <nav class="navbar">
               <!-- แสดงชื่อผู้ที่อยู่ในระบบ -->
               <?php
                if (isset($_SESSION['UserName'])) {
                    echo '<span>ผู้ใช้งาน: ' . $_SESSION['UserName'] . '</span>';
                }
                
                ?>
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle ms-auto"
                    id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 15px; color: white;">
                    <i class="bi bi-list" style="font-size: 25px; color: white;"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                    <!-- <li><a class="dropdown-item" href="setting.php"><i class="bi bi-building-fill"></i> ข้อมูลคลินิก</a></li> -->
                    <!-- <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i> คู่มือการใช้งาน</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i> ข้อมูลการติดต่อ</a></li> -->
                    <li>
                        <!-- <hr class="dropdown-divider"> -->
                    </li>
                    <li><a class="dropdown-item" href="../login.php"><i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ</a></li>
                </ul>
            </nav>
        </div>

        <div class="d-flex">
            <!-- Sidebar -->
            <div class="sidebar p-4 open">
                <div class="d-flex flex-column align-items-center mb-4">
                    <i class="bi bi-bootstrap-fill" style="font-size: 3rem; color: #00bfa5;"></i>
                    <span class="sidebar-brand">Clinic ABC</span>
                </div>
                <hr class="sidebar-divider">
                <a href="homedoc.php"><i class="bi bi-house-door-fill"></i> หน้าหลัก</a>
                <a href="treatments.php"><i class="fas fa-notes-medical"></i> การรักษา</a>
                <a href="appoint.php"><i class="fas fa-calendar"></i> การนัดหมาย</a>
                <a href="med.php"><i class="fas fa-pills"></i> การสั่งยา</a>
                


                <div class="bottom-bar">
                    &copy; 2024 All rights reserved.
                </div>
            </div>


            <!-- Content Wrapper -->
            <div class="content-wrapper">
                <div class="row" id="content">
                    <!-- Content here -->
                </div>
            </div>
        </div>

    </div>



    <!-- Bootstrap JS and Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const sidebarToggler = document.querySelector('.navbar-toggler');
            const topBar = document.querySelector('.top-bar');
            const contentWrapper = document.querySelector('.content-wrapper');

            sidebarToggler.addEventListener('click', function() {
                sidebar.classList.toggle('closed');
                sidebar.classList.toggle('open');
                topBar.classList.toggle('collapsed');
                topBar.classList.toggle('expanded');
                contentWrapper.classList.toggle('full-width');
            });
        });
    </script>

</body>

</html>