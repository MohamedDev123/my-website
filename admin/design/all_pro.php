<?php
include("fun/connect.php"); // تأكد من الاتصال بقاعدة البيانات

$select = "SELECT * FROM products";
$result = $conn->query($select);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>products</title>
  <link rel="stylesheet" href="css/bootstrap.min.css"> <!-- تأكد ان عندك Bootstrap -->
</head>
<body>

  <div class="container mt-4">
    <a href="?action=add" class="btn btn-primary mb-3">اضافة منتج</a>

    <table class="table table-bordered">
      <thead class="thead-dark">
        <tr>
          <th>id</th>
          <th>الاسم</th>
          <th>السعر</th>
          <th>الصورة</th>
          <th>القسم</th>
          <th>العدد</th>
          <th>التحكم</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($result as $pro): ?>
          <tr>
            <td><?= $pro["id"] ?></td>
            <td><?= $pro["name"] ?></td>
            <td><?= $pro["price"] ?></td>
            <td><img src="imag/<?= $pro["image"] ?>" style="height: 100px;"></td>
            <td>
              <?php
              $cat_id = $pro["cat"];
              $select_cat = "SELECT * FROM cat WHERE id='$cat_id'";
              $result_cat = $conn->query($select_cat);
              $cat = $result_cat->fetch_assoc();
              echo $cat["name"];
              ?>
            </td>
            <td><?= $pro["count"] ?></td>
            <td>
              <a href="fun/delete_pro.php?id=<?= $pro['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد أنك تريد الحذف؟');">حذف</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
