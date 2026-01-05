<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thuê Xe Du Lịch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo-container">
               <img src="logo.png" alt="Logo" width="56" height="56" class="me-2"> Cho Thuê Xe Văn New
                <div class="logo-text" style="display:none;">THUÊ XE</div>
            </div>
            <nav class="main-nav">
                <a href="/Thuê_xe/index.php">Trang Chủ</a>
                <a href="/Thuê_xe/du-lich.php">Xe Ô Tô</a>
                <a href="/Thuê_xe/xe-may.php" >Xe Máy</a>
                <a href="/Thuê_xe/gioi-thieu.php">Giới Thiệu</a>
                <a href="/Thuê_xe/lien-he.php">Liên Hệ</a>
            </nav>
        </div>
    </header>
<!-- Nội dung -->
<main class="container mt-5 pt-5">
  <h2 class="text-center mb-4 text-primary">Liên hệ với Văn New</h2>
  <p class="text-center text-muted mb-5">
    Mọi thắc mắc hoặc yêu cầu thuê xe, vui lòng để lại thông tin – chúng tôi sẽ phản hồi trong thời gian sớm nhất.
  </p>

  <div class="row g-4">
    <div class="col-md-6">
      <form id="contactForm" class="p-3 border rounded bg-white shadow-sm">
        <div class="mb-3">
          <label for="name" class="form-label">Họ và tên</label>
          <input type="text" class="form-control" id="name" placeholder="Nhập họ tên của bạn" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" placeholder="email@example.com" required>
        </div>
        <div class="mb-3">
          <label for="phone" class="form-label">Số điện thoại</label>
          <input type="tel" class="form-control" id="phone" placeholder="0909 xxx xxx" required>
        </div>
        <div class="mb-3">
          <label for="message" class="form-label">Nội dung liên hệ</label>
          <textarea class="form-control" id="message" rows="5" placeholder="Nhập lời nhắn của bạn..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100">Gửi liên hệ</button>
      </form>
    </div>

    <div class="col-md-6">
      <div class="p-3 border rounded bg-white shadow-sm h-100">
        <h5 class="text-primary mb-3">Thông tin liên hệ</h5>
        <p><strong>Văn New – Dịch vụ cho thuê xe</strong></p>
        <p>Địa chỉ: Số 126, Trường Đại học Trà Vinh</p>
        <p>Email: ttmp0605@gmail.com</p>
        <p>Hotline: 0961909748</p>
        <p>Giờ làm việc: 8h00 – 21h00 (T2 – CN)</p>
        <hr>
        <h6>Theo dõi chúng tôi</h6>
        <p>
          🌐 <a href="#" class="text-decoration-none">Facebook</a><br>
          📸 <a href="#" class="text-decoration-none">Instagram</a><br>
          💬 <a href="#" class="text-decoration-none">Zalo</a>
        </p>
      </div>
    </div>
  </div>
</main>

<footer class="bg-dark text-white text-center py-3 mt-5">
  &copy; 2025 Văn New – Dịch vụ cho thuê xe chuyên nghiệp
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('contactForm').addEventListener('submit', e=>{
  e.preventDefault();
  alert('✅ Cảm ơn bạn đã liên hệ với Văn New! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
  e.target.reset();
});
</script>
</body>
</html>
