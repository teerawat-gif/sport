<?php
include 'condb.php';

$officerid = $_POST['officerid'];
$prefix    = $_POST['prefix'];
$name      = $_POST['name'];
$lastname  = $_POST['lastname'];
$username  = $_POST['username'];
$password  = $_POST['password'];

// เช็คความยาวรหัสผ่าน ต้อง 4-10 ตัว
if (strlen($password) < 4 || strlen($password) > 10) {
    echo "<script>alert('รหัสผ่านต้องมีความยาวระหว่าง 4 ถึง 10 ตัวอักษร'); window.history.back();</script>";
    exit();
}

// เช็คความยาวรหัสเจ้าหน้าที่ ต้อง 1-8 ตัว
if (strlen($officerid) < 1 || strlen($officerid) > 8) {
    echo "<script>alert('รหัสต้องมีความยาว 1–8 ตัวอักษร'); window.history.back();</script>";
    exit();
}

// เช็ค officerid ซ้ำ
$check = $conn->prepare("SELECT officerid FROM staff WHERE officerid = ?");
$check->bind_param("s", $officerid);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "<script>alert('❌ รหัสเจ้าหน้าที่นี้มีอยู่แล้ว'); window.history.back();</script>";
    exit();
}
$check->close();

// เข้ารหัสผ่าน
$password = hash('sha512', $password);

// บันทึกข้อมูล
$stmt = $conn->prepare("INSERT INTO staff (officerid, prefix, name, lastname, username, password) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $officerid, $prefix, $name, $lastname, $username, $password);

if ($stmt->execute()) {
    echo "<script>
            alert('บันทึกข้อมูลเรียบร้อย');
            window.location='log.php';
          </script>";
} else {
    echo "<script>
            alert('บันทึกข้อมูลไม่สำเร็จ');
            window.history.back();
          </script>";
}

$stmt->close();
$conn->close();
?>
