<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
require_once '../config/db.php';
$database = new Database();
$conn = $database->getConnection();
$error = '';
$success = '';

if($_POST) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(empty($fullname) || empty($email) || empty($password)) {
        $error = "جميع الحقول مطلوبة";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "البريد الإلكتروني غير صحيح";
    } elseif($password != $confirm_password) {
        $error = "كلمة المرور غير متطابقة";
    } elseif(strlen($password) < 6) {
        $error = "كلمة المرور يجب أن تكون 6 أحرف على الأقل";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if(mysqli_num_rows($check) > 0) {
            $error = "البريد الإلكتروني مسجل بالفعل";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (fullname, email, phone, password, role) VALUES ('$fullname', '$email', '$phone', '$hashed_password', 'customer')";
            if(mysqli_query($conn, $query)) {
                $success = "تم التسجيل بنجاح. يمكنك الآن تسجيل الدخول.";
                $_POST = array();
            } else {
                $error = "حدث خطأ أثناء التسجيل";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>تسجيل مستخدم جديد - نظام_ادارة_ورش_صيانة_اجهزة</title>
<link rel="stylesheet" href="assets/css/bootstrap.min.css"><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-page">
<div class="login-box" style="width:450px;">
    <h2>تسجيل مستخدم جديد</h2>
    <?php if($error): ?>
        <div class='alert alert-danger'><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class='alert alert-success'><?php echo $success; ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="form-group">
            <input type="text" name="fullname" class="form-control" placeholder="الاسم الكامل" value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>" required>
        </div>
        <div class="form-group mt-2">
            <input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        </div>
        <div class="form-group mt-2">
            <input type="text" name="phone" class="form-control" placeholder="رقم الهاتف (اختياري)" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
        </div>
        <div class="form-group mt-2">
            <input type="password" name="password" class="form-control" placeholder="كلمة المرور" required>
        </div>
        <div class="form-group mt-2">
            <input type="password" name="confirm_password" class="form-control" placeholder="تأكيد كلمة المرور" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block mt-3">تسجيل</button>
        <div class="mt-3 text-center">
            <a href="index.php" style="color:#00aaff;">لديك حساب بالفعل؟ سجل دخول</a>
        </div>
    </form>
</div>
</body>
</html>