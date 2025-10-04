<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/db.php";

/**
 * Kiểm tra đăng nhập
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Kiểm tra quyền admin
 */
function isAdmin(): bool {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

/**
 * Lấy số lượng sản phẩm trong giỏ (theo user_id trong DB)
 */
function getCartCount(PDO $pdo): int {
    if (!isLoggedIn()) return 0;
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row && $row['total'] ? (int)$row['total'] : 0;
}

/**
 * Lấy danh sách sản phẩm trong giỏ và tổng tiền
 */
function getCartItems(PDO $pdo): array {
    if (!isLoggedIn()) return [[], 0];
    
    // Lấy danh sách sản phẩm
    $stmt = $pdo->prepare("
        SELECT c.product_id, p.name, p.price, p.image, c.quantity, (p.price * c.quantity) as subtotal
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Tính tổng tiền
    $total = 0;
    foreach ($items as $item) {
        $total += $item['subtotal'];
    }
    
    return [$items, $total];
}
