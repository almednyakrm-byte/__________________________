<?php session_start(); if(isset($_SESSION['user_id'])) header("Location: controllers/dashboard.php"); ?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>تسجيل الدخول - نظام_ادارة_ورش_صيانة_اجهزة</title>
<link rel="stylesheet" href="assets/css/bootstrap.min.css"><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-page">
<div class="login-box">
    <h2>تسجيل الدخول</h2>
    <?php if(isset($_GET['error'])) echo "<div class='alert alert-danger'>بيانات خاطئة</div>"; ?>
    <form action="controllers/authenticate.php" method="POST">
        <input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" class="form-control mt-2" placeholder="كلمة المرور" required>
        <button type="submit" class="btn btn-primary btn-block mt-3">دخول</button>
    </form>
    <div class="mt-3 text-center">
        <a href="controllers/register.php" style="color:#00aaff;">ليس لديك حساب؟ سجل الآن</a>
    </div>
</div>
</body>
</html>