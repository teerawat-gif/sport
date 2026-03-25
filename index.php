<?php
session_start();
if (!isset($_SESSION['username']) && !isset($_SESSION['password'])) {
    header("Location: log.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบยืม-คืนอุปกรณ์</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
<?php
include_once "_db.php";
include "header.php";
?>

<main class="main-content">
<?php
$mod = $_GET["mod"] ?? "index";

switch ($mod) {
    case "aloc":
        include "row_aloc.php";
        break;
    case "bor":
        include "row_borrow.php";
        break;
    case "nig":
        include "row_night.php";
        break;
    case "name":
        include "row_name.php";
        break;
    case "history":
        include "row_history.php";
        break;
    default:
        include "row_index.php";
}
?>
</main>

<?php include "foorter.php"; ?>

</body>
</html>
