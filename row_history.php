<?php
date_default_timezone_set("Asia/Bangkok");
$db = new db();

// รับค่าคำค้นหาจาก URL พารามิเตอร์ q
$q = $_GET["q"] ?? "";

// สร้างอาร์เรย์เปล่าสำหรับเก็บรายการประวัติการยืม
$borrow_list = [];

// สร้างเงื่อนไข WHERE เริ่มต้น
$where = "1";

// ถ้ามีการค้นหา (q ไม่เป็นค่าว่าง)
if ($q != "") {
  // ป้องกัน SQL 
  $search = addslashes($q);
  // เพิ่มเงื่อนไขค้นหารหัสนักเรียนที่มีข้อความตรงกัน
  $where .= " AND b.studentid LIKE '%" . $search . "%'";
}

// คำสั่ง SQL ดึงข้อมูลจาก 3 ตาราง
$sql = "SELECT b.*,                     -- เลือกคอลัมน์ทั้งหมดจากตาราง borrow
               e.name AS equipment_name, 
               s.prefix,                 
               s.name,                   
               s.lastname,               
               CONCAT(s.prefix, s.name, ' ', s.lastname) AS fullname  -- รวมเป็นชื่อ
        FROM borrow b 
        LEFT JOIN students s ON b.studentid = s.studentid     -- ต่อตารางนักเรียน
        LEFT JOIN equipment e ON b.deviceid = e.deviceid      -- ต่อตารางอุปกรณ์
        WHERE $where                                          -- เงื่อนไขค้นหา
        ORDER BY b.borrowing DESC";

// ส่งคำสั่ง SQL ไปยังฐานข้อมูล
$result = $db->query($sql);

// ถ้ามีผลลัพธ์และมีข้อมูล
if ($result && $result->num_rows > 0) {
  // วนลูปดึงข้อมูลแต่ละแถวมาเก็บในอาร์เรย์
  while ($row = $result->fetch_assoc()) {
    $borrow_list[] = $row;
  }
}

// รับค่าพารามิเตอร์ b จาก URL
$action = $_GET['b'] ?? "";

