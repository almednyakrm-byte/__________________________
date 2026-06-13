<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
require_once '../config/db.php';
$database = new Database();
$conn = $database->getConnection();
$id = $_SESSION['user_id'];
if($_POST) {
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM users WHERE id=$id"));
    if(password_verify($old, $row['password'])) {
        if($new == $confirm) {
            $newhash = password_hash($new, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET password='$newhash' WHERE id=$id");
            echo "<script>alert('تم التغيير'); window.location.href='dashboard.php';</script>";
        } else echo "<script>alert('كلمة المرور الجديدة غير متطابقة');</script>";
    } else echo "<script>alert('كلمة المرور القديمة خاطئة');</script>";
}
?>
<!DOCTYPE html><html dir="rtl" lang="ar"><head><title>تغيير كلمة المرور</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="sidebar"><?php include '../includes/sidebar.php'; ?></div><div class="main-content"><?php include '../includes/header.php'; ?>
<div class="container mt-4"><h2>تغيير كلمة المرور</h2><form method="post">
<div class="mb-3"><label>القديمة</label><input type="password" name="old_password" class="form-control" required></div>
<div class="mb-3"><label>الجديدة</label><input type="password" name="new_password" class="form-control" required></div>
<div class="mb-3"><label>تأكيد الجديدة</label><input type="password" name="confirm_password" class="form-control" required></div>
<button type="submit" class="btn btn-primary">تغيير</button></form></div></div></body></html>