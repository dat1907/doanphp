<?php
require_once "../includes/functions.php";
require_once "../includes/header.php";

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}
if (!isset($_SESSION['user_id'])) {
  die("Bạn cần đăng nhập trước khi thêm sản phẩm vào giỏ!");
}
$action = $_POST['action'] ?? ($_GET['action'] ?? '');
$product_id = (int)($_POST['id'] ?? ($_GET['id'] ?? 0));
$user_id = $_SESSION['user_id'];

// ✅ Thêm sản phẩm
if ($action === "add" && $product_id > 0) {
    $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $cartItem = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cartItem) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
        $stmt->execute([$cartItem['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $stmt->execute([$user_id, $product_id]);
    }
    header("Location: cart.php");
    exit;
}

// ✅ Xóa sản phẩm
if ($action === "remove" && $product_id > 0) {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    header("Location: cart.php");
    exit;
}

// ✅ Thanh toán (chỉ reset giỏ để demo)
if ($action === "checkout") {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $message = "Thanh toán thành công!";
}

// ✅ Lấy danh sách sản phẩm trong giỏ
$stmt = $pdo->prepare("
    SELECT c.product_id, p.name, p.price, p.image, c.quantity
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<div class="container py-4">
  <h2>Giỏ hàng</h2>
  <?php if (!empty($message)): ?>
    <div class="alert alert-success"><?= $message ?></div>
  <?php endif; ?>

  <?php if (count($cartItems) > 0): ?>
    <table class="table table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Ảnh</th>
          <th>Tên SP</th>
          <th>Giá</th>
          <th>Số lượng</th>
          <th>Tổng</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php $total = 0; foreach ($cartItems as $item): 
          $subtotal = $item['price'] * $item['quantity'];
          $total += $subtotal;
        ?>
        <tr>
          <td><img src="../uploads/<?= $item['image'] ?>" style="height:50px;"></td>
          <td><?= htmlspecialchars($item['name']) ?></td>
          <td><?= number_format($item['price'],0,',','.') ?> ₫</td>
          <td><?= $item['quantity'] ?></td>
          <td><?= number_format($subtotal,0,',','.') ?> ₫</td>
          <td>
            <a href="cart.php?action=remove&id=<?= $item['product_id'] ?>" class="btn btn-sm btn-danger">Xóa</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <h4>Tổng cộng: <?= number_format($total,0,',','.') ?> ₫</h4>
    <a href="checkout.php?action=checkout" class="btn btn-success">Thanh toán</a>
  <?php else: ?>
    <p>Giỏ hàng trống.</p>
  <?php endif; ?>
</div>
<style>
  footer {
    position: relative;
    bottom: 0;
    width: 100%;
    margin-top: auto;
  }
  body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  main {
    flex: 1;
  }
</style>
<main class="container py-4">
  
  <!-- Bảng giỏ hàng -->
</main>

<?php include "../includes/footer.php"; ?>
