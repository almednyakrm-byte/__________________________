<?php
session_start();
require_once '../config/db.php';
$database = new Database();
$conn = $database->getConnection();
if($_POST) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($query)==1) {
        $row = mysqli_fetch_assoc($query);
        if(password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['role'] = $row['role'];
            header("Location: dashboard.php");
        } else header("Location: ../index.php?error=1");
    } else header("Location: ../index.php?error=1");
}
?>