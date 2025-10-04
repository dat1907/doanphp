<?php
require_once "../includes/header.php";

// Lấy id sản phẩm
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Lấy thông tin sản phẩm từ DB
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
  echo "<div class='container py-5'><div class='alert alert-danger'>Không tìm thấy sản phẩm!</div></div>";
  require_once "../includes/footer.php";
  exit;
}
?>

<!-- Wrapper để footer luôn dưới cùng -->
<div class="d-flex flex-column min-vh-100">
  <!-- Nội dung chính -->
  <main class="flex-grow-1">
    <div class="container py-5">
      <div class="row">
        <!-- Ảnh -->
        <div class="col-md-5">
          <img src="/kimchi/uploads/<?= htmlspecialchars($product['image']) ?>" 
               alt="<?= htmlspecialchars($product['name']) ?>" 
               class="img-fluid rounded shadow">
        </div>

        <!-- Thông tin -->
        <div class="col-md-7">
          <h2><?= htmlspecialchars($product['name']) ?></h2>
          <h4 class="text-danger mb-3"><?= number_format($product['price'], 0, ',', '.') ?> ₫</h4>
          <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

          <!-- Nút thêm vào giỏ -->
  <form method="post" action="cart.php" onsubmit="return addToCart(event, <?= $product['id'] ?>)">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <button type="submit" class="btn btn-danger mb-2">
      Thêm vào giỏ
    </button>
  </form>

  <!-- Nút mua ngay -->
  <a href="checkout.php?action=checkout&id=<?= $product['id'] ?>" class="btn btn-success mt-2">
    Mua ngay
  </a>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <?php require_once "../includes/footer.php"; ?>
</div>

<script>
  function addToCart(e, id) {
    e.preventDefault();
    fetch("cart.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "action=add&id=" + id
    })
    .then(res => res.text())
    .then(() => {
      alert("Đã thêm sản phẩm vào giỏ!");
      location.reload();
    });
    return false;
  }
</script>
