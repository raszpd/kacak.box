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

$bookings = @mysqli_query($koneksi, "
    SELECT b.*, h.nama, h.lokasi, h.gambar, h.harga
    FROM bookings b
    JOIN hotel h ON b.hotel_id = h.$pk
    WHERE b.username = '{$_SESSION['username']}'
    ORDER BY b.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Bobobox</title>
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
            position:relative;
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
        .booking-list{
            padding:20px;
            display:flex;
            flex-direction:column;
            gap:16px;
        }
        .booking-card{
            background:#fff;
            border-radius:16px;
            overflow:hidden;
            box-shadow:0 4px 15px rgba(0,0,0,.06);
            display:flex;
            gap:14px;
            padding:14px;
            border:1px solid #f0f0f0;
        }
        .booking-card img{
            width:100px;
            height:100px;
            border-radius:12px;
            object-fit:cover;
            flex-shrink:0;
        }
        .booking-info{flex:1;}
        .booking-info h3{
            font-size:17px;
            color:#222;
            margin-bottom:4px;
        }
        .booking-info .loc{
            font-size:13px;
            color:#888;
            margin-bottom:8px;
        }
        .booking-info .loc i{margin-right:4px;color:#0d8c84;}
        .booking-info .date{
            font-size:13px;
            color:#666;
        }
        .booking-info .date i{
            margin-right:4px;
            color:#0d8c84;
        }
        .booking-info .total{
            font-size:18px;
            font-weight:700;
            color:#0d8c84;
            margin-top:6px;
        }
        .status{
            display:inline-block;
            padding:4px 12px;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
            margin-top:8px;
        }
        .status.confirmed{
            background:#e8f8f0;
            color:#0d8c84;
        }
        .status.cancelled{
            background:#ffe8e8;
            color:#e74c3c;
        }
        .status.pending{
            background:#fff8e1;
            color:#f39c12;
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
        <h1>My Bookings</h1>
    </div>

    <?php if(mysqli_num_rows($bookings) > 0): ?>
    <div class="booking-list">
        <?php while($b = mysqli_fetch_assoc($bookings)): ?>
        <div class="booking-card">
            <img src="<?= $b['gambar']; ?>">
            <div class="booking-info">
                <h3><?= $b['nama']; ?></h3>
                <p class="loc"><i class="fa-solid fa-location-dot"></i><?= $b['lokasi']; ?></p>
                <p class="date"><i class="fa-regular fa-calendar"></i> <?= date('d M Y', strtotime($b['check_in'])); ?> - <?= date('d M Y', strtotime($b['check_out'])); ?></p>
                <p class="date"><i class="fa-solid fa-user"></i> <?= $b['guests']; ?> tamu</p>
                <div class="total">Rp <?= number_format($b['total_price']); ?></div>
                <span class="status <?= $b['status']; ?>"><?= ucfirst($b['status']); ?></span>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="empty">
        <i class="fa-regular fa-calendar-xmark"></i>
        <p>Belum ada booking.</p>
        <a href="dashboard.php" style="display:inline-block;margin-top:15px;padding:12px 24px;background:#0d8c84;color:#fff;border-radius:12px;text-decoration:none;">Cari Hotel</a>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
