<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM categories");

echo "<h2>الفئات</h2>";
echo "<table border='1'>
<tr><th>Id</th><th>اسم الفئة</th></tr>";
while($row = mysqli_fetch_assoc($result)){
    echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td></tr>";
}
echo "</table>";
echo '<a href="dashboard.php">العودة للصفحة الرئيسية</a>';