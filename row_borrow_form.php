<?php
require_once "_db.php";
$db = new db();

// ตรวจสอบว่านักเรียนมีการยืมอุปกรณ์ค้างคืนไหม
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['studentid'])) {
  $student_id = $_POST['studentid'];

  //เช็กว่านักเรียนรหัสนี้ยืมอุปกรณ์ค้างคืนไหม
  $sql = "SELECT 1 FROM borrow
            WHERE studentid = '$student_id'
            AND night = borrowing
            LIMIT 1";

  $rs = $db->query($sql);

  // ถ้ามีการยืมค้างคืนอยู่ ให้ไปหน้าคืนอุปกรณ์แทน
  if ($rs && $rs->num_rows > 0) {
    header("Location: index.php?mod=bor&a=return&student_id=$student_id");
    exit();
  }
}
?>

<div class="form-container">
  <h2>ยืมอุปกรณ์</h2>

  <!-- แท็บสลับระหว่าง "นักเรียนใหม่" กับ "นักเรียนเก่า" -->
  <input type="radio" name="tab" id="tab1" <?= $hasStudent ? "" : "checked" ?>>
  <input type="radio" name="tab" id="tab2" <?= $hasStudent ? "checked" : "" ?>>

  <div class="tab-menu">
    <label for="tab1">ยังไม่มีข้อมูล</label>
    <label for="tab2">มีข้อมูล</label>
  </div>

  <!-- แท็บ 1 ยืมโดยกรอกข้อมูลใหม่ทั้งหมด -->
  <div class="tab-content tab1">

    <!-- กรณีที่รหัสนักเรียนมีอยู่แล้วในระบบ → แจ้งเตือนให้ไปใช้แท็บ 2 แทน -->
    <?php if ($hasStudent): ?>
      <div class="alert alert-danger">
        ❌ <b>เดี๋ยวก่อนครับ นักเรียนรหัส <?= htmlspecialchars($student['studentid']) ?> มีข้อมูลอยู่แล้ว</b><br>
        ชื่อ: <?= htmlspecialchars($student['prefix'] . $student['name']) ?> <?= htmlspecialchars($student['lastname']) ?><br>
        ชั้น: <?= htmlspecialchars($student['floor']) ?> สาขา: <?= htmlspecialchars($student['branch']) ?><br><br>
        ไปใช้แท็บ <b>"มีข้อมูล"</b> แทนนะครับ
      </div>
    <?php else: ?>
      <!-- ฟอร์มกรอกข้อมูลนักเรียนใหม่ -->
      <form method="post">
        <!-- วันที่ยืม (ล็อคเป็นปัจุบัน) -->
        <label>วันที่ยืม</label>
        <input
          type="date"
          name="borrow_date"
          value="<?= date('Y-m-d') ?>"
          min="<?= date('Y-m-d') ?>"
          max="<?= date('Y-m-d') ?>"
          required>

        <!-- รหัสอุปกรณ์ (อ่านอย่างเดียว) -->
        <label>รหัสอุปกรณ์</label>
        <input
          type="text"
          name="deviceid"
          value="<?= htmlspecialchars($equipment['deviceid']) ?>"
          readonly>

        <label>รหัสนักเรียน</label>
        <input
          type="text"
          name="studentid"
          maxlength="8"
          required>

        <label>คำนำหน้า</label>
        <select name="prefix" required>
          <option value="">-- เลือก --</option>
          <option value="เด็กชาย">เด็กชาย</option>
          <option value="เด็กหญิง">เด็กหญิง</option>
          <option value="นาย">นาย</option>
          <option value="นางสาว">นางสาว</option>
        </select>

        <label>ชื่อ</label>
        <input type="text" name="name" required>
        <label>นามสกุล</label>
        <input type="text" name="lastname" required>

        <label>ชั้น</label>
        <select name="floor" required>
          <option value="">-- เลือกชั้น --</option>
          <option value="ปวช.1/1">ปวช.1/1</option>
          <option value="ปวช.1/2">ปวช.1/2</option>
          <option value="ปวช.1/3">ปวช.1/3</option>
          <option value="ปวช.1/4">ปวช.1/4</option>
          <option value="ปวช.1/5">ปวช.1/5</option>
          <option value="ปวช.1/6">ปวช.1/6</option>
          <option value="ปวช.1/7">ปวช.1/7</option>
          <option value="ปวช.1/8">ปวช.1/8</option>
          <option value="ปวช.1/9">ปวช.1/9</option>
          <option value="ปวช.1/10">ปวช.1/10</option>
          <option value="ปวช.1/11">ปวช.1/11</option>
          <option value="ปวช.1/12">ปวช.1/12</option>
          <option value="ปวช.2/1">ปวช.2/1</option>
          <option value="ปวช.2/2">ปวช.2/2</option>
          <option value="ปวช.2/3">ปวช.2/3</option>
          <option value="ปวช.2/4">ปวช.2/4</option>
          <option value="ปวช.2/5">ปวช.2/5</option>
          <option value="ปวช.2/6">ปวช.2/6</option>
          <option value="ปวช.2/7">ปวช.2/7</option>
          <option value="ปวช.2/8">ปวช.2/8</option>
          <option value="ปวช.2/9">ปวช.2/9</option>
          <option value="ปวช.2/10">ปวช.2/10</option>
          <option value="ปวช.2/11">ปวช.2/11</option>
          <option value="ปวช.2/12">ปวช.2/12</option>
          <option value="ปวช.3/1">ปวช.3/1</option>
          <option value="ปวช.3/2">ปวช.3/2</option>
          <option value="ปวช.3/3">ปวช.3/3</option>
          <option value="ปวช.3/4">ปวช.3/4</option>
          <option value="ปวช.3/5">ปวช.3/5</option>
          <option value="ปวช.3/6">ปวช.3/6</option>
          <option value="ปวช.3/7">ปวช.3/7</option>
          <option value="ปวช.3/8">ปวช.3/8</option>
          <option value="ปวช.3/9">ปวช.3/9</option>
          <option value="ปวช.3/10">ปวช.3/10</option>
          <option value="ปวช.3/11">ปวช.3/11</option>
          <option value="ปวช.3/12">ปวช.3/12</option>
          <option value="ปวส.1/1">ปวส.1/1</option>
          <option value="ปวส.1/2">ปวส.1/2</option>
          <option value="ปวส.1/3">ปวส.1/3</option>
          <option value="ปวส.1/4">ปวส.1/4</option>
          <option value="ปวส.1/5">ปวส.1/5</option>
          <option value="ปวส.1/6">ปวส.1/6</option>
          <option value="ปวส.1/7">ปวส.1/7</option>
          <option value="ปวส.1/8">ปวส.1/8</option>
          <option value="ปวส.1/9">ปวส.1/9</option>
          <option value="ปวส.1/10">ปวส.1/10</option>
          <option value="ปวส.1/11">ปวส.1/11</option>
          <option value="ปวส.1/12">ปวส.1/12</option>
          <option value="ปวส.2/1">ปวส.2/1</option>
          <option value="ปวส.2/2">ปวส.2/2</option>
          <option value="ปวส.2/3">ปวส.2/3</option>
          <option value="ปวส.2/4">ปวส.2/4</option>
          <option value="ปวส.2/5">ปวส.2/5</option>
          <option value="ปวส.2/6">ปวส.2/6</option>
          <option value="ปวส.2/7">ปวส.2/7</option>
          <option value="ปวส.2/8">ปวส.2/8</option>
          <option value="ปวส.2/9">ปวส.2/9</option>
          <option value="ปวส.2/10">ปวส.2/10</option>
          <option value="ปวส.2/11">ปวส.2/11</option>
          <option value="ปวส.2/12">ปวส.2/12</option>
        </select>

        <label>สาขา</label>
        <select name="branch" required>
          <option value="">-- เลือกสาขา --</option>
          <option value="บัญชี">บัญชี</option>
          <option value="การตลาด">การตลาด</option>
          <option value="ภาษาต่างประเทศ">ภาษาต่างประเทศ</option>
          <option value="คอมพิวเตอร์ธุรกิจ">คอมพิวเตอร์ธุรกิจ</option>
          <option value="คอมพิวเตอร์กราฟิก">คอมพิวเตอร์กราฟิก</option>
          <option value="ท่องเที่ยว">เทคโนโลยีสารสนเทศ</option>
          <option value="ท่องเที่ยว">ท่องเที่ยว</option>
        </select>

        <label>เบอร์โทรศัพท์</label>
        <input
          type="tel"
          name="phone"
          pattern="[0-9]{10}"
          maxlength="10"
          placeholder="0812345678"
          required>

        <label>รหัสเจ้าหน้าที่</label>
        <input
          type="text"
          name="officerid"
          maxlength="7"
          required>

        <div class="button-group">
          <input type="submit" name="save" value="ยืมอุปกรณ์" class="btn-save">
          <input type="reset" value="รีเซ็ต" class="btn-reset">
        </div>

      </form>
    <?php endif; ?>

  </div>

  <!-- แท็บ 2 ยืมโดยค้นหารหัสนักเรียนที่มีอยู่แล้ว -->
  <div class="tab-content tab2">
    <!-- ฟอร์มตรวจสอบรหัสนักเรียน -->
    <form method="post">
      <label>วันที่ยืม</label>
      <input
        type="date"
        name="borrow_date"
        value="<?= date('Y-m-d') ?>"
        min="<?= date('Y-m-d') ?>"
        max="<?= date('Y-m-d') ?>"
        required>

      <label>รหัสนักเรียน</label>
      <div style="display: flex; gap: 10px;">
        <input
          type="text"
          name="studentid"
          value="<?= htmlspecialchars($student['studentid'] ?? '') ?>"
          maxlength="8"
          required
          style="flex: 1;">

        <!-- ปุ่มค้นหาข้อมูลนักเรียน -->
        <button
          type="submit"
          name="check_student"
          style="padding: 8px 20px; background: #17a2b8; color: white; border: none; border-radius: 4px; cursor: pointer;">
          ตรวจสอบ
        </button>
      </div>
    </form>

    <!-- แสดงข้อมูลนักเรียนที่ค้นเจอ -->
    <?php if ($hasStudent && $student): ?>
      <div class="alert alert-info" style="margin-top: 15px;">
        ✅ <b>เจอแล้ว!</b><br>
        รหัสนักเรียน: <?= htmlspecialchars($student['studentid']) ?><br>
        ชื่อ-นามสกุล: <?= htmlspecialchars($student['prefix'] . $student['name']) ?> <?= htmlspecialchars($student['lastname']) ?><br>
        ชั้น: <?= htmlspecialchars($student['floor']) ?><br>
        สาขา: <?= htmlspecialchars($student['branch']) ?><br>
        เบอร์โทรศัพท์: <?= htmlspecialchars($student['phone']) ?>
      </div>

      <!-- ฟอร์มยืมอุปกรณ์ (ข้อมูลนักเรียนถูกซ่อนไว้) -->
      <form method="post" style="margin-top: 15px;">
        <input type="hidden" name="borrow_date" value="<?= date('Y-m-d') ?>">
        <input type="hidden" name="studentid" value="<?= htmlspecialchars($student['studentid']) ?>">

        <label>รหัสอุปกรณ์</label>
        <input
          type="text"
          name="deviceid"
          value="<?= htmlspecialchars($equipment['deviceid']) ?>"
          readonly>

        <label>รหัสเจ้าหน้าที่</label>
        <input
          type="text"
          name="officerid"
          maxlength="7"
          required>

        <div class="button-group">
          <input
            type="submit"
            name="save"
            value="ยืมอุปกรณ์"
            class="btn-save">
          <input type="reset" value="รีเซ็ต" class="btn-reset">
        </div>
      </form>

    <?php endif; ?>

  </div>

  <!-- กลับไปหน้าเลือกอุปกรณ์ -->
  <p class="back-link">
    <a href="index.php?mod=bor">← กลับไปหน้าเลือกอุปกรณ์</a>
  </p>
</div>