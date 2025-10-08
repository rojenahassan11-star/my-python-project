<?php
include 'config.php';
$news = mysqli_query($conn, "SELECT n.id, n.title, c.name AS category, n.deleted FROM news n JOIN categories c ON n.category_id = c.id WHERE n.deleted=0");

echo "<h2>جميع الأخبار</h2>";
echo "<table border='1'>
<tr><th>العنوان</th><th>الفئة</th><th>الإجراءات</th></tr>";
while($row = mysqli_fetch_assoc($news)){
    echo "<tr>
    <td>{$row['title']}</td>
    <td>{$row['category']}</td>
    <td>
        <a href='edit_news.php?id={$row['id']}'>تعديل</a> | 
        <a href='delete_news.php?id={$row['id']}'>حذف</a>
    </td>
    </tr>";
}
echo "</table>";
echo '<a href="dashboard.php">العودة للصفحة الرئيسية</a>';