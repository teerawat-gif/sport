<?php
date_default_timezone_set("Asia/Bangkok");
include "_db.php";
$db = new db();
$q = $_GET["q"] ?? "";
$borrow_list = [];

// ตั้งเงื่อนไขค้นหา
$where = "1";
if ($q != "") {
    // ป้องกัน SQL 
    $search = addslashes($q);
    // เพิ่มเงื่อนไขค้นหารหัสนักเรียน
    $where .= " AND b.studentid LIKE '%" . $search . "%'";
}
$sql = "SELECT 
            b.*,
            s.prefix,
            s.name,
            s.lastname,
            s.floor,
            s.branch,
            s.phone
        FROM borrow b
        LEFT JOIN students s ON b.studentid = s.studentid
        WHERE $where 
        ORDER BY b.borrowing DESC";



$result = $db->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $borrow_list[] = $row;
    }
}

$action = $_GET['b'] ?? "";

if ($action == "edit" && isset($_GET['studentid'], $_GET['deviceid'], $_GET['borrowing'])) {
    // ถ้ากดบันทึก
    if (isset($_POST['save'])) {
        $night = date("Y-m-d H:i:s");
        $studentid = addslashes($_GET['studentid']);
        $deviceid  = addslashes($_GET['deviceid']);
        $borrowing = addslashes($_GET['borrowing']);

        // ตรวจสอบว่ามีการยืมนี้จริงไหม
        if (!$db->sel("borrow", "studentid='$studentid' AND deviceid='$deviceid' AND borrowing='$borrowing'")) {
            echo "<script>
                alert('❌ ไม่พบข้อมูลการยืม');
                location='index.php?mod=nig';
            </script>";
            exit;
        }

        $borrow_record = $db->res->fetch_assoc();

        // เช็คว่าคืนแล้วไหม
        if (!empty($borrow_record['night']) && $borrow_record['night'] != '0000-00-00 00:00:00') {
            echo "<script>
                alert('⚠️ อุปกรณ์นี้คืนแล้ว');
                location='index.php?mod=nig';
            </script>";
            exit;
        }

        $photoName = "";
        $uploadError = "";

        if (!empty($_FILES['photo']['name'])) {

            if ($_FILES['photo']['error'] === UPLOAD_ERR_OK) {

                // อนุญาตเฉพาะไฟล์รูป
                $allowedExt  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

                $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

                if (!in_array($ext, $allowedExt)) {
                    $uploadError = "นามสกุลไฟล์ไม่ถูกต้อง";
                } else {

                    // ตรวจสอบชนิดไฟล์จริงของรูปภาพ
                    $mime = mime_content_type($_FILES['photo']['tmp_name']);

                    if (!in_array($mime, $allowedMime)) {
                        $uploadError = "ไฟล์ไม่ใช่รูปภาพที่ถูกต้อง";
                    } else {

                        // ตั้งชื่อไฟล์ใหม่
                        $photoName = "return_" . date("Ymd_His") . "_" . rand(1000, 9999) . "." . $ext;

                        // สร้างโฟลเดอร์ถ้ายังไม่มี
                        if (!is_dir("img")) {
                            mkdir("img", 0755, true);
                        }

                        // ย้ายไฟล์
                        if (!move_uploaded_file($_FILES['photo']['tmp_name'], "img/" . $photoName)) {
                            $uploadError = "ไม่สามารถบันทึกไฟล์ได้";
                            $photoName = "";
                        }
                    }
                }
            } else {
                $uploadError = "เกิดข้อผิดพลาดในการอัปโหลด (Error: {$_FILES['photo']['error']})";
            }
        } else {
            $uploadError = "กรุณาเลือกรูปภาพ";
        }

        // ถ้ามี error
        if (!empty($uploadError)) {
            echo "<script>
        alert('❌ {$uploadError}');
        history.back();
    </script>";
            exit;
        }
        // ถ้ามี error ให้แสดงและหยุด
        if (!empty($uploadError)) {
            echo "<script>
                alert('❌ " . addslashes($uploadError) . "');
                history.back();
            </script>";
            exit;
        }

        // เตรียมข้อมูลที่จะอัพเดท
        $set = "night='$night', photo='$photoName'";

        // อัพเดทข้อมูลการยืม 
        $db->upt(
            "borrow",
            $set,
            "studentid='$studentid' AND deviceid='$deviceid' AND borrowing='$borrowing'"
        );

        // เพิ่มจำนวนอุปกรณ์กลับคืนมา +1
        if ($db->sel("equipment", "deviceid='$deviceid'")) {
            $eq = $db->res->fetch_assoc();
            $new_number = $eq['number'] + 1;
            $db->upt(
                "equipment",
                "number='$new_number'",
                "deviceid='$deviceid'"
            );
        }

        // แสดงข้อความสำเร็จ แล้วกลับหน้า row_night.php
        echo "<script>
            alert('✅ คืนอุปกรณ์เรียบร้อย');
            location='index.php?mod=nig';
        </script>";
        exit;
    }
}

