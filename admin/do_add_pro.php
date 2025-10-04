<?php





include("fun/connect.php");

// استقبال البيانات من الفورم
$name  = $_POST['name']  ?? '';
$price = $_POST['price'] ?? '';
$count = $_POST['count'] ?? '';
$desc  = $_POST['desc']  ?? '';
$image = $_POST['image'] ?? '';
$cat   = $_POST['cat']   ?? '';  // <-- مهم جدًا

// معالجة الصورة
$image_name = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $image_tmp  = $_FILES['image']['tmp_name'];
    $image_name = time() . '-' . basename($_FILES['image']['name']);
    $destination = "imag/" . $image_name;

    if (!move_uploaded_file($image_tmp, $destination)) {
        echo "❗ فشل رفع الصورة!";
        exit();
    }
}


// تأكد من أن كل الحقول مليانة
if ($name && $price && $count && $desc && $image && $cat) {
    $insert = "INSERT INTO products (name, price, image, count, description, cat)
               VALUES ('$name', '$price', '$image', '$count', '$description', '$cat')";

    if ($conn->query($insert)) {
        header("Location:products.php");
        exit();
    } else {
        echo "خطأ في تنفيذ الإدخال: " . $conn->error;
    }
} else {
    echo "❗ يرجى ملء جميع الحقول";
}
?>
