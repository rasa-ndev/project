<?php
include("conect.php");
include("navbar.php");
?>
<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .tab-content {
            display: none;

        }

        .tab-content.active {
            display: block;
        }

        .tabs {
            display: flex;
            margin-bottom: 20px;
        }

        .tab-button {
            flex: 1;
            padding: 10px;
            border: none;
            background-color: #f0f0f0;
            color: #000;
            cursor: pointer;
        }

        .tab-button.active {
            background-color: #00bfa5;
            color: #fff;
        }
    </style>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .report {
            max-width: 1200px;
            margin-left: 300px;
            background-color: #fff;
            font-display: #000;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 30px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 0;
            display: block;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        /* Form styling */
        form {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
            border-radius: 5px;
            max-width: 400px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .formdate {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
            border-radius: 5px;
            max-width: 700px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Label styling */
        label {
            font-size: 16px;
            margin-right: 10px;
            font-weight: bold;
            color: #333;
        }

        /* Input field styling */
        input[type="date"] {
            padding: 5px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 180px;
        }

        /* Button styling */
        button {
            padding: 8px 12px;
            font-size: 16px;
            color: #fff;
            background-color: #4CAF50;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Button hover effect */
        button:hover {
            background-color: #45a049;
        }

        .custom-form-control {
            width: 200px;
            /* Example width */
            height: 40px;
            /* Example height */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            color: #000;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
            color: #000;
        }

        tfoot {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="report">
        <h1>รายงาน</h1>
        <div class="tabs">
            <button id="btn1" class="tab-button active" onclick="showTab1('tab1')">รายงานผู้เข้ารับบริการ</button>
            <button id="btn2" class="tab-button" onclick="showTab1('tab2')">รายงานโปรแกรม</button>

        </div>
        <div id="tab1" class="tab-content active">
            <p style="font-size: 25px;">รายงานผู้เข้ารับบริการ</p>
            <div class="form-container">
                <form method="GET" action="">
                    <input type="hidden" name="active_tab" value="tab1">
                    <label for="year">เลือกปี:</label>
                    <select id="year" name="year" class="form-control custom-form-control">
                        <?php
                        // กำหนดค่าเริ่มต้นให้เป็นปีปัจจุบันถ้ายังไม่ได้เลือก
                        $currentYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
                        $startYear = 2020;
                        $endYear = 2100;

                        for ($y = $startYear; $y <= $endYear; $y++) {
                            $selected = ($currentYear == $y) ? 'selected' : '';
                            echo "<option value=\"$y\" $selected>$y</option>";
                        }
                        ?>
                    </select>
                    <button type="submit">ค้นหา</button>
                </form>

            </div>
            <div class="chart-container">
                <canvas id="serviceChart" width="600" height="100"></canvas>
            </div>


            <?php
            $mysqli = new mysqli("localhost", "project2", "project2", "pro2");

            $year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
            $query = "SELECT DATE_FORMAT(Cus_date, '%Y-%m') AS month, COUNT(*) AS count 
               FROM customer 
               WHERE YEAR(Cus_date) = $year
               GROUP BY DATE_FORMAT(Cus_date, '%Y-%m')";

            $result = $mysqli->query($query);

            $months = [];
            $counts = [];

            while ($row = $result->fetch_assoc()) {
                $months[] = $row['month'];
                $counts[] = $row['count'];
            }

            $mysqli->close();
            ?>

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                // Data from PHP
                const months = <?php echo json_encode($months); ?>;
                const serviceCounts = <?php echo json_encode($counts); ?>;
                const formattedMonths = months.map(date => {
                    const [year, month] = date.split('-');
                    return new Date(year, month - 1).toLocaleString('default', {
                        month: 'short',
                        year: 'numeric'
                    });
                });

                const ctx1 = document.getElementById('serviceChart').getContext('2d');
                const serviceChart = new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: formattedMonths,
                        datasets: [{
                            label: 'จำนวนผู้เข้ารับบริการ',
                            data: serviceCounts,
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            </script>

            <?php
            $mysqli = new mysqli("localhost", "project2", "project2", "pro2");
            // กำหนดค่าวันที่เริ่มต้นและสิ้นสุด
            $search_date = isset($_POST['search_date']) ? $_POST['search_date'] : date('Y-m-d');
            $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d');

            // Query เพื่อดึงจำนวนลูกค้าภายในช่วงวันที่
            $query = "SELECT Cus_date, COUNT(*) AS customer_count
                      FROM customer
                      WHERE Cus_date BETWEEN '$search_date' AND '$end_date'
                      GROUP BY Cus_date";
            $result = $mysqli->query($query);
            ?>
            <form class="formdate" method="POST" action="">
                <input type="hidden" name="active_tab" value="tab1">
                <label for="search_date">ค้นหาวันที่:</label>
                <input type="date" name="search_date" id="search_date" value="<?php echo isset($_POST['search_date']) ? $_POST['search_date'] : ''; ?>">

                <label for="end_date">ถึงวันที่:</label>
                <input type="date" name="end_date" id="end_date" value="<?php echo isset($_POST['end_date']) ? $_POST['end_date'] : ''; ?>">

                <button type="submit">ค้นหา</button>
            </form>

            <table border1="1">
                <thead>
                    <tr>
                        <th>วันที่เข้าบริการ</th>
                        <th>จำนวนลูกค้า</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['Cus_date'] . "</td>";
                            echo "<td>" . $row['customer_count'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2'>ไม่มีข้อมูล</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

        </div>
        <div id="tab2" class="tab-content">

            <p style="font-size: 25px;">รายงานโปรแกรม</p>
            <div class="chart">
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <div>
                    <canvas id="programPieChart" style="width: 20%; height: 10%;"></canvas>
                </div>

                <?php
                include("conect.php");
                $sql = "SELECT Prot_name, COUNT(*) AS count FROM programtreat GROUP BY Prot_name ORDER BY count DESC";
                $result = $conn->query($sql);


                $programNames = [];
                $programCounts = [];

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $programNames[] = $row['Prot_name'];
                        $programCounts[] = (int)$row['count'];
                    }
                } else {
                    $programNames[] = "ไม่มีข้อมูล";
                    $programCounts[] = 1;
                }


                $programNames = json_encode($programNames);
                $programCounts = json_encode($programCounts);
                ?>

                <script>
                    const programNames = <?php echo $programNames; ?>;
                    const programCounts = <?php echo $programCounts; ?>;

                    // กำหนดข้อมูลPie Chart
                    const chartData = {
                        labels: programNames,
                        datasets: [{
                            data: programCounts,
                            backgroundColor: [
                                '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#28a745'
                            ],
                            hoverBackgroundColor: [
                                '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#28a745'
                            ]
                        }]
                    };

                    // ตัวเลือกของ Pie Chart
                    const chartPie_options = {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutoutPercentage: 50,
                        legend: {
                            position: 'left',
                            labels: {
                                pointStyle: 'circle',
                                usePointStyle: true
                            }
                        }
                    };

                    // วาดกราฟ Pie Chart
                    const ctx = document.getElementById('programPieChart').getContext('2d');
                    const programPieChart = new Chart(ctx, {
                        type: 'pie',
                        data: chartData,
                        options: chartPie_options
                    });
                </script>
            </div>
            <div class="container mt-5">

                <!-- ฟอร์มสำหรับเลือกเดือน -->
                <form method="GET" action="">
                    <input type="hidden" name="active_tab" value="tab2">
                    <label for="month">เลือกเดือน:</label>
                    <select class="form-control custom-form-control" id="month" name="month">
                        <?php
                        // กำหนดค่าเริ่มต้นให้เป็นเดือนปัจจุบันถ้ายังไม่ได้เลือก
                        $currentMonth = isset($_GET['month']) ? $_GET['month'] : date('n');

                        for ($m = 1; $m <= 12; $m++) {
                            $selected = ($currentMonth == $m) ? 'selected' : '';
                            echo "<option value=\"$m\" $selected>" . date('F', mktime(0, 0, 0, $m, 1)) . "</option>";
                        }
                        ?>
                    </select>
                    <button type="submit">ค้นหา</button>
                </form>




                <table class="table table-bordered mt-4">
                    <thead>
                        <tr>
                            <th>ชื่อโปรแกรม</th>
                            <th>จำนวน</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include("conect.php");


                        $month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
                        $year = date('Y');


                        $sql = $conn->prepare("SELECT Prot_name, COUNT(*) AS count 
                FROM programtreat 
                WHERE MONTH(Prot_date) = ? AND YEAR(Prot_date) = ? 
                GROUP BY Prot_name 
                ORDER BY count DESC");
                        $sql->bind_param('ii', $month, $year);
                        $sql->execute();
                        $result = $sql->get_result();

                        if ($result->num_rows > 0) {
                            // แสดงข้อมูลในตาราง
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                        <td>" . htmlspecialchars($row["Prot_name"]) . "</td>
                        <td>" . htmlspecialchars($row["count"]) . "</td>
                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='2'>ไม่มีข้อมูล</td></tr>";
                        }

                        $conn->close();
                        ?>
                    </tbody>
                </table>
                <?php
                // ตรวจสอบว่ามีการค้นหาในแท็บ 2 หรือไม่
                $isTab2Search = isset($_GET['month']);
                ?>

                <script>
                    // ฟังก์ชันนี้จะถูกเรียกเมื่อโหลดหน้าเว็บ
                    document.addEventListener('DOMContentLoaded', function() {
                        var isTab2Search = <?php echo json_encode($isTab2Search); ?>;

                        // ถ้าเป็นการค้นหาในแท็บ 2 ให้แสดงแท็บ 2
                        if (isTab2Search) {
                            showTab('tab2');
                        }
                    });

                    // ฟังก์ชันสำหรับเปลี่ยนแท็บ
                    function showTab(tabId) {
                        var tabContents = document.getElementsByClassName('tab-content');
                        for (var i = 0; i < tabContents.length; i++) {
                            tabContents[i].classList.remove('active');
                        }

                        var tabButtons = document.getElementsByClassName('tab-button');
                        for (var i = 0; i < tabButtons.length; i++) {
                            tabButtons[i].classList.remove('active');
                        }

                        document.getElementById(tabId).classList.add('active');
                        document.getElementById('btn' + tabId.charAt(tabId.length - 1)).classList.add('active');
                    }
                </script>

            </div>
            <?php
            $active_tab = isset($_POST['active_tab']) ? $_POST['active_tab'] : (isset($_GET['active_tab']) ? $_GET['active_tab'] : 'tab1');
            ?>


        </div>
        <script>
            function showTab1(tabId) {
                var tabContents = document.getElementsByClassName('tab-content');
                for (var i = 0; i < tabContents.length; i++) {
                    tabContents[i].classList.remove('active');
                }

                var tabButtons = document.getElementsByClassName('tab-button');
                for (var i = 0; i < tabButtons.length; i++) {
                    tabButtons[i].classList.remove('active');
                }

                document.getElementById(tabId).classList.add('active');
                document.getElementById('btn' + tabId.charAt(tabId.length - 1)).classList.add('active');
            }
        </script>
        <script>
            function openTab(evt, tabName) {
                var i, tabcontent, tablinks;
                tabcontent = document.getElementsByClassName("tabcontent");
                for (i = 0; i < tabcontent.length; i++) {
                    tabcontent[i].style.display = "none";
                }
                tablinks = document.getElementsByClassName("tablinks");
                for (i = 0; i < tablinks.length; i++) {
                    tablinks[i].className = tablinks[i].className.replace(" active", "");
                }
                document.getElementById(tabName).style.display = "block";
                evt.currentTarget.className += " active";
            }
            document.querySelector(".tablinks").click();
        </script>
    </div>

</body>

</html>