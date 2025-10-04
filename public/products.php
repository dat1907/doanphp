<?php
require_once "../includes/header.php";

// Lấy danh sách sản phẩm từ DB
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-4">
  <h2 class="mb-4"> Danh sách sản phẩm</h2>

  <div class="row">
    <?php foreach ($products as $p): ?>
      <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
          <!-- Ảnh sản phẩm -->
          <img src="/kimchi/uploads/<?= htmlspecialchars($p['image']) ?>" 
               class="card-img-top" 
               alt="<?= htmlspecialchars($p['name']) ?>"
               style="height:200px; object-fit:cover;">

          <div class="card-body d-flex flex-column">
            <!-- Tên + giá -->
            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
            <p class="card-text text-danger fw-bold">
              <?= number_format($p['price'], 0, ',', '.') ?> ₫
            </p>

            <!-- Mô tả ngắn -->
            <p class="text-truncate"><?= htmlspecialchars($p['description']) ?></p>

            <!-- Nút chức năng -->
            <div class="mt-auto d-flex flex-column gap-2">
              <!-- Thêm vào giỏ (không chuyển trang) -->
              <form method="post" action="cart.php" onsubmit="return addToCart(event, <?= $p['id'] ?>)">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="btn btn-danger w-100">
                  Thêm vào giỏ
                </button>
              </form>

              <!-- Xem chi tiết -->
              <a href="product_detail.php?id=<?= $p['id'] ?>" 
                 class="btn btn-outline-dark w-100">
                 Xem chi tiết
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script>
  // AJAX thêm giỏ hàng
  function addToCart(e, id) {
    e.preventDefault();
    fetch("cart.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "action=add&id=" + id
    })
    .then(res => res.text())
    .then(data => {
      alert("Đã thêm sản phẩm vào giỏ hàng!");
      // Có thể update số lượng giỏ hàng trên header ở đây nếu muốn
      location.reload();
    });
    return false;
  }
</script>

<?php require_once "../includes/footer.php"; ?>
