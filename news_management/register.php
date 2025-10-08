<?php
include 'config.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    mysqli_query($conn, $query);
    header("Location: login.php");
}
?>

<h2>تسجيل حساب جديد</h2>
<form method="POST">
    الاسم: <input type="text" name="name" required><br>
    الايميل: <input type="email" name="email" required><br>
    كلمة المرور: <input type="password" name="password" required><br>
    <button type="submit" name="submit">تسجيل</button>
</form>
<a href="login.php">لديك حساب؟ تسجيل الدخول</a>