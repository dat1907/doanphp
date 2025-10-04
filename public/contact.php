<?php
require_once "../includes/header.php";
?>

<div class="container py-5">
  <h2 class="mb-4 text-center">Liên hệ & Nhận thông tin khuyến mãi</h2>
  <div class="row">
    <!-- Form liên hệ -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3">Liên hệ tư vấn</h5>
          <form id="contactForm">
            <div class="mb-3">
              <label class="form-label">Họ và tên</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Số điện thoại</label>
              <input type="tel" name="phone" class="form-control" placeholder="Nhập số điện thoại..." required>
            </div>
            <div class="mb-3">
              <label class="form-label">Nội dung</label>
              <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-danger w-100">Gửi liên hệ</button>
          </form>
          <!-- Thông báo -->
          <div id="successMsgContact" class="alert alert-success mt-3" style="display:none;">
            Cảm ơn bạn! Thông tin đã được gửi thành công.
          </div>
        </div>
      </div>
    </div>

    <!-- Form đăng ký nhận khuyến mãi -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title mb-3">Đăng ký nhận khuyến mãi</h5>
          <p class="text-muted">Nhập email của bạn để không bỏ lỡ ưu đãi mới nhất từ VTD STORE</p>
          <form id="subscribeForm">
            <div class="mb-3">
              <input type="email" name="email" class="form-control" placeholder="Nhập email..." required>
            </div>
            <button type="submit" class="btn btn-danger w-100">Đăng ký</button>
          </form>
          <!-- Thông báo -->
          <div id="successMsgSub" class="alert alert-success mt-3" style="display:none;">
            Bạn đã đăng ký thành công để nhận thông tin khuyến mãi!
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Form liên hệ
  document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();
    document.getElementById("successMsgContact").style.display = "block";
    this.reset();
  });

  // Form khuyến mãi
  document.getElementById("subscribeForm").addEventListener("submit", function(e) {
    e.preventDefault();
    document.getElementById("successMsgSub").style.display = "block";
    this.reset();
  });
</script>

<?php
require_once "../includes/footer.php";
?>
