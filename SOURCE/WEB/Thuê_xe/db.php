<?php
$conn = mysqli_connect("localhost", "root", "", "Thuê_xe");

if (!$conn) {
    die("Lỗi kết nối CSDL: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
?>
