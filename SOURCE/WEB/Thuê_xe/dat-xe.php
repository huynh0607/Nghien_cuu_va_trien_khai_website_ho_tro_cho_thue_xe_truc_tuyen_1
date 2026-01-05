<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $xe_id        = $_POST['xe_id'];
    $loai_xe = $_POST['loai_xe'];
    $ten_xe  = $_POST['ten_xe'];
    $gia_thue = $_POST['gia_thue'];
    $ho_ten       = $_POST['ho_ten'];
    $so_dien_thoai= $_POST['so_dien_thoai'];
    $bang_lai     = $_POST['bang_lai'] ?? null;
    $cccd         = $_POST['cccd'] ?? null;
    $ngay_thue    = $_POST['ngay_thue'];
    $ngay_tra     = $_POST['ngay_tra'];

    // 1. Kiểm tra ngày
    if ($ngay_tra < $ngay_thue) {
        die("Ngày trả phải sau ngày thuê");
    }

    // 2. Insert vào bảng dat_xe
    $sql = "INSERT INTO dat_xe 
        (xe_id, loai_xe,ten_xe, gia_thue, ho_ten, so_dien_thoai, bang_lai, cccd, ngay_thue, ngay_tra, trang_thai)
        VALUES 
        ('$xe_id', '$loai_xe','$ten_xe', '$gia_thue',  '$ho_ten', '$so_dien_thoai', '$bang_lai', '$cccd', '$ngay_thue', '$ngay_tra', 'dang_thue')";

    if (mysqli_query($conn, $sql)) {

        // 3. Cập nhật trạng thái xe
       if ($loai_xe === 'xe_du_lich') {
            mysqli_query($conn, "UPDATE xe_du_lich SET trang_thai='dang_thue' WHERE id='$xe_id'");
        }

        if ($loai_xe === 'xe_may') {
            mysqli_query($conn, "UPDATE xe_may SET trang_thai='dang_thue' WHERE id='$xe_id'");
        }

        echo "Đặt xe thành công!";
    } else {
        echo "Lỗi SQL: " . mysqli_error($conn);
    }
}
?>
