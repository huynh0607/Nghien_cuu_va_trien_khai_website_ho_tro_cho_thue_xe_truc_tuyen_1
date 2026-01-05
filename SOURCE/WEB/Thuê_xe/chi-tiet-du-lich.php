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

    <main class="container my-5">
        <div class="row">
            <!-- Ảnh xe -->
            <div class="col-md-6">
                <img id="vehicleImage" src="" class="img-fluid rounded shadow-sm" alt="Tên Xe">
            </div>

            <!-- Thông tin chi tiết -->
            <div class="col-md-6">
                <h2 id="vehicleName"></h2>
                <p class="text-primary fw-bold fs-4" id="vehiclePrice"></p>
                <p id="vehicleDescription"></p>
                <ul id="vehicleFeatures" class="vehicle-feature list-unstyled"></ul>

                <h5>Chi Tiết:</h5>
                <ul id="vehicleExtra" class="list-unstyled"></ul>

                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-success flex-fill" onclick="openBookingModal()">Đặt Xe Ngay</button>
                    <a href="/Thuê_xe/du-lich.php" class="btn btn-secondary flex-fill">Quay Lại</a>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Đặt Xe -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="bookingModalLabel">Đặt Xe</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- FORM GỬI PHP -->
                    <form action="/thuexe/dat-xe.php" method="post" id="bookingForm">

                        <div class="mb-3">
                            <label class="form-label">Họ và Tên *</label>
                            <input type="text" class="form-control" name="hoten" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Số Điện Thoại *</label>
                            <input type="tel" class="form-control" name="sdt" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Số Bằng Lái Xe *</label>
                            <input type="text" class="form-control" name="banglai" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Căn Cước Công Dân *</label>
                            <input type="text" class="form-control" name="cccd" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ngày Thuê xe*</label>
                            <input type="date" class="form-control" name="ngaythue" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ngày Trả Xe *</label>
                            <input type="date" class="form-control" name="ngaytra" required>
                        </div>

                        <!-- THÔNG TIN XE (readonly nhưng vẫn gửi về PHP) -->
                        <div class="mb-3">
                            <label class="form-label">Xe Thuê</label>
                            <input type="text" class="form-control" name="tenxe" id="xe-dang-thue" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Giá Thuê</label>
                            <input type="text" class="form-control" name="giathue" id="gia-dang-thue" readonly>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Đặt Xe Ngay
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>


    <footer class="bg-dark text-white text-center py-4 mt-5">
        <p class="mb-0">&copy; 2024 Thuê Xe Du Lịch & Xe Máy Văn Mới.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openBookingModal() {
            const bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
            bookingModal.show();
        }

        document.addEventListener('DOMContentLoaded', () => {
            const params = new URLSearchParams(window.location.search);
            const id = params.get('id');

            const vehicles = {
                "1": {name:"Toyota Camry 2024", price:"1.500.000 VNĐ/ngày", img:"camry.jpg", desc:"Xe 4 chỗ, tiết kiệm nhiên liệu.", gear:"Tự động", seat:"4", extra:["Động cơ 2.5L", "Màu: Trắng, Đen, Xám", "Hệ thống an toàn 5 sao", "Tiện nghi: Điều hòa tự động, màn hình cảm ứng 9 inch"]},
                "2": {name:"Honda CR-V 2024", price:"1.800.000 VNĐ/ngày", img:"CR-V 2021.jpg", desc:"Xe 7 chỗ, SUV cao cấp.", gear:"Tự động", seat:"7", extra:["Động cơ 1.5L Turbo", "Màu: Đen, Xám, Bạc", "Hệ thống an toàn 5 sao", "Tiện nghi: Ghế da, Cruise Control"]},
                "3": {name:"Ford Everest 2024", price:"2.000.000 VNĐ/ngày", img:"ford.png", desc:"Xe 7 chỗ, mạnh mẽ.", gear:"Tự động", seat:"7", extra:["Động cơ Diesel 2.0L", "Màu: Bạc, Đỏ", "4WD, Hệ thống cảnh báo va chạm", "Tiện nghi: Màn hình 8 inch, Bluetooth"]},
                "4": {name:"Mazda CX-5 2024", price:"1.700.000 VNĐ/ngày", img:"Mazda.webp", desc:"Xe 7 chỗ, sang trọng.", gear:"Tự động", seat:"7", extra:["Động cơ SkyActiv 2.5L", "Màu: Đỏ, Xám, Đen", "Hệ thống an toàn i-Activsense", "Tiện nghi: Ghế chỉnh điện, âm thanh 10 loa"]},
                "5": {name:"Hyundai Santa Fe 2024", price:"1.900.000 VNĐ/ngày", img:"santafe.jpg", desc:"Xe 7 chỗ, hiện đại.", gear:"Tự động", seat:"7", extra:["Động cơ 2.5L", "Màu: Đen, Trắng", "Hệ thống an toàn 5 sao", "Tiện nghi: Cửa sổ trời, điều hòa 2 vùng"]},
                "6": {name:"Toyota Vios 2024", price:"800.000 VNĐ/ngày", img:"vios 2024.png", desc:"Xe 4 chỗ, tiết kiệm.", gear:"Số sàn", seat:"4", extra:["Động cơ 1.5L", "Màu: Trắng, Bạc", "Hệ thống ABS, EBD", "Tiện nghi: Radio, Bluetooth"]},
                "7": {name:"Mitsubishi Xpander 2024", price:"750.000 VNĐ/ngày", img:"Xpander 2024.jpg", desc:"Xe 7 chỗ, rộng rãi, sang trọng, tiết kiệm nhiên liệu.", gear:"Số sàn", seat:"7", extra:["Động cơ 1.5L", "Màu: Bạc, Đen", "Hệ thống an toàn 4 sao", "Tiện nghi: Ghế da, màn hình giải trí 7 inch"]},
                "8": {name:"Honda City 2024", price:"750.000 VNĐ/ngày", img:"city 2024.jpg", desc:"Xe 4 chỗ, gọn nhẹ.", gear:"Tự động", seat:"4", extra:["Động cơ 1.5L", "Màu: Trắng, Xanh", "Hệ thống an toàn 4 sao", "Tiện nghi: Điều hòa tự động, Radio"]},
                "9": {name:"Kia Sorento 2024", price:"2.100.000 VNĐ/ngày", img:"sorento 2024.webp", desc:"Xe 7 chỗ, cao cấp.", gear:"Tự động", seat:"7", extra:["Động cơ 2.5L", "Màu: Đen, Trắng", "Hệ thống an toàn 5 sao", "Tiện nghi: Cửa sổ trời, ghế sưởi"]},
                "10": {name:"honda civic 2025", price:"1.300.000 VNĐ/ngày", img:"Civic 2025.jpg", desc:"Xe 4 chỗ, bền bỉ.", gear:"Tự động", seat:"4", extra:["Động cơ 2.0L", "Màu: Trắng, Đen", "Hệ thống an toàn 5 sao", "Tiện nghi: Ghế da, điều hòa tự động"]},
                "11": {name:"Hyundai Tucson 2024", price:"1.600.000 VNĐ/ngày", img:"tucson.webp", desc:"Xe 4 chỗ, đa năng.", gear:"Tự động", seat:"4", extra:["Động cơ 2.0L", "Màu: Xám, Đen", "Hệ thống an toàn 5 sao", "Tiện nghi: Cửa sổ trời, màn hình 10 inch"]},
                "12": {name:"Toyota Innova 2024", price:"1.400.000 VNĐ/ngày", img:"innova 2024.jpg", desc:"Xe 7 chỗ, phổ biến.", gear:"Tự động", seat:"7", extra:["Động cơ 2.0L", "Màu: Trắng, Bạc", "Hệ thống an toàn 4 sao", "Tiện nghi: Điều hòa 2 vùng, Radio"]}
            };

            if (vehicles[id]) {
                const vehicle = vehicles[id];
                document.getElementById('vehicleName').textContent = vehicle.name;
                document.getElementById('vehiclePrice').textContent = vehicle.price;
                document.getElementById('vehicleImage').src = vehicle.img;
                document.getElementById('vehicleImage').alt = vehicle.name;
                document.getElementById('vehicleDescription').textContent = vehicle.desc;

                document.getElementById('vehicleFeatures').innerHTML = `
                    <li>Hộp số: ${vehicle.gear}</li>
                    <li>Số chỗ: ${vehicle.seat}</li>
                `;

                document.getElementById('vehicleExtra').innerHTML = vehicle.extra.map(item => `<li>${item}</li>`).join('');

                // Điền tự động vào modal
                document.getElementById('xe-dang-thue').value = vehicle.name;
                document.getElementById('gia-dang-thue').value = vehicle.price;
            }
        });
    </script>
</body>
</html>
