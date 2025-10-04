<?php
require_once "../includes/functions.php";

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search = '%' . $_GET['q'] . '%';
    
    try {
        $stmt = $pdo->prepare("
            SELECT id, name, price, image 
            FROM products 
            WHERE name LIKE ? OR description LIKE ? 
            ORDER BY 
                CASE 
                    WHEN name LIKE ? THEN 1
                    WHEN description LIKE ? THEN 2
                    ELSE 3
                END,
                name
            LIMIT 5
        ");
        
        $searchTerm = '%' . $_GET['q'] . '%';
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm . '%', $searchTerm . '%']);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($products) > 0) {
            foreach ($products as $product) {
                echo '<div class="search-result-item p-2 border-bottom">';
                echo '  <a href="product.php?id=' . $product['id'] . '" class="text-decoration-none text-dark d-flex align-items-center">';
                echo '    <img src="../assets/img/' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '" style="width: 50px; height: 50px; object-fit: cover;" class="me-3">';
                echo '    <div>';
                echo '      <div class="fw-bold">' . htmlspecialchars($product['name']) . '</div>';
                echo '      <div class="text-primary">' . number_format($product['price'], 0, ',', '.') . ' ₫</div>';
                echo '    </div>';
                echo '  </a>';
                echo '</div>';
            }
            echo '<div class="text-center mt-2"><a href="search.php?q=' . urlencode($_GET['q']) . '" class="btn btn-sm btn-outline-primary w-100">Xem tất cả kết quả</a></div>';
        } else {
            echo '<div class="text-center text-muted py-3">Không tìm thấy sản phẩm nào phù hợp</div>';
        }
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Lỗi: ' . $e->getMessage() . '</div>';
    }
} else {
    echo '<div class="text-center text-muted py-3">Vui lòng nhập từ khóa tìm kiếm</div>';
}
?>
