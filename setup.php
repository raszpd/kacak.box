<?php
include "koneksi.php";

$q1 = "CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    hotel_id VARCHAR(100) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests INT DEFAULT 1,
    total_price INT NOT NULL,
    status ENUM('pending','confirmed','cancelled') DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$q2 = "CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    hotel_id VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (username, hotel_id)
)";

$ok = true;
foreach([$q1, $q2] as $q){
    if(!mysqli_query($koneksi, $q)){
        echo "Error: " . mysqli_error($koneksi) . "<br>";
        $ok = false;
    }
}

if($ok){
    echo "Setup berhasil!";
    echo "<br><a href='index.php'>Kembali</a>";
}
?>
