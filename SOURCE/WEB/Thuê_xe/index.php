<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Bìa - Thuê Xe Du Lịch & Xe Máy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo-container">
               <img src="logo.png" alt="Logo" width="56" height="56" class="me-2">Cho Thuê Xe Văn New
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
        <!-- Carousel -->
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="hinhanhoto.png" class="d-block w-100" alt="Xe City 2019" style="height: 500px; object-fit: cover;">
                </div>

                <div class="carousel-item">
                    <img src="hinhxemay.png" class="d-block w-100" alt="Xe Civic 2025" style="height: 500px; object-fit: cover;">
                </div>

                <div class="carousel-item">
                    <img src="ha3.png" class="d-block w-100" alt="" style="height: 500px; object-fit: cover;">
                </div>

                <div class="carousel-item">
                    <img src="canhgioithieu.jpg" class="d-block w-100" alt="" style="height: 500px; object-fit: cover;">
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>

        <!-- Giới thiệu -->
        <section class="py-5 bg-light">
            <div class="container">
                <h2 class="text-center mb-5 fw-bold text-primary">Giới Thiệu Về Chúng Tôi</h2>
                <p class="text-center lead mb-5">
                    Chúng tôi là đơn vị chuyên cung cấp dịch vụ cho thuê xe du lịch và xe máy hàng đầu. 
                    Với nhiều năm kinh nghiệm trong ngành, chúng tôi cam kết mang đến cho khách hàng những trải nghiệm tốt nhất.
                </p>

                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 text-center p-4">
                            <h3 class="card-title text-primary"><i class="bi bi-check-circle-fill"></i> Xe Đời Mới</h3>
                            <p>Đội xe được bảo dưỡng thường xuyên, đảm bảo an toàn</p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 text-center p-4">
                            <h3 class="card-title text-primary"><i class="bi bi-check-circle-fill"></i> Giá Cả Hợp Lý</h3>
                            <p>Nhiều gói dịch vụ với mức giá cạnh tranh</p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 text-center p-4">
                            <h3 class="card-title text-primary"><i class="bi bi-check-circle-fill"></i> Hỗ Trợ 24/7</h3>
                            <p>Đội ngũ nhân viên luôn sẵn sàng hỗ trợ mọi lúc</p>
                            <p>hotline: 0961909741</p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 text-center p-4">
                            <h3 class="card-title text-primary"><i class="bi bi-check-circle-fill"></i> Thủ Tục Nhanh</h3>
                            <p>Quy trình đơn giản, nhanh chóng và tiện lợi</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <footer class="bg-dark text-white text-center py-4">
        <p class="mb-0">&copy; Thuê Xe Du Lịch & Xe Máy Văn Mới.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

</body>
</html>
