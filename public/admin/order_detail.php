<?php
require_once "../../includes/functions.php";
if (!isAdmin()) {
    header("Location: ../login.php");
    exit;
}

$id = intval($_GET['id']);
$order = $conn->query("SELECT o.*, u.username 
                       FROM orders o LEFT JOIN users u ON o.user_id=u.id 
                       WHERE o.id=$id")->fetch_assoc();
if (!$order) {
    die("Không tìm thấy đơn hàng");
}

$items = $conn->query("SELECT oi.*, p.name 
                       FROM order_items oi 
                       JOIN products p ON oi.product_id=p.id 
                       WHERE oi.order_id=$id");

include "../../includes/header.php";
?>
<div class="container py-4">
  <h3>Chi tiết đơn hàng #<?= $id ?></h3>
  <p>Khách hàng: <?= htmlspecialchars($order['username'] ?: 'Khách vãng lai') ?></p>
  <p>Ngày: <?= $order['created_at'] ?></p>
  <p>Trạng thái: <?= $order['status'] ?></p>
  <p>Tổng tiền: <?= number_format($order['total'],0,',','.') ?> ₫</p>

  <h5>Sản phẩm</h5>
  <table class="table">
    <tr><th>Tên</th><th>SL</th><th>Giá</th><th>Tạm tính</th></tr>
    <?php while($it=$items->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($it['name']) ?></td>
        <td><?= $it['qty'] ?></td>
        <td><?= number_format($it['price'],0,',','.') ?> ₫</td>
        <td><?= number_format($it['price']*$it['qty'],0,',','.') ?> ₫</td>
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="orders.php" class="btn btn-secondary">Quay lại</a>
</div>
<?php include "../../includes/footer.php"; ?>
