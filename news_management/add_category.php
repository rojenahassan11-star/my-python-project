<?php
include 'config.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
    header("Location: view_categories.php");
}
?>

<h2>إضافة فئة جديدة</h2>
<form method="POST">
    اسم الفئة: <input type="text" name="name" required><br>
    <button type="submit" name="submit">إضافة</button>
</form>
<a href="dashboard.php">العودة للصفحة الرئيسية</a>