<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../index.php");
require_once '../config/db.php';
$database = new Database();
$conn = $database->getConnection();
$id = $_SESSION['user_id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));
if($_POST) {
    $name = $_POST['fullname'];
    $phone = $_POST['phone'];
    mysqli_query($conn, "UPDATE users SET fullname='$name', phone='$phone' WHERE id=$id");
    $_SESSION['fullname'] = $name;
    echo "<script>alert('تم التحديث'); window.location.href='profile.php';</script>";
}
?>
<!DOCTYPE html><html dir="rtl" lang="ar"><head><title>الملف الشخصي</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><div class="sidebar"><?php include '../includes/sidebar.php'; ?></div><div class="main-content"><?php include '../includes/header.php'; ?>
<div class="container mt-4"><h2>الملف الشخصي</h2><form method="post">
<div class="mb-3"><label>الاسم</label><input type="text" name="fullname" class="form-control" value="<?php echo $row['fullname']; ?>" required></div>
<div class="mb-3"><label>البريد</label><input type="email" class="form-control" value="<?php echo $row['email']; ?>" disabled></div>
<div class="mb-3"><label>الهاتف</label><input type="text" name="phone" class="form-control" value="<?php echo $row['phone']; ?>"></div>
<div class="mb-3"><label>الدور</label><input type="text" class="form-control" value="<?php echo $row['role']; ?>" disabled></div>
<button type="submit" class="btn btn-primary">تحديث</button></form></div></div></body></html>