<div class="body">
  <div class="form-container">
    <h2><?= $form_title ?></h2>
    <form method="post" enctype="multipart/form-data">
      <label>รหัสอุปกรณ์</label>
      <input type="text" name="deviceid" value="<?= $deviceid ?>" required maxlength="5">

      <?php if ($form_title == "แก้ไขรายการอุปกรณ์") { ?>
        <input type="hidden" name="old_deviceid" value="<?= $deviceid ?>">
      <?php } ?>

      <label>ชื่ออุปกรณ์</label>
      <input type="text" name="name" value="<?= isset($name) ? $name : '' ?>" required>

      <label>จำนวน</label>
      <input type="number" name="number" value="<?= isset($number) ? $number : '' ?>" required>

      <label>รูปภาพ <?= isset($img) && $img != '' ? '(เลือกใหม่ถ้าต้องการเปลี่ยน)' : '' ?></label>

      <?php if (isset($img) && $img != ''): ?>
        <div style="margin: 10px 0;">
          <img src="img/<?= htmlspecialchars($img) ?>" style="max-width: 200px; border: 2px solid #ddd; border-radius: 8px; padding: 5px;">
          <input type="hidden" name="old_img" value="<?= htmlspecialchars($img) ?>">
        </div>
      <?php endif; ?>

      <input type="file" name="img" accept="image/*" <?= !isset($img) || $img == '' ? 'required' : '' ?>>

      <div class="button-group">
        <input type="submit" name="save" value="บันทึก" class="btn-save">
        <input type="reset" value="รีเซ็ต" class="btn-reset">
      </div>
    </form>
    <p class="back-link">
      <a href="index.php">กลับไปหน้ารายการ</a>
    </p>
  </div>
</div>