// ถ้ากดลบทั้งหมด
if ($action == "delall") {
    // ตรวจสอบว่ามีข้อมูลหรือไม่
    if (count($borrow_list) == 0) {
        echo "<script>
            alert('⚠️ ไม่มีข้อมูลให้ลบ');
            location='index.php?mod=nig';
        </script>";
        exit;
    }

    // รีเซ็ตจำนวนอุปกรณ์ก่อน (เพิ่มจำนวนที่ยืมไปกลับคืนมา)
    foreach ($borrow_list as $row) {
        // เช็คว่ายังไม่ได้คืน
        if (empty($row['night']) || $row['night'] == '0000-00-00 00:00:00') {
            $deviceid = addslashes($row['deviceid']);
            if ($db->sel("equipment", "deviceid='$deviceid'")) {
                $eq = $db->res->fetch_assoc();
                $new_number = $eq['number'] + 1;
                $db->upt(
                    "equipment",
                    "number='$new_number'",
                    "deviceid='$deviceid'"
                );
            }
        }
    }

    // ลบข้อมูลการยืมทั้งหมด
    $db->del("borrow", "1");

    // แสดงข้อความสำเร็จ แล้วกลับหน้า row_night.php
    echo "<script>
        alert('✅ ลบข้อมูลทั้งหมดเรียบร้อย');
        location='index.php?mod=nig';
    </script>";
    exit;
}

// นับจำนวนที่คืนแล้วและยังไม่คืน
$returned_count = 0;
$not_returned_count = 0;
$overdue_count = 0;

foreach ($borrow_list as $row) {
    $isReturned = !empty($row['night']) && $row['night'] != '0000-00-00 00:00:00';

    if ($isReturned) {
        $returned_count++;
    } else {
        $not_returned_count++;

        // เช็คว่าเกินกำหนดไหม
        if (!empty($row['deadline'])) {
            $deadline_timestamp = strtotime($row['deadline']);
            $now_timestamp = time();
            if ($now_timestamp > $deadline_timestamp) {
                $overdue_count++;
            }
        }
    }
}
?>

