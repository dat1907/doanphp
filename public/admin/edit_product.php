<?php
require_once "../../includes/functions.php";
if (!isAdmin()) {
    header("Location: ../login.php");
    exit;
}

$id = intval($_GET['id']);
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if (!$product) {
    die("Không tìm thấy sản phẩm");
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = $_POST['image'] ?: 'placeholder.png';

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=? WHERE id=?");
    $stmt->bind_param("ssdisi", $name, $desc, $price, $stock, $image, $id);
    if ($stmt->execute()) {
        $msg = "Cập nhật thành công.";
        $product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
    } else {
        $msg = "Lỗi khi cập nhật.";
    }
}

include "../../includes/header.php";
?>
<div class="container py-4">
  <h3>Sửa sản phẩm #<?= $id ?></h3>
  <?php if ($msg): ?><div class="alert alert-info"><?= $msg ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <label>Tên</label>
      <input class="form-control" name="name" value="<?= htmlspecialchars($product['name']) ?>">
    </div>
    <div class="mb-3">
      <label>Giá</label>
      <input class="form-control" name="price" value="<?= $product['price'] ?>">
    </div>
    <div class="mb-3">
      <label>Stock</label>
      <input class="form-control" name="stock" value="<?= $product['stock'] ?>">
    </div>
    <div class="mb-3">
      <label>Ảnh</label>
      <input class="form-control" name="image" value="<?= htmlspecialchars($product['image']) ?>">
    </div>
    <div class="mb-3">
      <label>Mô tả</label>
      <textarea class="form-control" name="description"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>
    <button class="btn btn-primary">Lưu</button>
    <a href="products.php" class="btn btn-secondary">Quay lại</a>
  </form>
</div>
<?php include "../../includes/footer.php"; ?>
