<?php
require_once __DIR__ . '/../includes/db.php'; // Kết nối DB
require_once __DIR__ . '/../includes/header.php';

// Lấy sản phẩm từ DB
try {
    $stmt = $pdo->query("SELECT * FROM products LIMIT 6"); 
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}
?>

<main class="container py-4">
    <h1>Sản phẩm nổi bật</h1>
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                    <?php else: ?>
                        <img src="/assets/img/no-image.png" class="card-img-top" alt="No image">
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($product['description']) ?></p>
                        <p><strong><?= number_format($product['price'], 0, ',', '.') ?> ₫</strong></p>
                        <form action="cart.php?action=add&id=<?= $product['id'] ?>" method="post">
                            <button class="btn btn-sm btn-primary">Thêm</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
