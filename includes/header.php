<!-- header.php -->
<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/functions.php";

// Đếm số sản phẩm trong giỏ
$cartCount = getCartCount($pdo);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>VTD STORE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
  <!-- Header -->
  <header style="background-color:#dc2626; padding:10px 20px;">
    <div class="d-flex align-items-center justify-content-between">
      <!-- Bên trái: 3 gạch + logo -->
      <div class="d-flex align-items-center gap-3">
        <!-- Nút 3 gạch -->
        <button class="menu-toggle" onclick="openMenu()" 
                style="background:none; border:none; color:white; font-size:24px;">
          ☰
        </button>
        
        <!-- Logo -->
        <a href="/kimchi/public/" style="color:white; text-decoration:none;">
          <h1 style="margin:0; font-size:24px;">VTD STORE</h1>
        </a>
      </div>

      <!-- Bên phải -->
      <div class="d-flex gap-3 align-items-center">
        <div>
          <div style="color:white;">Gọi mua hàng</div>
          <strong style="color:white;">0389917599</strong>
        </div>
      <!-- Bên phải -->
    <div class="d-flex align-items-center gap-3">
      <!-- Form tìm kiếm -->
<form class="d-flex" action="/kimchi/public/search.php" method="get">
  <input class="form-control me-2" name="q" placeholder="Tìm kiếm điện thoại..." required>
  <button class="btn btn-light" type="submit">Tìm</button>
</form>

        <?php if (isLoggedIn()): ?>
          <div style="color:white;">Hi, <?= htmlspecialchars($_SESSION['username']) ?></div>
          <a class="btn btn-outline-light btn-sm" href="/kimchi/public/cart.php">Giỏ (<?= $cartCount ?>)</a>
          <a class="btn btn-light btn-sm" href="/kimchi/public/logout.php">Đăng xuất</a>
        <?php else: ?>
          <a class="btn btn-light btn-sm" href="/kimchi/public/login.php">Đăng nhập</a>
          <a class="btn btn-outline-light btn-sm" href="/kimchi/public/register.php">Đăng ký</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- Sidebar menu -->
  <div id="sidebarMenu" class="sidebar">
    <button class="close-btn" onclick="closeMenu()">×</button>
    <h3 class="menu-title">Menu</h3>
    <style>
    .menu-title {
  font-size: 20px;
  font-weight: bold;
  color: #dc2626; /* Màu đỏ nổi bật */
  border-bottom: 2px solid #dc2626;
  padding-bottom: 5px;
  margin-bottom: 15px;
  text-transform: uppercase;
  letter-spacing: 1px;
}
    </style>
    <ul>
      <li><a href="/kimchi/public/">Trang chủ</a></li>
      <li><a href="/kimchi/public/products.php">Sản phẩm</a></li>
      <li><a href="/kimchi/public/cart.php">Giỏ hàng</a></li>
      <li><a href="/kimchi/public/contact.php">Liên hệ</a></li>
    </ul>
  </div>

  <style>
    .sidebar {
      position: fixed;
      top: 0;
      left: -180px; /* Ẩn mặc định */
      width: 180px;
      height: 100%;
      background-color: white;
      box-shadow: 2px 0 5px rgba(0,0,0,0.2);
      padding: 20px;
      transition: left 0.3s ease;
      z-index: 1000;
    }
    .sidebar h3 {
      margin-bottom: 20px;
    }
    .sidebar ul {
      list-style: none;
      padding: 0;
    }
    .sidebar ul li {
      margin: 15px 0;
    }
    .sidebar ul li a {
      color: #000;
      text-decoration: none;
      font-size: 16px;
    }
    .close-btn {
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      position: absolute;
      right: 15px;
      top: 10px;
    }
  </style>

  <script>
    function openMenu() {
      document.getElementById("sidebarMenu").style.left = "0";
    }
    function closeMenu() {
      document.getElementById("sidebarMenu").style.left = "-180px";
    }
  </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