<div class="container mt-5 bg-white p-4 rounded shadow position-relative">

    <h2 class="text-center mb-4">รายการคืนอุปกรณ์</h2>

    <form method="get" class="mb-3">
        <input type="hidden" name="mod" value="nig">
        <div class="search-container">
            <input type="text"
                name="q"
                class="search-input"
                placeholder="ค้นหา รหัสนักเรียน (เช่น std26895)"
                value="<?= htmlspecialchars($q) ?>"
                maxlength="8"
                pattern="[a-zA-Z0-9]*">
            <div class="search-button-group">
                <button type="submit" class="btn-search">🔍 ค้นหา</button>
                <?php if ($q): ?>
                    <a href="index.php?mod=nig" class="btn-show-all">↺ แสดงทั้งหมด</a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <div class="row mb-3">
        <div class="col-md-3">
            <div class="alert alert-info" style="margin: 0;">
                📊 <b>ทั้งหมด:</b> <?= count($borrow_list) ?> รายการ
            </div>
        </div>
        <div class="col-md-3">
            <div class="alert alert-success" style="margin: 0;">
                ✅ <b>คืนแล้ว:</b> <?= $returned_count ?> รายการ
            </div>
        </div>
        <div class="col-md-3">
            <div class="alert alert-warning" style="margin: 0;">
                ⏳ <b>ยังไม่คืน:</b> <?= $not_returned_count ?> รายการ
            </div>
        </div>
        <div class="col-md-3">
            <div class="alert alert-danger" style="margin: 0;">
                ⚠️ <b>เกินกำหนด:</b> <?= $overdue_count ?> รายการ
            </div>
        </div>
    </div>

    <?php if (count($borrow_list) > 0): ?>
        <div class="text-end mb-3">
            <a href="index.php?mod=nig&b=delall"
                class="btn btn-outline-danger btn-sm"
                onclick="return confirm('⚠️ คุณแน่ใจหรือไม่ที่จะลบข้อมูลทั้งหมด?\n\nการกระทำนี้จะ:\n- ลบข้อมูลการยืมทั้งหมด\n- คืนจำนวนอุปกรณ์ที่ยังไม่ได้คืน\n- ไม่สามารถย้อนกลับได้!');">
                🗑️ ลบข้อมูลทั้งหมด
            </a>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="equipment-table">
            <thead>
                <tr>
                    <th>วันที่ยืม</th>
                    <th>กำหนดส่ง</th>
                    <th>วันที่คืนจริง</th>
                    <th>รหัสนักเรียน</th>
                    <th>คำนำหน้า</th>
                    <th>ชื่อ</th>
                    <th>นามสกุล</th>
                    <th>รหัสอุปกรณ์</th>
                    <th>รหัสเจ้าหน้าที่</th>
                    <th>รูปภาพ</th>
                    <th>สถานะ</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($borrow_list):
                    foreach ($borrow_list as $row):
                        $isReturned = !empty($row['night']) && $row['night'] != '0000-00-00 00:00:00';
                        $isOverdue = false;
                        if (!$isReturned && !empty($row['deadline'])) {
                            $deadline_timestamp = strtotime($row['deadline']);
                            $now_timestamp = time();
                            if ($now_timestamp > $deadline_timestamp) {
                                $isOverdue = true;
                            }
                        }
                ?>

                        <tr style="<?= $isOverdue ? 'background-color: #fff3cd;' : '' ?>">
                            <td><?= date('d/m/Y H:i', strtotime($row['borrowing'])) ?></td>
                            <td>
                                <?= date('d/m/Y H:i', strtotime($row['deadline'])) ?>
                                <?php if ($isOverdue): ?>
                                    <br><span class="badge bg-danger">เกินกำหนด</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $isReturned ? date('d/m/Y H:i', strtotime($row['night'])) : '-' ?></td>
                            <td><?= htmlspecialchars($row['studentid']) ?></td>
                            <td><?= !empty($row['prefix']) ? htmlspecialchars($row['prefix']) : '-' ?></td>
                            <td><?= !empty($row['name']) ? htmlspecialchars($row['name']) : '-' ?></td>
                            <td><?= !empty($row['lastname']) ? htmlspecialchars($row['lastname']) : '-' ?></td>
                            <td><?= htmlspecialchars($row['deviceid']) ?></td>
                            <td><?= htmlspecialchars($row['officerid']) ?></td>

                            <!-- รูปภาพ (ถ้ามีให้แสดง ไม่มีแสดง -) -->
                            <td class="text-center">
                                <?php if (!empty($row['photo']) && file_exists("img/" . $row['photo'])): ?>
                                    <a href="img/<?= htmlspecialchars($row['photo']) ?>" target="_blank">
                                        <img src="img/<?= htmlspecialchars($row['photo']) ?>"
                                            width="60"
                                            class="rounded"
                                            style="cursor: pointer;"
                                            title="คลิกเพื่อดูขนาดเต็ม"
                                            alt="รูปคืนอุปกรณ์">
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($isReturned): ?>
                                    <span class="badge bg-success">✅ คืนแล้ว</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">⏳ ยังไม่คืน</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if (!$isReturned): ?>
                                    <form method="post" enctype="multipart/form-data"
                                        action="index.php?mod=nig&b=edit&studentid=<?= urlencode($row['studentid']) ?>&deviceid=<?= urlencode($row['deviceid']) ?>&borrowing=<?= urlencode($row['borrowing']) ?>"
                                        style="margin: 0;"
                                        onsubmit="return confirm('ยืนยันการคืนอุปกรณ์?\n\nรหัสนักเรียน: <?= htmlspecialchars($row['studentid']) ?>\nรหัสอุปกรณ์: <?= htmlspecialchars($row['deviceid']) ?>');">
                                        <input type="file"
                                            name="photo"
                                            class="form-control form-control-sm mb-1"
                                            accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                                            required>

                                        <button class="btn btn-sm btn-success w-100"
                                            name="save"
                                            type="submit">
                                            💾 บันทึกคืน
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach;
                else: ?>
                    <!-- ถ้าไม่มีข้อมูล -->
                    <tr>
                        <td colspan="12" class="text-center" style="padding: 30px;">
                            <div style="color: #999;">
                                <?php if ($q): ?>
                                    🔍 ไม่พบข้อมูลรหัสนักเรียน "<?= htmlspecialchars($q) ?>"
                                <?php else: ?>
                                    📋 ยังไม่มีข้อมูลการยืมอุปกรณ์
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>