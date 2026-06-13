<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="UTF-8"><title>تعديل users</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css"><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar"><?php include '../includes/sidebar.php'; ?></div>
<div class="main-content">
    <?php include '../includes/header.php'; ?>
    <div class="container mt-4">
        <h2>تعديل</h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="post">
            <div class="mb-3"><label>fullname</label><input type="text" name="fullname" value="<?= $item['fullname'] ?>" class="form-control" required></div>
<div class="mb-3"><label>email</label><input type="text" name="email" value="<?= $item['email'] ?>" class="form-control" required></div>
<div class="mb-3"><label>password</label><input type="text" name="password" value="<?= $item['password'] ?>" class="form-control" required></div>
<div class="mb-3"><label>phone</label><input type="text" name="phone" value="<?= $item['phone'] ?>" class="form-control" required></div>
<div class="mb-3"><label>role</label><input type="text" name="role" value="<?= $item['role'] ?>" class="form-control" required></div>
<div class="mb-3"><label>created_at</label><input type="text" name="created_at" value="<?= $item['created_at'] ?>" class="form-control" required></div>

            <button type="submit" name="submit" class="btn btn-primary">تحديث</button>
            <a href="users.php?action=list" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
</div>
</body>
</html>