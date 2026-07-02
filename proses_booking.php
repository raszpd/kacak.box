<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

$hotel_id = mysqli_real_escape_string($koneksi, $_POST['hotel_id']);
$check_in = mysqli_real_escape_string($koneksi, $_POST['check_in']);
$check_out = mysqli_real_escape_string($koneksi, $_POST['check_out']);
$guests = intval($_POST['guests']);
$harga = intval($_POST['harga']);

// Hitung malam
$d1 = new DateTime($check_in);
$d2 = new DateTime($check_out);
$malam = max(1, $d2->diff($d1)->days);

$total = $malam * $harga;

$q = "INSERT INTO bookings (username, hotel_id, check_in, check_out, guests, total_price, status)
      VALUES (
        '{$_SESSION['username']}',
        '$hotel_id',
        '$check_in',
        '$check_out',
        '$guests',
        '$total',
        'confirmed'
      )";

if(mysqli_query($koneksi, $q)){
    echo "<script>
        alert('Booking berhasil! Total: Rp " . number_format($total) . "');
        window.location='my_bookings.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal booking: " . mysqli_error($koneksi) . "');
        window.location='dashboard.php';
    </script>";
}
?>
