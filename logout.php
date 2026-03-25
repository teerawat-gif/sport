<?php
session_start();

// ทำลาย session ทั้งหมด
session_unset();
session_destroy();

// กลับไปหน้าเข้าสู่ระบบ
header("Location: log.php");
exit();
?>
