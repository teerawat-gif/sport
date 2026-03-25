<?php
include "_db.php";
$db = new db();

$a = isset($_GET["a"]) ? $_GET["a"] : "";

// ฟังก์ชันอัปโหลดรูป
function uploadImage($file) {
    if ($file['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $file['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $newname = time() . '_' . $filename;
            $upload_path = 'img/' . $newname;

            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                return $newname;
            }
        }
    }
    return false;
}


/* =======================
   เพิ่มข้อมูล
======================= */
if ($a == "add") {

    if (isset($_POST["save"])) {
        $deviceid = $_POST["deviceid"];
        $name = $_POST["name"];
        $number = $_POST["number"];
        $img = "";

        // เช็คซ้ำ deviceid
        if ($db->sel("equipment", "deviceid='$deviceid'")) {
            echo "<script>alert('❌ รหัสอุปกรณ์นี้มีอยู่แล้ว'); window.history.back();</script>";
            exit;
        }

        // อัปโหลดรูป
        if (isset($_FILES["img"]) && $_FILES["img"]["error"] == 0) {
            $uploaded = uploadImage($_FILES["img"]);
            if ($uploaded) {
                $img = $uploaded;
            } else {
                echo "<script>alert('❌ อัปโหลดรูปภาพไม่สำเร็จ'); window.history.back();</script>";
                exit;
            }
        }

        // เพิ่มข้อมูล
        if ($db->add("equipment", "deviceid,name,number,img", "'$deviceid','$name','$number','$img'")) {
            echo "<script>alert('✅ เพิ่มข้อมูลเรียบร้อยแล้ว'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('❌ เพิ่มข้อมูลไม่สำเร็จ'); window.history.back();</script>";
        }
    }

    $form_title = "เพิ่มรายการอุปกรณ์";
    $deviceid = $name = $number = $img = "";
    include "form.php";
    exit;
}


/* =======================
   แก้ไขข้อมูล (แก้ไข deviceid ได้)
======================= */
if ($a == "edit") {

    $deviceid = $_GET["id"];

    // โหลดข้อมูลเดิมก่อน
    if ($db->sel("equipment", "deviceid='$deviceid'")) {
        $row = $db->res->fetch_assoc();
        $name = $row["name"];
        $number = $row["number"];
        $img = $row["img"];
    } else {
        echo "<script>alert('❌ ไม่พบข้อมูล'); window.location='index.php';</script>";
        exit;
    }

    // ถ้ากดบันทึก
    if (isset($_POST["save"])) {

        $old_deviceid = $_POST["old_deviceid"];  // รหัสเดิม
        $new_deviceid = $_POST["deviceid"];      // รหัสใหม่
        $name = $_POST["name"];
        $number = $_POST["number"];
        $old_img = $_POST["old_img"];

        // เช็คซ้ำเฉพาะกรณีเปลี่ยน deviceid
        if ($new_deviceid != $old_deviceid) {
            if ($db->sel("equipment", "deviceid='$new_deviceid'")) {
                echo "<script>alert('❌ รหัสอุปกรณ์นี้มีอยู่แล้ว'); window.history.back();</script>";
                exit;
            }
        }

        // เช็คว่ามีอัปโหลดรูปใหม่ไหม
        if (isset($_FILES["img"]) && $_FILES["img"]["error"] == 0) {
            $uploaded = uploadImage($_FILES["img"]);
            if ($uploaded) {
                $img = $uploaded;

                // ลบรูปเก่า
                if ($old_img != "" && file_exists("img/" . $old_img)) {
                    unlink("img/" . $old_img);
                }
            } else {
                $img = $old_img;
            }
        } else {
            $img = $old_img;
        }

        // อัปเดตข้อมูล (ใช้ old_deviceid เป็นเงื่อนไข)
        if ($db->upt("equipment",
            "deviceid='$new_deviceid', name='$name', number='$number', img='$img'",
            "deviceid='$old_deviceid'"
        )) {
            echo "<script>alert('✅ แก้ไขเรียบร้อยแล้ว'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('❌ แก้ไขไม่สำเร็จ'); window.history.back();</script>";
        }
    }

    $form_title = "แก้ไขรายการอุปกรณ์";
    include "form.php";
    exit;
}


