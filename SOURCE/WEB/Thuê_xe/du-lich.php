<?php
include "db.php";
$sql = "SELECT * FROM xe_du_lich WHERE trang_thai = 'rảnh'";
$result = mysqli_query($conn, $sql);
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
               <img src="logo.png" alt="Logo" width="56" height="56" class="me-2">Cho Thuê Xe Văn Mới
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
            <h1>Thuê Xe ô tô</h1>
            <p>Chọn xe ô tô phù hợp cho nhu cầu của bạn</p>
             <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="oto.jpg" class="d-block w-100" alt="oto" style="height: 600px; object-fit: cover;">
                </div>
             </div>
        </section>
        <section class="vehicles-section">
            <div class="container">
                <!-- Filter Section -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                       <div class="row g-3 align-items-end">
                            <!-- Lọc theo hộp số -->
                            <div class="col-md-6 col-lg-3">
                                <label class="form-label fw-bold">Hộp Số:</label>
                                <div class="btn-group w-100" role="group" id="gearFilter">
                                    <!-- Hộp số -->
                                    <button class="filter-btn active" data-gear="all">Tất Cả</button>
                                    <button class="filter-btn" data-gear="so-san">Số Sàn</button>
                                    <button class="filter-btn" data-gear="tu-dong">Tự Động</button>
                                </div>
                            </div>

                            <!-- Lọc theo số chỗ -->
                                <div class="col-md-6 col-lg-3">
                                    <label class="form-label fw-bold">Số Chỗ:</label>
                                    <div id="seatFilter">
                                    <button class="filter-btn active" data-seat="all">Tất Cả</button>
                                    <button class="filter-btn" data-seat="4">4 Chỗ</button>
                                    <button class="filter-btn" data-seat="7">7 Chỗ</button>
                                </div>
                            </div>
                        </div>        
                    </div>
                </div>
                
                <div class="row g-4" id="vehiclesGrid">
                    <!-- Các xe 4 chỗ (sedan) -->
                   <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <div class="col-md-6 col-lg-4 col-xl-3 vehicle-card"
                             data-gear="<?= $row['hop_so'] ?>"
                            data-seat="<?= $row['so_cho'] ?>">
                            
                            <div class="card h-100 shadow-sm">
                                <img src="images/<?php echo $row['hinh_anh']; ?>"
                                    class="card-img-top"
                                    alt="<?php echo $row['ten_xe']; ?>"
                                    style="height: 200px; object-fit: cover;">

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?php echo $row['ten_xe']; ?></h5>

                                    <p class="text-primary fw-bold fs-5 mb-2">
                                        <?php echo number_format($row['gia_thue']); ?> VNĐ/ngày
                                    </p>

                                    <p class="card-text text-muted">
                                        <?php echo $row['mo_ta']; ?>
                                    </p>

                                    <div class="d-flex gap-2 mt-auto">
                                        <button onclick="window.location.href='chi-tiet-du-lich.php?id=<?php echo $row['id']; ?>'"
                                                class="btn btn-primary flex-fill">
                                            Xem Chi Tiết
                                        </button>
                                        <button
                                            class="btn btn-booking-green"
                                            style="background-color: #28a745; color: #fff; border: none;"
                                            onclick="openBookingModalCar(
                                                <?= $row['id'] ?>,
                                                '<?= addslashes($row['ten_xe']) ?>',
                                                <?= $row['gia_thue'] ?>
                                            )">
                                            Đặt xe
                                        </button>


                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </section>
    </main>

    <footer class="bg-dark text-white text-center py-4">
        <p class="mb-0">&copy; 2024 Thuê Xe Du Lịch & Xe Máy Văn Mới.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

 <!-- MODAL ĐẶT XE -->
<div class="modal fade" id="bookingModalCar" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form method="post" action="dat-xe.php" id="bookingFormCar" class="modal-content">

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Đặt xe du lịch</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body row g-3">

        <input type="hidden" name="xe_id" id="xe_id_modal_car">
        <input type="hidden" name="ten_xe" id="ten_xe_hidden_car">
        <input type="hidden" name="gia_thue" id="gia_thue_hidden_car">
        <input type="hidden" name="loai_xe" value="xe_du_lich">

        <div class="col-md-6">
          <label>Họ tên</label>
          <input type="text" name="ho_ten" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label>Số điện thoại</label>
          <input type="text" name="so_dien_thoai" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label>Bằng lái</label>
          <input type="text" name="bang_lai" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label>CCCD</label>
          <input type="text" name="cccd" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label>Tên xe</label>
          <input type="text" id="ten_xe_show_car" class="form-control" readonly>
        </div>

        <div class="col-md-6">
          <label>Giá thuê</label>
          <input type="text" id="gia_thue_show_car" class="form-control" readonly>
        </div>

        <div class="col-md-6">
          <label>Ngày thuê</label>
          <input type="date" name="ngay_thue" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label>Ngày trả</label>
          <input type="date" name="ngay_tra" class="form-control" required>
        </div>

      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success w-100">Xác nhận đặt xe</button>
      </div>

    </form>
  </div>
</div>

</div>
</body>
</html>

