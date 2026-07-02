<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

$hotel_id = mysqli_real_escape_string($koneksi, $_POST['hotel_id']);
$username = $_SESSION['username'];

$cek = mysqli_query($koneksi, "SELECT id FROM favorites WHERE username='$username' AND hotel_id='$hotel_id'");

if(mysqli_num_rows($cek) > 0){
    mysqli_query($koneksi, "DELETE FROM favorites WHERE username='$username' AND hotel_id='$hotel_id'");
} else {
    mysqli_query($koneksi, "INSERT INTO favorites (username, hotel_id) VALUES ('$username', '$hotel_id')");
}

header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'dashboard.php'));
exit;
?>
