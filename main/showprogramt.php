<?php

include("navbar.php");

?>

<div class="user">
    <h1>ประเภทการรักษาที่เลือก</h1>
    <div class="input-search">
        <input type="text" class="search1" placeholder="ค้นหา" aria-label="ค้นหา" aria-describedby="button-addon2">
        <div class="input-bar">
            <button class="btn btn-outline-secondary" type="button" id="button-addon2"><span class="bi bi-search"></span></button>
        </div>
    </div>

    <!-- สคริปต์ JavaScript เพื่อค้นหา -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ค้นหาตาราง
            const searchInput = document.querySelector('.search1'); // เลือกอินพุตที่มีคลาส 'search1'
            const table = document.getElementById('tableBody'); // เลือกตารางโดยใช้ ID 'tableBody'
            const tableRows = table.getElementsByTagName('tr'); // ดึงแถวของตารางทั้งหมด

            searchInput.addEventListener('keyup', function() {
                const searchValue = this.value.toLowerCase(); // ค่าที่ใส่ในช่องค้นหาเป็นตัวพิมพ์เล็กทั้งหมด

                Array.from(tableRows).forEach(function(row) { // วนลูปผ่านแถวของตาราง
                    const tdValues = row.getElementsByTagName('td'); // ดึงค่าในเซลล์ทั้งหมดของแถวนั้น

                    let found = false;
                    Array.from(tdValues).forEach(function(td) { // วนลูปผ่านค่าในเซลล์แต่ละตัว
                        if (td.textContent.toLowerCase().indexOf(searchValue) > -1) { // หากพบข้อความที่ตรงกับค่าที่ค้นหา
                            found = true;
                        }
                    });

                    if (found) {
                        row.style.display = ''; // แสดงแถวนั้น
                    } else {
                        row.style.display = 'none'; // ซ่อนแถวนั้น
                    }
                });
            });
        });
    </script>

    <script>
        function showTab(tabName) {
            // ซ่อนทุกเนื้อหาของแท็บ
            var tabContents = document.getElementsByClassName('tab-content');
            for (var i = 0; i < tabContents.length; i++) {
                tabContents[i].classList.remove('active');
            }

            // ปรับสถานะปุ่มแท็บ
            var tabButtons = document.getElementsByClassName('tab-button');
            for (var i = 0; i < tabButtons.length; i++) {
                tabButtons[i].classList.remove('active');
            }

            // แสดงเนื้อหาของแท็บที่ถูกคลิกและเปิด
            document.getElementById(tabName + '-content').classList.add('active');
            event.currentTarget.classList.add('active');
        }
    </script>

    <?php
    include("conect.php");

    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT programet.*, customer.*, typetreatment.*
            FROM programet
            JOIN customer ON programet.Cus_id = customer.Cus_id
            JOIN typetreatment ON programet.Typet_id = typetreatment.Typet_id
            WHERE programet.Cus_id = ?");
    // ("SELECT *
    //     FROM programe 
    //     JOIN customer ON programe.Cus_id = customer.Cus_id 
    //     JOIN course ON programe.CO_id = course.Co_id 
    //     WHERE programe.Cus_id = ?");
    $stmt->bind_param("i", $id);  // Bind the integer parameter
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<table border='1'>
          <thead >
              <tr>
                  
                  <th>ชื่อ</th>
                  <th>สกุล</th>
                  <th>ประเภทการรักษาที่เลือก</th>
                  <th>ราคา</th>
                  
              </tr>
          </thead>
          <tbody id='tableBody'>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    
                    <td>" . $row["Cus_fname"] . "</td>
                    <td>" . $row["Cus_lname"] . "</td>
                    <td>" . $row["Typet_name"] . "</td>
                    <td>" . $row["Typet_price"] . "</td>
                    
                </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "ไม่มีข้อมูล";
    }

    $conn->close();

    ?>

</div>
</body>

</html>

<script type="text/javascript">
    function confirmDelete(ida, idc) {
        if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลนี้?")) {
            window.location.href = '.php?ida=' + ida + '&idc=' + idc;
        }
    }
</script>