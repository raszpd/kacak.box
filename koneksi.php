<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "bobobox"
);

if(!$koneksi){
    die("Koneksi Database Gagal");
}

?>