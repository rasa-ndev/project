<?php
include("conect.php");
include("navbar.php");
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบเบิก</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<style>
    body {
        font-family: Arial, sans-serif;
    }

    .med {
        max-width: 1200px;
        margin-left: 300px;
        background-color: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
        font-size: 30px;
        margin-bottom: 20px;
    }

    .head {
        display: flex;
        margin-bottom: 20px;
    }

    .search-bar input {
        padding: 10px 20px;
        width: 250px;
        border: 1px solid #ccc;
        border-radius: 4px;
        margin-left: 10px;
    }

    .btn-icon {
        background-color: #f0f0f0;
        border: none;
        padding: 10px 15px;
        cursor: pointer;
        outline: none;
        border-radius: 5px;
    }

    .btn-icon:hover {
        background-color: gray;
    }
</style>

<body>
    <div class="med">
        <?php
        if (isset($_GET['status']) && $_GET['status'] == 'success') {
            echo '<div class="alert alert-success" role="alert">บันทึกข้อมูลสำเร็จ!</div>';
        }
        ?>
        <form action="backdismed.php" method="POST">
            <div id="tab1" class="tab-content active">
                <h1>ข้อมูลยา</h1>
                <div class="head">
                    <div class="search-bar">
                        <input type="text" class="search1" placeholder="ค้นหา" id="search">
                        <button class="btn-icon" id="button-addon2"><span class="bi bi-search"></span></button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>รหัสยา</th>
                                <th>ชื่อยา</th>
                                <th>ประเภทยา</th>
                                <th>เลือก</th>
                                <th>จำนวนที่เบิก</th>
                            </tr>
                        </thead>
                        <tbody id='tableBody1'>
                            <?php
                            $sql = "SELECT *, Tmed_type FROM medicine JOIN typemed ON medicine.Tmed_id = typemed.Tmed_id;";
                            $result = $conn->query($sql);

                            if (!$result) {
                                die("Query Failed: " . $conn->error);
                            }

                            $rows = [];
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $rows[] = $row; // เก็บข้อมูลทั้งหมดในอาเรย์
                                }
                            } else {
                                echo "<tr><td colspan='5'>ไม่มีข้อมูล</td></tr>";
                            }

                            // ปิดการเชื่อมต่อฐานข้อมูล
                            $conn->close();

                            foreach ($rows as $row) {
                                echo "<tr>
                    <td>" . htmlspecialchars($row["Med_id"]) . "</td>
                    <td>" . htmlspecialchars($row["Med_name"]) . "</td>
                    <td>" . htmlspecialchars($row["Tmed_type"]) . "</td>
                    <td><input type='checkbox' name='med_ids[]' value='" . htmlspecialchars($row["Med_id"]) . "'></td>
                    <td><input type='number' name='qty[" . htmlspecialchars($row["Med_id"]) . "]' min='0' max='" . htmlspecialchars($row["Med_qty"]) . "' value='0' style='width: 50px;'></td>
                  </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <button type="submit" class="btn btn-success mt-4" style="margin-left: 1000px;">เพิ่มใบเบิก</button>
        </form>

        <nav aria-label="Page navigation example">
            <ul class="pagination" id="pagination">
                <li class="page-item">
                    <a class="page-link" href="#" aria-label="Previous" id="prevPage">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="#" aria-label="Next" id="nextPage">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rowsPerPage = 10;
            let currentPage = 1;
            const searchInput = document.getElementById('search');
            const tableBody = document.getElementById('tableBody1');
            const originalRows = Array.from(tableBody.getElementsByTagName('tr'));
            const noDataRow = document.createElement('tr');
            const noDataCell = document.createElement('td');
            noDataCell.colSpan = 5; // กำหนดให้เซลล์ครอบคลุมทุกคอลัมน์
            noDataCell.className = 'text-center'; // เพิ่ม class สำหรับจัดกึ่งกลาง
            noDataRow.appendChild(noDataCell);
            const totalPages = Math.ceil(originalRows.length / rowsPerPage);
            const pagination = document.getElementById('pagination');

            function displayPage(page) {
                const start = (page - 1) * rowsPerPage;
                const end = start + rowsPerPage;
                tableBody.innerHTML = '';

                const filteredRows = originalRows.filter(row => row.style.display !== 'none');
                const rowsToShow = filteredRows.slice(start, end);

                if (rowsToShow.length > 0) {
                    rowsToShow.forEach(row => {
                        tableBody.appendChild(row);
                    });
                    noDataCell.textContent = ''; // เคลียร์ข้อความเมื่อมีข้อมูล
                } else {
                    noDataCell.textContent = 'ไม่มีข้อมูล'; // แสดงข้อความเมื่อไม่มีข้อมูล
                    tableBody.appendChild(noDataRow); // เพิ่มแถวข้อความเข้าไปใน tableBody
                }

                document.getElementById('prevPage').parentElement.classList.toggle('disabled', currentPage === 1);
                document.getElementById('nextPage').parentElement.classList.toggle('disabled', currentPage === totalPages);
                updatePaginationButtons();
            }

            function updatePaginationButtons() {
                const pageButtons = Array.from(pagination.querySelectorAll('.page-item')).filter(item => item !== pagination.firstElementChild && item !== pagination.lastElementChild);
                pageButtons.forEach(button => button.remove());

                for (let i = 1; i <= totalPages; i++) {
                    const li = document.createElement('li');
                    li.className = 'page-item ' + (i === currentPage ? 'active' : '');
                    const a = document.createElement('a');
                    a.className = 'page-link';
                    a.href = '#';
                    a.textContent = i;

                    a.addEventListener('click', function(e) {
                        e.preventDefault();
                        currentPage = i;
                        displayPage(currentPage);
                    });

                    li.appendChild(a);
                    pagination.insertBefore(li, pagination.lastElementChild);
                }
            }

            function search() {
                const searchValue = searchInput.value.toLowerCase();
                originalRows.forEach(row => {
                    const cells = row.getElementsByTagName('td');
                    let found = false;
                    for (let cell of cells) {
                        if (cell.textContent.toLowerCase().includes(searchValue)) {
                            found = true;
                            break;
                        }
                    }
                    row.style.display = found ? '' : 'none'; // แสดงหรือซ่อนแถวตามการค้นหา
                });

                // รีเซ็ตหน้าเมื่อมีการค้นหา
                currentPage = 1;
                displayPage(currentPage);
            }

            searchInput.addEventListener('keyup', search);

            displayPage(currentPage);

            document.getElementById('nextPage').addEventListener('click', function(e) {
                e.preventDefault();
                if (currentPage < totalPages) {
                    currentPage++;
                    displayPage(currentPage);
                }
            });

            document.getElementById('prevPage').addEventListener('click', function(e) {
                e.preventDefault();
                if (currentPage > 1) {
                    currentPage--;
                    displayPage(currentPage);
                }
            });
        });
    </script>
</body>

</html>
