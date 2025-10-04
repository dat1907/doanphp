<?php
require_once "../includes/functions.php";
include "../includes/header.php";

// Lấy từ khóa tìm kiếm và trang hiện tại
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$perPage = 12;
$offset = ($page - 1) * $perPage;

$totalItems = 0;
$totalPages = 1;
$products = [];
$error = null;

try {
    if (!empty($search)) {
        // Nếu có từ khóa -> tìm kiếm theo name hoặc description
        $searchTerm = '%' . $search . '%';

        // Đếm tổng số sản phẩm phù hợp
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM products 
            WHERE name LIKE ? OR description LIKE ?
        ");
        $stmt->execute([$searchTerm, $searchTerm]);
        $totalItems = (int)$stmt->fetchColumn();
        $totalPages = max(1, ceil($totalItems / $perPage));

        // Lấy sản phẩm theo trang
        $stmt = $pdo->prepare("
            SELECT * 
            FROM products 
            WHERE name LIKE ? OR description LIKE ?
            ORDER BY id DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->bindValue(1, $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(2, $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(3, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(4, $offset, PDO::PARAM_INT);
        $stmt->execute();

        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Nếu không có từ khóa -> hiển thị sản phẩm mới nhất
        $stmt = $pdo->prepare("
            SELECT SQL_CALC_FOUND_ROWS * 
            FROM products 
            ORDER BY id DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalItems = (int)$pdo->query("SELECT FOUND_ROWS()")->fetchColumn();
        $totalPages = max(1, ceil($totalItems / $perPage));
    }
} catch (PDOException $e) {
    $error = "Lỗi khi tìm kiếm sản phẩm: " . $e->getMessage();
}
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <form action="search.php" method="get" class="mb-4">
                <div class="input-group">
                    <input type="text" name="q" class="form-control form-control-lg" 
                           value="<?= htmlspecialchars($search) ?>" 
                           placeholder="Nhập tên sản phẩm cần tìm...">
                    <button class="btn btn-danger" type="submit">
                        <i class="fas fa-search me-2"></i>Tìm kiếm
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($search)): ?>
        <h2 class="mb-4">
            Kết quả tìm kiếm cho: "<?= htmlspecialchars($search) ?>"
            <small class="text-muted">(<?= $totalItems ?> kết quả)</small>
        </h2>
    <?php else: ?>
        <h2 class="mb-4">Tất cả sản phẩm</h2>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php elseif (empty($products)): ?>
        <div class="text-center py-5">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h3>Không tìm thấy sản phẩm nào</h3>
            <p class="text-muted">Xin vui lòng thử lại với từ khóa khác</p>
            <a href="/kimchi/public/" class="btn btn-danger mt-3">
                <i class="fas fa-home me-2"></i>Về trang chủ
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100" data-aos="fade-up">
                        <div class="product-image-container">
                            <img src="/kimchi/uploads/<?= htmlspecialchars($p['image']) ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($p['name']) ?>">
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                            <p class="card-text text-muted small">
                                <?= substr($p['description'], 0, 60) ?>
                                <?= strlen($p['description']) > 60 ? '...' : '' ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto">
    <div class="price text-primary fw-bold">
        <?= number_format($p['price'], 0, ',', '.') ?> ₫
    </div>
    
    <div class="btn-group">
        <!-- Nút xem chi tiết -->
        <a href="product_detail.php?id=<?= $p['id'] ?>" class="btn btn-info btn-sm">
            <i ></i> Xem
        </a>

        <!-- Nút thêm giỏ hàng -->
        <form action="cart.php?action=add&id=<?= $p['id'] ?>" method="post" class="ms-2 d-inline">
            <button class="btn btn-danger btn-sm" 
                    <?= $p['stock'] <= 0 ? 'disabled' : '' ?>>
                <i class="fas fa-cart-plus"></i> 
                <?= $p['stock'] > 0 ? 'Thêm' : 'Hết hàng' ?>
            </button>
        </form>
    </div>
</div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Phân trang -->
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation" class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?q=<?= urlencode($search) ?>&page=<?= $page - 1 ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?q=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?q=<?= urlencode($search) ?>&page=<?= $page + 1 ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include "../includes/footer.php"; ?>
