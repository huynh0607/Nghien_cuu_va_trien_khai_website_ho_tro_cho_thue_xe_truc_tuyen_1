document.addEventListener('DOMContentLoaded', () => {

    /* =========================
       VALIDATE FORM XE MÁY
    ========================== */
    const bikeForm = document.getElementById('bookingFormBike');

    if (bikeForm) {
        bikeForm.addEventListener('submit', function (e) {
            const ngayThue = bikeForm.querySelector('[name="ngay_thue"]').value;
            const ngayTra  = bikeForm.querySelector('[name="ngay_tra"]').value;

            if (new Date(ngayTra) < new Date(ngayThue)) {
                e.preventDefault();
                alert('Ngày trả phải sau ngày thuê');
            }
        });
    }
});

/* =========================
   MỞ MODAL XE MÁY – BOOTSTRAP
========================= */
function openBookingModalBike(xeId, tenXe, giaThue) {
    document.getElementById('xe_id_modal_bike').value = xeId;
    document.getElementById('ten_xe_hidden_bike').value = tenXe;
    document.getElementById('gia_thue_hidden_bike').value = giaThue;

    const modal = new bootstrap.Modal(
        document.getElementById('bookingModalBike')
    );
    modal.show();
}

document.addEventListener('DOMContentLoaded', () => {

  /* ===== VALIDATE FORM XE Ô TÔ ===== */
  const carForm = document.getElementById('bookingFormCar');
  if (carForm) {
    carForm.addEventListener('submit', function (e) {
      const ngayThue = carForm.querySelector('[name="ngay_thue"]').value;
      const ngayTra  = carForm.querySelector('[name="ngay_tra"]').value;

      if (new Date(ngayTra) < new Date(ngayThue)) {
        e.preventDefault();
        alert('Ngày trả phải sau ngày thuê');
      }
    });
  }

  /* ===== LỌC XE ===== */
  const cars = document.querySelectorAll('.vehicle-card');
  const gearBtns = document.querySelectorAll('#gearFilter .filter-btn');
  const seatBtns = document.querySelectorAll('#seatFilter .filter-btn');

  let gear = 'all';
  let seat = 'all';

  gearBtns.forEach(btn => {
    btn.onclick = () => {
      gearBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      gear = btn.dataset.gear;
      filterCars();
    };
  });

  seatBtns.forEach(btn => {
    btn.onclick = () => {
      seatBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      seat = btn.dataset.seat;
      filterCars();
    };
  });

  function filterCars() {
    cars.forEach(car => {
      const okGear = gear === 'all' || car.dataset.gear === gear;
      const okSeat = seat === 'all' || car.dataset.seat === seat;
      car.style.display = (okGear && okSeat) ? '' : 'none';
    });
  }

});

/* ===== MODAL XE Ô TÔ ===== */
function openBookingModalCar(xeId, tenXe, giaThue) {
  document.getElementById('xe_id_modal_car').value = xeId;
  document.getElementById('ten_xe_hidden_car').value = tenXe;
  document.getElementById('gia_thue_hidden_car').value = giaThue;

  document.getElementById('ten_xe_show_car').value = tenXe;
  document.getElementById('gia_thue_show_car').value =
    Number(giaThue).toLocaleString('vi-VN') + ' VNĐ/ngày';

  new bootstrap.Modal(
    document.getElementById('bookingModalCar')
  ).show();
}
