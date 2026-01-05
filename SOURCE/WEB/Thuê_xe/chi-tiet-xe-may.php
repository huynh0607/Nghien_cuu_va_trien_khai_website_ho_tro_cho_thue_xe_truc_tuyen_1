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

                <h5>Chi Tiết Bổ Sung:</h5>
                <ul id="vehicleExtra" class="vehicle-extra list-unstyled"></ul>

                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-success flex-fill" onclick="openBookingModal()">Đặt Xe Ngay</button>
                    <a href="/Thuê_xe/xe-may.php" class="btn btn-secondary flex-fill">Quay Lại</a>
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
                            <label class="form-label">Ngày Thuê *</label>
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
        <p class="mb-0">&copy; 2025 Thuê Xe Văn Mới.</p>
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
                "1": {name:"Honda Wave RSX 110", price:"150.000 VNĐ/ngày", img:"rsx.png", desc:"Tiết kiệm nhiên liệu, bền bỉ", gear:"Xe số", extra:["Động cơ 110cc", "Màu: Đỏ, Xanh, Trắng", "Hệ thống phanh CBS", "Tiện nghi: Đồng hồ analog, đèn LED"]},
                "2": {name:"Yamaha Exciter 150", price:"200.000 VNĐ/ngày", img:"ex.webp", desc:"Thể thao, mạnh mẽ", gear:"Xe côn", extra:["Động cơ 150cc", "Màu: Đỏ, Xanh, Đen", "Phanh đĩa trước/sau", "Tiện nghi: Đồng hồ kỹ thuật số, đèn LED"]},
                "3": {name:"Honda SH 150i", price:"300.000 VNĐ/ngày", img:"SH.jpg", desc:"Sang trọng, tiện lợi", gear:"Xe tay ga", extra:["Động cơ 150cc", "Màu: Trắng, Đen, Đỏ", "Hệ thống chống trượt", "Tiện nghi: Smart key, cốp rộng"]},
                "4": {name:"Yamaha Grande 125", price:"250.000 VNĐ/ngày", img:"grande.webp", desc:"Thiết kế hiện đại", gear:"Xe tay ga", extra:["Động cơ 125cc", "Màu: Trắng, Xám, Đen", "Phanh ABS", "Tiện nghi: Cốp rộng, màn hình LCD"]},
                "5": {name:"Honda Air Blade 125", price:"180.000 VNĐ/ngày", img:"ab.png", desc:"Gọn nhẹ, dễ sử dụng", gear:"Xe tay ga", extra:["Động cơ 125cc", "Màu: Đỏ, Trắng, Đen", "Hệ thống phanh CBS", "Tiện nghi: Cốp rộng, khóa từ"]},
                "6": {name:"Piaggio Vespa LX 125", price:"350.000 VNĐ/ngày", img:"vepa.jpg", desc:"Cổ điển, đẳng cấp", gear:"Xe tay ga", extra:["Động cơ 125cc", "Màu: Trắng, Đen", "Phanh đĩa ABS", "Tiện nghi: Đồng hồ LCD, cốp rộng"]},
                "7": {name:"SYM Attila 125", price:"120.000 VNĐ/ngày", img:"attila.png", desc:"Giá rẻ, ổn định", gear:"Xe tay ga", extra:["Động cơ 125cc", "Màu: Trắng, Xám", "Phanh cơ", "Tiện nghi: Cốp nhỏ, dễ sử dụng"]},
                "8": {name:"Honda Vision 110", price:"160.000 VNĐ/ngày", img:"vison.png", desc:"Phổ biến, đáng tin cậy", gear:"Xe tay ga", extra:["Động cơ 110cc", "Màu: Trắng, Đỏ, Xanh", "Phanh cơ", "Tiện nghi: Cốp rộng, khóa điện"]},
                "9": {name:"Yamaha Janus 125", price:"170.000 VNĐ/ngày", img:"janus.webp", desc:"Thiết kế độc đáo", gear:"Xe tay ga", extra:["Động cơ 125cc", "Màu: Trắng, Đen", "Phanh ABS", "Tiện nghi: Smart key, cốp rộng"]},
                "10": {name:"Honda Lead 125", price:"220.000 VNĐ/ngày", img:"lead.png", desc:"Công nghệ hiện đại", gear:"Xe tay ga", extra:["Động cơ 125cc", "Màu: Trắng, Xám, Đen", "Phanh ABS", "Tiện nghi: Cốp rộng, Smart key"]},
                "11": {name:"SYM Shark 125", price:"140.000 VNĐ/ngày", img:"shark.jpg", desc:"Mạnh mẽ, bền bỉ", gear:"Xe tay ga", extra:["Động cơ 125cc", "Màu: Trắng, Đen", "Phanh CBS", "Tiện nghi: Cốp rộng, khóa từ"]},
                "12": {name:"Honda PCX 150", price:"400.000 VNĐ/ngày", img:"pcx.avif", desc:"Cao cấp, sang trọng", gear:"Xe tay ga", extra:["Động cơ 150cc", "Màu: Trắng, Đen, Xám", "Phanh ABS", "Tiện nghi: Cốp rộng, Smart key, đồng hồ LCD"]}
            };

            if (vehicles[id]) {
                const vehicle = vehicles[id];
                document.getElementById('vehicleName').textContent = vehicle.name;
                document.getElementById('vehiclePrice').textContent = vehicle.price;
                document.getElementById('vehicleImage').src = vehicle.img;
                document.getElementById('vehicleImage').alt = vehicle.name;
                document.getElementById('vehicleDescription').textContent = vehicle.desc;

                document.getElementById('vehicleFeatures').innerHTML = `<li>Loại xe: ${vehicle.gear}</li>`;

                document.getElementById('vehicleExtra').innerHTML = vehicle.extra.map(item => `<li>${item}</li>`).join('');

                document.getElementById('xe-dang-thue').value = vehicle.name;
                document.getElementById('gia-dang-thue').value = vehicle.price;
            }
        });
    </script>
</body>
</html>
