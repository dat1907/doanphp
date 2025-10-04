<?php
session_start();
require_once "../config/db.php"; 
require_once "../includes/functions.php";
require_once "../includes/header.php";

if (!isLoggedIn()) {
    $_SESSION['after_login'] = "checkout.php";
    header("Location: login.php");
    exit;
}

list($items, $total) = getCartItems($pdo);
if (empty($items)) {
    $_SESSION['flash'] = "Giỏ hàng trống.";
    header("Location: index.php");
    exit;
}

$err = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = $_POST['payment_method'] ?? '';
    $user_id = $_SESSION['user_id'];

    // Tạo đơn hàng (pending)
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')");
    $stmt->execute([$user_id, $total]);
    $order_id = $pdo->lastInsertId();

    if ($method === 'vnpay') {
        header("Location: payment_vnpay.php?order_id=$order_id");
        exit;
    } elseif ($method === 'momo') {
        header("Location: payment_momo.php?order_id=$order_id");
        exit;
    } else {
        $err = "Vui lòng chọn phương thức thanh toán.";
    }
}
?>

<div class="container py-4">
  <h3>Thanh toán</h3>
  <?php if ($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>

  <table class="table">
    <tr><th>Sản phẩm</th><th>SL</th><th>Đơn giá</th><th>Tạm tính</th></tr>
    <?php foreach($items as $it): ?>
      <tr>
        <td><?= htmlspecialchars($it['name']) ?></td>
        <td><?= $it['quantity'] ?></td>
        <td><?= number_format($it['price'],0,',','.') ?> ₫</td>
        <td><?= number_format($it['subtotal'],0,',','.') ?> ₫</td>
      </tr>
    <?php endforeach; ?>
  </table>
  <h4>Tổng: <?= number_format($total,0,',','.') ?> ₫</h4>

  <form method="post">
    <h5>Chọn phương thức thanh toán:</h5>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="payment_method" value="vnpay" id="payVNPAY" required>
      <label class="form-check-label" for="payVNPAY">Thanh toán qua VNPay</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="payment_method" value="momo" id="payMOMO" required>
      <label class="form-check-label" for="payMOMO">Thanh toán qua MoMo</label>
    </div>

    <button type="submit" class="btn btn-success mt-3">Thanh toán</button>
  </form>
</div>

<?php include "../includes/footer.php"; ?>
