<?php
require_once "../includes/header.php";

// Lấy sản phẩm từ DB
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 8"); // Giới hạn 8 sp
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!-- Banner Carousel trong container -->
<div class="container my-4">
<div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="/kimchi/public/assets/banner/banner1.jpg" class="d-block w-100" style="height:400px; object-fit:cover;" alt="Banner 1">
      </div>
      <div class="carousel-item">
        <img src="/kimchi/public/assets/banner/banner2.jpg" class="d-block w-100" style="height:400px; object-fit:cover;" alt="Banner 2">
      </div>
      <div class="carousel-item">
        <img src="/kimchi/public/assets/banner/banner3.jpg" class="d-block w-100" style="height:400px; object-fit:cover;" alt="Banner 3">
      </div>
    </div>

    <!-- Nút điều hướng -->
    <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>

    <!-- Chấm nhỏ chỉ thị -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#mainBanner" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#mainBanner" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#mainBanner" data-bs-slide-to="2"></button>
    </div>
  </div>
</div>

<div class="container py-5">
  <h2 class="mb-4 text-center">Sản phẩm mới nhất</h2>
  <div class="row">
    <?php foreach ($products as $p): ?>
      <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="/kimchi/uploads/<?= htmlspecialchars($p['image']) ?>" 
               alt="<?= htmlspecialchars($p['name']) ?>"
               class="card-img-top" style="height:200px; object-fit:cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
            <p class="text-danger fw-bold mb-2"><?= number_format($p['price'],0,',','.') ?> ₫</p>
            <p class="text-truncate"><?= htmlspecialchars($p['description']) ?></p>
            
            <div class="mt-auto d-flex gap-2">
              <!-- Xem chi tiết -->
              <a href="product_detail.php?id=<?= $p['id'] ?>" 
                 class="btn btn-outline-secondary btn-sm w-50">
                Xem chi tiết
              </a>

              <!-- Thêm vào giỏ -->
              <form method="post" action="cart.php" onsubmit="return addToCart(event, <?= $p['id'] ?>)" class="w-50">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm w-100">Thêm vào giỏ</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Footer -->
<?php require_once "../includes/footer.php"; ?>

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
