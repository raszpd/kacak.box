<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

$pk = 'id';
$q = @mysqli_query($koneksi, "SHOW COLUMNS FROM hotel");
if($q){
    while($f = mysqli_fetch_assoc($q)){
        if($f['Key'] == 'PRI'){ $pk = $f['Field']; break; }
    }
}

$favs = @mysqli_query($koneksi, "
    SELECT h.*, f.id as fav_id
    FROM favorites f
    JOIN hotel h ON f.hotel_id = h.$pk
    WHERE f.username = '{$_SESSION['username']}'
    ORDER BY f.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorites - Bobobox</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-header{
            background:linear-gradient(135deg,#0d8c84,#065b57);
            color:#fff;
            padding:20px;
            display:flex;
            align-items:center;
            gap:15px;
        }
        .page-header a{
            color:#fff;
            text-decoration:none;
            width:38px;
            height:38px;
            border-radius:50%;
            background:rgba(255,255,255,.15);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:16px;
            transition:.3s;
        }
        .page-header a:hover{background:rgba(255,255,255,.3);}
        .page-header h1{font-size:20px;}
        .fav-list{
            padding:20px;
            display:grid;
            gap:16px;
        }
        .empty{
            text-align:center;
            padding:60px 20px;
            color:#999;
        }
        .empty i{font-size:48px;margin-bottom:15px;color:#ddd;}
    </style>
</head>
<body>

<div class="container" style="padding-bottom:0;">
    <div class="page-header">
        <a href="dashboard.php"><i class="fa-solid fa-arrow-left"></i></a>
        <h1>Favorites</h1>
    </div>

    <?php if(mysqli_num_rows($favs) > 0): ?>
    <div class="fav-list">
        <?php while($h = mysqli_fetch_assoc($favs)):
            $hid = isset($h['id']) ? $h['id'] : (isset($h[$pk]) ? $h[$pk] : reset($h));
        ?>
        <a href="detail.php?id=<?= $hid; ?>" style="text-decoration:none;">
            <div class="hotel-card" style="margin:0;">
                <div class="favorite" style="background:#ff4757;color:#fff;" onclick="event.preventDefault(); window.location='proses_favorite.php?hotel_id=<?= $hid; ?>'">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <img src="<?= $h['gambar']; ?>">
                <div class="hotel-content">
                    <h3><?= $h['nama']; ?></h3>
                    <p><?= $h['lokasi']; ?></p>
                    <div class="rating"><i class="fa-solid fa-star"></i> <?= $h['rating']; ?></div>
                    <h4>Rp <?= number_format($h['harga']); ?>/malam</h4>
                </div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="empty">
        <i class="fa-regular fa-heart"></i>
        <p>Belum ada favorit.</p>
        <a href="dashboard.php" style="display:inline-block;margin-top:15px;padding:12px 24px;background:#0d8c84;color:#fff;border-radius:12px;text-decoration:none;">Jelajahi Hotel</a>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
