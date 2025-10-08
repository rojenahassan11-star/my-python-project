<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
?>

<h2>مرحباً <?php echo $_SESSION['user_name']; ?></h2>
<nav>
    <a href="add_category.php">إضافة فئة</a> |
    <a href="view_categories.php">عرض الفئات</a> |
    <a href="add_news.php">إضافة خبر</a> |
    <a href="view_news.php">عرض الأخبار</a> |
    <a href="deleted_news.php">عرض الأخبار المحذوفة</a> |
    <a href="logout.php">تسجيل خروج</a>
</nav>