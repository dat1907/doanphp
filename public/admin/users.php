<?php
require_once "../../includes/functions.php";
if (!isAdmin()) {
    header("Location: ../login.php");
    exit;
}

$users = $conn->query("SELECT id, username, email, is_admin, created_at FROM users ORDER BY created_at DESC");

include "../../includes/header.php";
?>
<div class="container py-4">
  <h3>Quản lý người dùng</h3>
  <table class="table">
    <tr><th>ID</th><th>Username</th><th>Email</th><th>Admin</th><th>Ngày tạo</th></tr>
    <?php while($u=$users->fetch_assoc()): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= $u['is_admin'] ? '✔' : '' ?></td>
        <td><?= $u['created_at'] ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include "../../includes/footer.php"; ?>
