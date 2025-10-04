<?php
include("connect.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $delete = "DELETE FROM products WHERE id = '$id'";
    $conn->query($delete);

    // بعد الحذف رجّع لصفحة المنتجات مع باراميتر success
    header("Location: ../products.php?deleted=1");
    exit;
}
