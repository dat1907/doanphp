<?php
require_once "../includes/functions.php";
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // Kiểm tra mật khẩu
    if (strlen($password) < 8) {
        $msg = "Mật khẩu phải có ít nhất 8 ký tự.";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $msg = "Mật khẩu phải có ít nhất 1 chữ hoa.";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $msg = "Mật khẩu phải có ít nhất 1 chữ thường.";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $msg = "Mật khẩu phải có ít nhất 1 chữ số.";
    } elseif ($password !== $confirm) {
        $msg = "Mật khẩu xác nhận không khớp!";
    } else {
        // Kiểm tra email trùng
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $msg = "Email đã tồn tại, hãy dùng email khác.";
        } else {
            // Hash mật khẩu và lưu DB
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hash]);
            $msg = "Đăng ký thành công! Hãy đăng nhập.";
        }
    }
}
?>

<?php include "../includes/header.php"; ?>
<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
  <div class="card shadow-lg p-4" style="max-width:400px; width:100%; border-top:5px solid red;">
    <h3 class="text-center mb-3 text-danger">Đăng ký tài khoản </h3>
    
    <?php if ($msg): ?>
      <div class="alert alert-danger text-center"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Tên người dùng</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Mật khẩu</label>
        <input type="password" name="password" class="form-control" required>
        <small class="text-muted">Ít nhất 8 ký tự, có chữ hoa, chữ thường và số.</small>
      </div>
      <div class="mb-3">
        <label class="form-label">Xác nhận mật khẩu</label>
        <input type="password" name="confirm" class="form-control" required>
      </div>
      <button class="btn btn-danger w-100">Đăng ký</button>
    </form>

    <p class="text-center mt-3">
      Bạn đã có tài khoản? <a href="login.php" class="text-primary fw-bold">Đăng nhập</a>
    </p>
  </div>
</div>
<?php include "../includes/footer.php"; ?>
