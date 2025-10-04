<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "m4&s"; // غيّر الاسم حسب قاعدة البيانات اللي أنشأتها

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

?>
