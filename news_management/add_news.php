<?php
include 'config.php';
session_start();

$categories = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $user_id = $_SESSION['user_id'];

    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    mysqli_query($conn, "INSERT INTO news (title, category_id, details, image, user_id) VALUES ('$title','$category_id','$details','$image','$user_id')");
    header("Location: view_news.php");
}
?>

<h2>إضافة خبر جديد</h2>
<form method="POST" enctype="multipart/form-data">
    عنوان الخبر: <input type="text" name="title" required><br>
    الفئة: 
    <select name="category_id">
        <?php while($cat = mysqli_fetch_assoc($categories)) {
            echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
        } ?>
    </select><br>
    تفاصيل الخبر: <textarea name="details"></textarea><br>
    صورة الخبر: <input type="file" name="image"><br>
    <button type="submit" name="submit">إضافة</button>
</form>
<a href="dashboard.php">العودة للصفحة الرئيسية</a>