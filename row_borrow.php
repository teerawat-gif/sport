<?php
date_default_timezone_set("Asia/Bangkok");
include "_db.php";
$db = new db();
// รับค่าพารามิเตอร์ a จาก URL ว่าทำไร
$a = $_GET["a"] ?? "";

if ($a == "add") {
    // รับรหัสอุปกรณ์จาก URL
    $deviceid = $_GET["id"] ?? "";

    // ตรวจสอบว่ามีอุปกรณ์นี้ในระบบไหม
    if (!$db->sel("equipment", "deviceid='$deviceid'")) {
        echo "<script>alert('ไม่พบอุปกรณ์'); location='index.php?mod=bor';</script>";
        exit;
    }

    // ดึงข้อมูลอุปกรณ์
    $equipment = $db->res->fetch_assoc();

    // ตัวแปรสำหรับเก็บสถานะและข้อมูลนักเรียน
    $hasStudent = false;
    $student = null;
    // ปุ่ม "ตรวจสอบ" ในแท็บ "มีข้อมูล"
    if (isset($_POST["check_student"])) {
        $studentid = $_POST["studentid"];

        // ค้นหาข้อมูลนักเรียนในฐานข้อมูล
        if ($db->sel("students", "studentid='$studentid'")) {
            $hasStudent = true;
            $student = $db->res->fetch_assoc();
        }
    }
    // ปุ่ม "ยืมอุปกรณ์" (บันทึกข้อมูล)
    if (isset($_POST["save"])) {
        // กำหนดเวลาที่ยืมและกำหนดส่ง วันต่อไป เช่นยืมวันนี้เวลานี้ ต้องคืนพรุ่งนี้เวลานี้
        $borrowing = date("Y-m-d H:i:s");
        $deadline  = date("Y-m-d H:i:s", strtotime("+1 day"));
        // รับค่าจากฟอร์ม
        $studentid = trim($_POST["studentid"]);
        $officerid = trim($_POST["officerid"]);
        // อาร์เรย์สำหรับเก็บข้อความ error
        $errors = [];
        // ตรวจสอบ
        if (empty($studentid)) {
            $errors[] = "❌ กรุณากรอกรหัสนักเรียน";
        }


        if (empty($officerid) || $officerid == "0") {
            $errors[] = "❌ กรุณากรอกรหัสเจ้าหน้าที่ (ห้ามเว้นว่าง)";
        }


        if (!empty($studentid) && strlen($studentid) > 8) {
            $errors[] = "❌ รหัสนักเรียนต้องไม่เกิน 8 ตัว";
        }

        if (!empty($officerid) && strlen($officerid) > 8) {
            $errors[] = "❌ รหัสเจ้าหน้าที่ต้องไม่เกิน 8 ตัว";
        }

        if (!empty($studentid) && $db->sel("borrow", "studentid='$studentid' AND (night='' OR night='0000-00-00 00:00:00' OR night IS NULL)")) {
            $errors[] = "❌ นักเรียนรหัส $studentid มีรายการยืมที่ยังไม่คืน กรุณาคืนอุปกรณ์ก่อน";
        }

        // ถ้านักเรียนไม่มีข้อมูลในระบบต้องกรอกข้อมูลใหม่ทั้งหมด
        if (!$db->sel("students", "studentid='$studentid'")) {
            $prefix   = trim($_POST["prefix"]   ?? "");
            $name     = trim($_POST["name"]     ?? "");
            $lastname = trim($_POST["lastname"] ?? "");
            $floor    = trim($_POST["floor"]    ?? "");
            $branch   = trim($_POST["branch"]   ?? "");
            $phone    = trim($_POST["phone"]    ?? "");

            // ตรวจสอบ
            if (empty($prefix)) $errors[] = "❌ กรุณาเลือกคำนำหน้า";
            if (empty($name)) $errors[] = "❌ กรุณากรอกชื่อ";
            if (empty($lastname)) $errors[] = "❌ กรุณากรอกนามสกุล";
            if (empty($floor)) $errors[] = "❌ กรุณากรอกชั้น";
            if (empty($branch)) $errors[] = "❌ กรุณากรอกสาขา";
            if (empty($phone)) $errors[] = "❌ กรุณากรอกเบอร์โทรศัพท์";

            if (!empty($phone) && !preg_match('/^[0-9]{10}$/', $phone)) {
                $errors[] = "❌ เบอร์โทรศัพท์ต้อง 10 หลัก";
            }

            // ตรวจสอบว่าเบอร์โทรซ้ำกับคนอื่นไหม
            if (!empty($phone) && $db->sel("students", "phone='$phone'")) {
                $errors[] = "❌ เบอร์โทรศัพท์ $phone ซ้ำกับข้อมูลอื่น";
            }
        }

        if (!empty($errors)) {
            // รวม errors ทั้งหมดเป็นข้อความเดียว โดยขึ้นบรรทัดใหม่
            $error_msg = implode("\\n\\n", $errors);

            echo "<script>";
            echo "alert('" . addslashes($error_msg) . "');";
            echo "location='index.php?mod=nig';";
            echo "</script>";
            exit;
        }
        // ถ้านักเรียนไม่มีในระบบสร้างข้อมูลนักเรียนใหม่
        if (!$db->sel("students", "studentid='$studentid'")) {
            $prefix   = trim($_POST["prefix"] ?? "");
            $name     = trim($_POST["name"] ?? "");
            $lastname = trim($_POST["lastname"] ?? "");
            $floor    = trim($_POST["floor"] ?? "");
            $branch   = trim($_POST["branch"] ?? "");
            $phone    = trim($_POST["phone"] ?? "");

            // เพิ่ม
            $db->add(
                "students",
                "studentid,prefix,name,lastname,floor,branch,phone",
                "'$studentid','$prefix','$name','$lastname','$floor','$branch','$phone'"
            );
        }

        // บันทึกรายการยืม
        $db->add(
            "borrow",
            "borrowing,deadline,night,studentid,deviceid,officerid,photo",
            "'$borrowing','$deadline','','$studentid','$deviceid','$officerid',''"
        );

        // ลดจำนวนอุปกรณ์ในคลังลง 1
        if ($db->sel("equipment", "deviceid='$deviceid'")) {
            $eq = $db->res->fetch_assoc();
            $db->upt(
                "equipment",
                "number='" . ($eq['number'] - 1) . "'",
                "deviceid='$deviceid'"
            );
        }

        // แสดงข้อความสำเร็จและกลับไปหน้าหลัก
        echo "<script>alert('บันทึกเรียบร้อย'); location='index.php?mod=nig';</script>";
        exit;
    }

    // แสดงฟอร์มยืมอุปกรณ์
    include "row_borrow_form.php";
    return;
}
// ดึงข้อมูลอุปกรณ์ทั้งหมดจากฐานข้อมูล
$equipments = [];
if ($db->sel("equipment", "1")) {
    while ($row = $db->res->fetch_assoc()) {
        $equipments[] = $row;
    }
}
?>
<div class="container mt-5 bg-white p-4 rounded shadow">
    <h2 class="equipment-title text-center mb-4">ยินดีต้อนรับสู่ระบบยืม</h2>
    <div class="row justify-content-center">
        <?php
        // ถ้าไม่มีอุปกรณ์เลย
        if (count($equipments) == 0) {
            echo "<tr>
                <td colspan='5' style='padding:30px;'>
                    <div style='display:flex; justify-content:center; align-items:center; color:#999; font-size:16px;'>
                        📋 ยังไม่มีข้อมูลรายการอุปกรณ์กีฬา
                    </div>
                </td>
            </tr>";
        }
        
        
        

        // วนลูปแสดงอุปกรณ์แต่ละตัว
        foreach ($equipments as $b): ?>
            <div class="col-md-3 mb-4">
                <div class="equipment-card text-center">
                    <img src="img/<?= htmlspecialchars($b["img"]) ?>" class="equipment-icon" alt="<?= htmlspecialchars($b["name"]) ?>">
                    <p class="equipment-name"><?= htmlspecialchars($b["name"]) ?></p>
                    <p>จำนวนที่มี : <strong><?= intval($b["number"]) ?></strong></p>

                    <!-- ปุ่มยืมถ้ามีของหรือแสดงว่าหมด -->
                    <?php if ($b["number"] > 0): ?>
                        <a href="index.php?mod=bor&a=add&id=<?= htmlspecialchars($b["deviceid"]) ?>" class="borrow-btn">ยืมอุปกรณ์</a>
                    <?php else: ?>
                        <span class="text-danger">⛔ อุปกรณ์หมด</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>