// (ลบข้อมูลทั้งหมด)
if ($action == "delall") {
  // ตรวจสอบว่ามีข้อมูลในรายการไหม
  if (count($borrow_list) == 0) {
    // ถ้าไม่มีข้อมูล แสดงข้อความแจ้งเตือนและกลับไปหน้าเดิม
    echo "<script>
            alert('⚠️ ไม่มีข้อมูลให้ลบ');
            location='index.php?mod=history';
        </script>";
    exit;
  }

  // ลบข้อมูลทั้งหมดในตาราง borrow
  $db->del("borrow", "1");

  // แสดงข้อความสำเร็จ
  echo "<script>
        alert('✅ ลบข้อมูลทั้งหมดเรียบร้อย');
        location='index.php?mod=history';
    </script>";
  exit;
}
?>
<div class="container mt-5 bg-white p-4 rounded shadow position-relative">
  <h2 class="equipment-title text-center mb-4">ยินดีต้อนรับสู่ประวัติการยืม-คืน</h2>
  <form method="get" class="mb-3">
    <!-- ส่งค่า mod -->
    <input type="hidden" name="mod" value="history">
    <div class="search-container">
      <input
        type="text"
        name="q"
        class="search-input"
        value="<?= htmlspecialchars($q) ?>"
        placeholder="ค้นหา รหัสนักเรียน (เช่น std26895)"
        maxlength="8"
        pattern="[a-zA-Z0-9]*">
      <div class="search-button-group">
        <button type="submit" class="btn-search">
          🔍 ค้นหา
        </button>

        <!-- ปุ่มแสดงทั้งหมด (แสดงเฉพาะตอนกำลังค้นหาอยู่) -->
        <?php if (!empty($q)): ?>
          <a href="index.php?mod=history" class="btn-show-all">
            ↺ แสดงทั้งหมด
          </a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <!-- แสดงจำนวนรายการทั้งหมดที่พบ -->
  <p class="text-center mb-3">
    จำนวนรายการทั้งหมด: <strong><?= count($borrow_list) ?></strong> รายการ
  </p>

  <!-- ปุ่มลบข้อมูลทั้งหมด (แสดงเฉพาะเมื่อมีข้อมูล) -->
  <?php if (count($borrow_list) > 0): ?>
    <div class="text-end mb-3">
      <a href="index.php?mod=history&b=delall"
        class="btn btn-outline-danger btn-sm"
        onclick="return confirm('⚠️ คุณแน่ใจหรือไม่ที่จะลบข้อมูลทั้งหมดถาวร?\n\nการกระทำนี้จะ:\n- ลบประวัติการยืม-คืนทั้งหมด\n- ไม่สามารถย้อนกลับได้!');">
        🗑️ ลบข้อมูลทั้งหมด
      </a>
    </div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="equipment-table">
      <thead>
        <tr>
          <th>ลำดับ</th>
          <th>รหัสนักเรียน</th>
          <th>คำนำหน้า</th>
          <th>ชื่อ</th>
          <th>นามสกุล</th>
          <th>รหัสอุปกรณ์</th>
          <th>ชื่อออุปกรณ์</th>
          <th>วันที่ยืม</th>
          <th>กำหนดส่งคืน</th>
          <th>คืนจริง</th>
          <th>รูปภาพ</th>
        </tr>
      </thead>
      <tbody>
        <!-- ถ้ามีข้อมูลในรายการ -->
        <?php if (count($borrow_list) > 0): ?>
          <?php
          // ตัวแปรนับลำดับ
          $no = 1;
          // วนลูปแสดงข้อมูลแต่ละรายการ
          foreach ($borrow_list as $b):
            // ตรวจสอบว่าคืนแล้วไหม
            $isReturned = !empty($b['night']) && $b['night'] != '0000-00-00 00:00:00';
          ?>
            <tr>
              <td class="text-center"><?= $no++ ?></td>

              <td><?= htmlspecialchars($b['studentid']) ?></td>

              <td><?= !empty($b['prefix']) ? htmlspecialchars($b['prefix']) : '-' ?></td>

              <td><?= !empty($b['name']) ? htmlspecialchars($b['name']) : '-' ?></td>

              <td><?= !empty($b['lastname']) ? htmlspecialchars($b['lastname']) : '-' ?></td>

              <td><?= htmlspecialchars($b['deviceid']) ?></td>

              <td><?= htmlspecialchars($b['equipment_name'] ?? 'ไม่ระบุ') ?></td>

              <td><?= date('d/m/Y H:i', strtotime($b['borrowing'])) ?></td>

              <td><?= date('d/m/Y H:i', strtotime($b['deadline'])) ?></td>

              <td>
                <?php if ($isReturned): ?>
                  <span class="text-success">
                    <?= date('d/m/Y H:i', strtotime($b['night'])) ?>
                  </span>
                <?php else: ?>
                  <span class="text-warning">ยังไม่คืน</span>
                <?php endif; ?>
              </td>

              <td class="text-center">
                <?php if (!empty($b['photo']) && file_exists("img/" . $b['photo'])): ?>
                  <button class="btn btn-outline-primary btn-sm"
                    onclick="showImage('img/<?= htmlspecialchars($b['photo']) ?>')">
                    🖼️ ดูรูป
                  </button>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- กรณีไม่มีข้อมูล -->
          <tr>
            <td colspan="11" class="text-center" style="padding: 30px;">
              <div style="color: #999;">
                <?php if ($q): ?>
                  <!-- ถ้ากำลังค้นหาอยู่แต่ไม่เจอ -->
                  🔍 ไม่พบประวัติรหัสนักเรียน "<?= htmlspecialchars($q) ?>"
                <?php else: ?>
                  📋 ยังไม่มีข้อมูลประวัติการยืม-คืน
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal สำหรับแสดงรูปภาพขนาดใหญ่ -->
<div id="imageModal" class="modal" onclick="closeImage()">
  <!-- ปุ่มปิด (X) -->
  <span class="close">&times;</span>
  <!-- รูปภาพที่จะแสดง -->
  <img class="modal-content" id="modalImage">
</div>


<script>
  // ฟังก์ชันแสดงรูปภาพใน Modal
  function showImage(src) {
    // แสดง Modal
    document.getElementById('imageModal').style.display = 'block';
    // กำหนด path รูปภาพ
    document.getElementById('modalImage').src = src;
  }

  // ฟังก์ชันปิด Modal
  function closeImage() {
    // ซ่อน Modal
    document.getElementById('imageModal').style.display = 'none';
  }

  // เมื่อกดปุ่ม ESC ให้ปิด Modal
  document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
      closeImage();
    }
  });
</script>