<?php
include "_db.php";
$db = new db();
$q = $_GET["q"] ?? "";
$students = [];
$action = $_GET['b'] ?? "";
$id = $_GET['id'] ?? "";

// ลบข้อมูลทั้งหมด
if ($action == "delall") {
  $db->del("students", "1");
  echo "<script>alert('ลบข้อมูลทั้งหมดเรียบร้อย'); location='index.php?mod=name';</script>";
  exit;
}

// ลบข้อมูลแต่ละรายการ
if ($action == "del" && !empty($id)) {
  $id = addslashes($id);
  $db->del("students", "studentid = '$id'");
  echo "<script>alert('ลบข้อมูลเรียบร้อย'); location='index.php?mod=name';</script>";
  exit;
}

if (!empty($q)) {
  $search = addslashes($q);
  $condition = "(studentid LIKE '%$search%' OR name LIKE '%$search%' OR lastname LIKE '%$search%' OR branch LIKE '%$search%' OR floor LIKE '%$search%' OR prefix LIKE '%$search%' OR CONCAT(prefix, name, ' ', lastname) LIKE '%$search%')";
  if ($db->sel("students", $condition)) {
    while ($row = $db->res->fetch_assoc()) {
      $students[] = $row;
    }
  }
} else {
  // ถ้าไม่มีคำค้นหา แสดงทั้งหมด เรียงจากใหม่ไปเก่า
  if ($db->sel("students", "1 ORDER BY studentid DESC")) {
    while ($row = $db->res->fetch_assoc()) {
      $students[] = $row;
    }
  }
}
?>

<style>
.btn-delete {
  padding: 5px 15px;
  font-size: 14px;
  background-color: white;
  color: #dc3545;
  border: 2px solid #dc3545;
  border-radius: 4px;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-block;
}

.btn-delete:hover {
  background-color: #dc3545;
  color: white;
}

.btn-delete:active {
  background-color: #c82333;
  border-color: #bd2130;
  transform: scale(0.98);
}
</style>

<div class="container mt-5 bg-white p-4 rounded shadow">
  <h2 class="equipment-title text-center mb-4">ยินดีต้อนรับสู่รายชื่อผู้ใช้</h2>
  <form method="get" class="mb-3">
    <input type="hidden" name="mod" value="name">
    <div class="search-container">
      <input
        type="text"
        name="q"
        class="search-input"
        value="<?= htmlspecialchars($q) ?>"
        placeholder="ค้นหา รหัสนักเรียน, ชื่อ, ชั้น, สาขา">
      <div class="search-button-group">
        <button type="submit" class="btn-search">
          <span class="search-icon">🔍</span> ค้นหา
        </button>
        <?php if (!empty($q)): ?>
          <a href="index.php?mod=name" class="btn-show-all">
            <span>↺</span> แสดงทั้งหมด
          </a>
        <?php endif; ?>
      </div>
    </div>
  </form>
  <p class="text-center mb-3">
    จำนวนนักเรียนทั้งหมด: <strong><?= count($students) ?></strong> คน
  </p>
  <div class="text-end mb-3">
    <a href="index.php?mod=name&b=delall"
      class="btn btn-outline-danger btn-sm"
      onclick="return confirm('⚠️ คุณแน่ใจหรือไม่ที่จะลบข้อมูลทั้งหมด?');">
      🗑️ ลบข้อมูลทั้งหมด
    </a>
  </div>
  <div class="table-responsive">
    <table class="equipment-table">
      <tr>
        <th>ลำดับ</th>
        <th>รหัสนักเรียน</th>
        <th>คำนำหน้า</th>
        <th>ชื่อ</th>
        <th>นามสกุล</th>
        <th>ชั้น</th>
        <th>สาขาวิชา</th>
        <th>เบอร์โทรศัพท์</th>
        <th>การจัดการ</th>
      </tr>
      <?php if (count($students) > 0): ?>
        <?php
        $no = 1;
        foreach ($students as $s):
        ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($s["studentid"]) ?></td>
            <td><?= htmlspecialchars($s["prefix"]) ?></td>
            <td><?= htmlspecialchars($s["name"]) ?></td>
            <td><?= htmlspecialchars($s["lastname"]) ?></td>
            <td><?= !empty($s["floor"]) ? htmlspecialchars($s["floor"]) : '<span class="text-muted">-</span>' ?></td>
            <td><?= !empty($s["branch"]) ? htmlspecialchars($s["branch"]) : '<span class="text-muted">-</span>' ?></td>
            <td><?= htmlspecialchars($s["phone"]) ?></td>
            <td class="text-center">
              <a href="index.php?mod=name&b=del&id=<?= htmlspecialchars($s["studentid"]) ?>"
                class="btn-delete"
                onclick="return confirm('⚠️ คุณแน่ใจหรือไม่ที่จะลบข้อมูลของ <?= htmlspecialchars($s["prefix"] . $s["name"] . " " . $s["lastname"]) ?>?');">
                🗑️ ลบข้อมูล
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="9" class="no-data">
            <?php if (!empty($q)): ?>
              ไม่พบข้อมูลที่ค้นหา "<?= htmlspecialchars($q) ?>"
            <?php else: ?>
              <p style="color:#999; text-align:center; padding:20px; font-size:16px;">
                📋 ยังไม่มีข้อมูลรายชื่อผู้ใช้
              </p>
            <?php endif; ?>
          </td>
        </tr>
      <?php endif; ?>
    </table>
  </div>
</div>