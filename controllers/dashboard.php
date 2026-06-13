<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
require_once '../config/db.php';
$database = new Database();
$conn = $database->getConnection();
$users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'];
$tables_result = mysqli_query($conn, "SHOW TABLES");
$tables = [];
while($row = mysqli_fetch_array($tables_result)) {
    if($row[0] != 'users') $tables[] = $row[0];
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>لوحة التحكم</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar"><?php include '../includes/sidebar.php'; ?></div>
<div class="main-content">
    <?php include '../includes/header.php'; ?>
    <div class="container mt-4">
        <h1>مرحباً <?php echo $_SESSION['fullname']; ?></h1>
        <div class="row mt-4">
            <div class="col-md-4"><div class="card bg-primary text-white"><div class="card-body"><h5>عدد المستخدمين</h5><h2><?php echo $users_count; ?></h2></div></div></div>
            <div class="col-md-4"><div class="card bg-success text-white"><div class="card-body"><h5>الجداول المتاحة</h5><h2><?php echo count($tables); ?></h2></div></div></div>
        </div>
    </div>
</div>
</body>
</html>