<?php
include 'condb.php';
session_start();

if(isset($_POST['username']) && isset($_POST['password'])){
    $username = $_POST['username'];
    $password = hash('sha512', $_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM staff WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if($row){
        $_SESSION["username"]  = $row['username'];
        $_SESSION["password"]  = $row['password'];
        $_SESSION["name"] = $row['name'];    
        $_SESSION["lastname"]  = $row['lastname'];
        
        header("Location: index.php");
    
    } else {
        $_SESSION["Error"] = "ชื่อผู้ใช้หรือรหัสผ่านของคุณไม่ถูกต้อง";
        header("Location: log.php");
        
    }
} else {
    $_SESSION["Error"] = "กรุณากรอกชื่อผู้ใช้และรหัสผ่าน";
    header("Location: log.php");
    
}
?>