/* =======================
   ลบข้อมูล
======================= */
if ($a == "del") {

    $deviceid = $_GET["id"];

    if ($db->sel("equipment", "deviceid='$deviceid'")) {
        $row = $db->res->fetch_assoc();
        $img = $row["img"];

        if ($db->del("equipment", "deviceid='$deviceid'")) {

            // ลบไฟล์รูป
            if ($img != "" && file_exists("img/" . $img)) {
                unlink("img/" . $img);
            }

            echo "<script>alert('✅ ลบเรียบร้อยแล้ว'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('❌ ลบไม่สำเร็จ'); window.location='index.php';</script>";
        }
    }

    exit;
}
$data = "";

if ($db->sel("equipment", "1")) {
    while ($row = $db->res->fetch_assoc()) {

        $deviceid = $row["deviceid"];
        $name = $row["name"];
        $number = $row["number"];
        $img = $row["img"];

        $data .= "<tr>
            <td>$deviceid</td>
            <td>$name</td>
            <td>$number</td>
            <td>
                <img src='img/$img' class='equip-img'>
            </td>
            <td class='action-buttons'>
                <a href='index.php?a=edit&id=$deviceid' class='btn-edit'>แก้ไข</a>
                <a href='index.php?a=del&id=$deviceid'
                   onclick=\"return confirm('ลบ $name ใช่หรือไม่?')\"
                   class='btn-del'>ลบ</a>
            </td>
        </tr>";
    }
} else {
    $data .= "<tr>
        <td colspan='5' class='text-center' style='padding: 30px; color:#999;'>
            📋 ยังไม่มีข้อมูลรายการอุปกรณ์กีฬา
        </td>
    </tr>";
}

?>

<div class="slider">
    <div class="slide active"><img src="img/anw4.jpg" alt="ภาพที่1"></div>
    <div class="slide"><img src="img/anw1.jpg" alt="ภาพที่2"></div>
    <div class="slide"><img src="img/anw2.jpg" alt="ภาพที่3"></div>
    <div class="slide"><img src="img/anw3.jpg" alt="ภาพที่4"></div>
    <div class="slide"><img src="img/anw5.jpg" alt="ภาพที่5"></div>
    <div class="slide"><img src="img/anw.jpg" alt="ภาพที่6"></div>

    <button class="nav-btn prev" onclick="changeSlide(-1)">&#10094;</button>
    <button class="nav-btn next" onclick="changeSlide(1)">&#10095;</button>
</div>

<div class="news-bar">
  <div class="scroll-text">
    ยินดีต้อนรับสู่ระบบยืม-คืนอุปกรณ์กีฬา วิทยาลัยเทคโนโลยีหาดใหญ่อำนวยวิทย์
  </div>
</div>

<div class="container mt-5 bg-white p-4 rounded shadow position-relative">

  <h2 class="equipment-title text-center mb-4">รายการอุปกรณ์</h2>

  <a href="index.php?a=add" class="btn btn-outline-success add-btn">
    + เพิ่มรายการอุปกรณ์
  </a>

  <table class="equipment-table">
    <tr>
      <th>รหัสอุปกรณ์</th>
      <th>ชื่ออุปกรณ์</th>
      <th>จำนวนคงเหลือ</th>
      <th>รูปภาพ</th>
      <th>การจัดการ</th>
    </tr>
    <?= $data ?>
  </table>
</div>

<script>
let index = 0;
const slides = document.querySelectorAll(".slide");

function changeSlide(n) {
    slides[index].classList.remove("active");
    index = (index + n + slides.length) % slides.length;
    slides[index].classList.add("active");
}

setInterval(() => { changeSlide(1); }, 8000);
</script>
