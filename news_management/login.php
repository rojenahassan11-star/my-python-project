<?php
session_start();
include 'config.php';

if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: dashboard.php");
    } else {
        echo "بيانات الدخول غير صحيحة";
    }
}
?>

<h2>تسجيل الدخول</h2>
<form method="POST">
    الايميل: <input type="email" name="email" required><br>
    كلمة المرور: <input type="password" name="password" required><br>
    <button type="submit" name="submit">دخول</button>
</form>
<a href="register.php">إنشاء حساب جديد</a>