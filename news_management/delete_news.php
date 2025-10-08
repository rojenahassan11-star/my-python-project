<?php
include 'config.php';
$id = $_GET['id'];
mysqli_query($conn, "UPDATE news SET deleted=1 WHERE id='$id'");
header("Location: view_news.php");