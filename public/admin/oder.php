<?php
require_once "../../includes/functions.php";
if (!isAdmin()) {
    header("Location: ../login.php");
    exit;
}
include "../../includes/header.php";

$orders = $conn->query("SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC");
?>
<div class="container py-4">
  <h3>Đơn hàng</h3>
  <table class="table">
    <tr><th>ID</th><th>Khách</th><th>Ngày</th><th>Trạng thái</th><th>Tổng</th><th>Chi tiết</th></tr>
    <?php while($o = $orders->fetch_assoc()): ?>
      <tr>
        <td><?= $o['id'] ?></td>
        <td><?= htmlspecialchars($o['username'] ?: 'Khách vãng lai') ?></td>
        <td><?= $o['created_at'] ?></td>
        <td><?= $o['status'] ?></td>
        <td><?= number_format($o['total'],0,',','.') ?> ₫</td>
        <td>
          <a class="btn btn-sm btn-info" href="order_detail.php?id=<?= $o['id'] ?>">Xem</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include "../../includes/footer.php"; ?>
