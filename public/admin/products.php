<?php
require_once "../../includes/functions.php";
if (!isAdmin()) {
    header("Location: ../login.php");
    exit;
}
$msg = "";

// thêm sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='add') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = $_POST['image'] ?: 'placeholder.png';
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdis", $name, $desc, $price, $stock, $image);
    if ($stmt->execute()) $msg = "Thêm sản phẩm thành công.";
    else $msg = "Lỗi thêm sản phẩm.";
}

$products = $pdo->query("SELECT * FROM products");
include "../../includes/header.php";
?>
<div class="container py-4">
  <h3>Quản lý sản phẩm</h3>
  <?php if ($msg): ?><div class="alert alert-info"><?= $msg ?></div><?php endif; ?>

  <h5>Thêm sản phẩm</h5>
  <form method="post" class="mb-4">
    <input type="hidden" name="action" value="add">
    <div class="row">
      <div class="col"><input class="form-control" name="name" placeholder="Tên" required></div>
      <div class="col"><input class="form-control" name="price" placeholder="Giá" required></div>
      <div class="col"><input class="form-control" name="stock" placeholder="Stock" required></div>
      <div class="col"><input class="form-control" name="image" placeholder="Tên file ảnh"></div>
    </div>
    <div class="mt-2"><textarea class="form-control" name="description" placeholder="Mô tả"></textarea></div>
    <button class="btn btn-success mt-2">Thêm</button>
  </form>

  <h5>Danh sách</h5>
  <table class="table">
    <tr><th>ID</th><th>Tên</th><th>Giá</th><th>Stock</th><th>Hành động</th></tr>
    <?php while($p = $products->fetch_assoc()): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= number_format($p['price'],0,',','.') ?></td>
        <td><?= $p['stock'] ?></td>
        <td>
          <a class="btn btn-sm btn-warning" href="edit_product.php?id=<?= $p['id'] ?>">Sửa</a>
          <a class="btn btn-sm btn-danger" href="delete_product.php?id=<?= $p['id'] ?>" onclick="return confirm('Xóa?')">Xóa</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include "../../includes/footer.php"; ?>
