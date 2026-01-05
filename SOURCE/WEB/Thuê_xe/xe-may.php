<?php
include "db.php";
    $sql = "SELECT * FROM xe_may WHERE trang_thai = 'rảnh'";
    $result = mysqli_query($conn, $sql);
if (!$result) {
    die("Lỗi truy vấn xe máy: " . mysqli_error($conn));
}
?>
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
               <img src="logo.png" alt="Logo" width="56" height="56" class="me-2"> Cho Thuê Xe Văn Mới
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

<main>
    <section class="page1-header">
        <h1>Thuê Xe Máy</h1>
        <p>Chọn xe máy phù hợp cho nhu cầu của bạn</p>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="hinhxemay.png" class="d-block w-100" alt="Xe City 2019" style="height: 600px; object-fit: cover;">
        </div>
    </div>
</section>
<div class="filter-wrapper-top">
    <h4 class="filter-title">Lọc Theo Loại Xe</h4>
        <div class="filter-container-top">
            <button class="filter-btn active" data-filter="all">Tất Cả</button>
            <button class="filter-btn" data-filter="xe_so">Xe Số</button>
            <button class="filter-btn" data-filter="xe_con">Xe Côn</button>
            <button class="filter-btn" data-filter="xe_tay_ga">Xe Tay Ga</button>
    </div>
</div>
                   <!-- Xe số -->
<section class="vehicles-section">
    <div class="container">
        <div class="vehicles-grid">
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <div class="vehicle-card" id="xe-<?php echo $row['id']; ?>" data-type="<?php echo $row['loai_xe']; ?>">
                    <img src="<?php echo $row['hinh_anh']; ?>" alt="Xe <?php echo $row['ten_xe']; ?>">
                        <div class="vehicle-info">
                            <h3><?php echo $row['ten_xe']; ?></h3>
                                <p class="price"><?php echo number_format($row['gia_thue']); ?> VNĐ/ngày</p>
                                <p class="description">Mô tả ngắn gọn về xe</p>
                                <div class="vehicle-buttons">
                                    <button onclick="window.location.href='chi-tiet-xe-may.php?id=<?php echo $row['id']; ?>'" class="btn-detail">Xem Chi Tiết</button>
                                        <button 
                                            style="background-color: #28a745; color: #fff; border: none;"
                                            onclick="openBookingModalBike(
                                            <?= $row['id'] ?>,
                                            '<?= $row['ten_xe'] ?>',
                                            <?= $row['gia_thue'] ?>
                                            )">Đặt xe
                                        </button>
                                </div>
                        </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
        <!-- form Đặt Xe -->
           <div class="modal fade" id="bookingModalBike" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form class="modal-content" method="post" action="dat-xe.php">

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Đặt xe máy</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body row g-3">
        <input type="hidden" name="xe_id" id="xe_id_modal_bike">
        <input type="hidden" name="ten_xe" id="ten_xe_hidden_bike">
        <input type="hidden" name="gia_thue" id="gia_thue_hidden_bike">
        <input type="hidden" name="loai_xe" value="xe_may">
         <div class="form-group">
                <label>Họ và tên *</label>
                <input type="text" name="ho_ten" required>
            </div>
            <div class="form-group">
                <label>Số điện thoại *</label>
                <input type="tel" name="so_dien_thoai" required>
            </div>
            <div class="form-group">
                <label>Số bằng lái *</label>
                <input type="text" name="bang_lai" required>
            </div>
            <div class="form-group">
                <label>Căn cước công dân *</label>
                <input type="text" name="cccd" required>
            </div>
            <div class="form-group">
                <label>Ngày thuê *</label>
                <input type="date" name="ngay_thue" required>
            </div>
            <div class="form-group">
                <label>Ngày trả *</label>
                <input type="date" name="ngay_tra" required>
            </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success w-100">Xác nhận đặt xe</button>
      </div>

    </form>
  </div>
</div>


    </main>

    <footer>
        <p>&copy; 2024 Thuê Xe Du Lịch & Xe Máy Văn Mới.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <!-- ⭐ SCRIPT LỌC XE ⭐ -->
    <script>
        const filterButtons = document.querySelectorAll(".filter-btn");
        const vehicleCards = document.querySelectorAll(".vehicle-card");

        filterButtons.forEach(btn => {
            btn.addEventListener("click", () => {
                const filter = btn.getAttribute("data-filter");

                vehicleCards.forEach(card => {
                    const type = card.getAttribute("data-type");

                    if (filter === "all" || type === filter) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });
        });
    </script>
</body>
</html>
