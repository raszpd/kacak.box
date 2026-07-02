<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$hotel = @mysqli_query($koneksi, "SELECT * FROM hotel WHERE id='$id'");
if(!$hotel || mysqli_num_rows($hotel) == 0){
    // fallback: cari di semua kolom
    $cols = mysqli_query($koneksi, "SHOW COLUMNS FROM hotel");
    while($c = mysqli_fetch_assoc($cols)){
        if($c['Key'] == 'PRI'){
            $pk = $c['Field'];
            $hotel = mysqli_query($koneksi, "SELECT * FROM hotel WHERE $pk='$id'");
            break;
        }
    }
}
if(!$hotel || mysqli_num_rows($hotel) == 0){
    header("Location:dashboard.php");
    exit;
}
$h = mysqli_fetch_assoc($hotel);
if(mysqli_num_rows($hotel) == 0){
    header("Location:dashboard.php");
    exit;
}
$h = mysqli_fetch_assoc($hotel);

// Cek favorit
$is_fav = false;
$cek_tabel = mysqli_query($koneksi, "SHOW TABLES LIKE 'favorites'");
if(mysqli_num_rows($cek_tabel) > 0){
    $fav = mysqli_query($koneksi, "SELECT id FROM favorites WHERE username='{$_SESSION['username']}' AND hotel_id='$id'");
    $is_fav = mysqli_num_rows($fav) > 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $h['nama']; ?> - Bobobox</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-header{
            position:relative;
            height:300px;
            overflow:hidden;
        }
        .detail-header img{
            width:100%;
            height:100%;
            object-fit:cover;
        }
        .detail-header .back{
            position:absolute;
            top:20px;
            left:20px;
            z-index:2;
            width:40px;
            height:40px;
            border-radius:50%;
            background:rgba(255,255,255,.9);
            display:flex;
            align-items:center;
            justify-content:center;
            color:#333;
            text-decoration:none;
            font-size:18px;
            transition:.3s;
        }
        .detail-header .back:hover{
            background:#fff;
            transform:scale(1.05);
        }
        .detail-body{
            padding:25px 20px;
        }
        .detail-body h1{
            font-size:28px;
            color:#222;
            margin-bottom:6px;
        }
        .detail-body .lokasi{
            color:#777;
            font-size:15px;
            margin-bottom:12px;
        }
        .detail-body .lokasi i{
            margin-right:6px;
            color:#0d8c84;
        }
        .detail-body .rating{
            display:inline-flex;
            align-items:center;
            gap:6px;
            background:#fff8e1;
            color:#f39c12;
            padding:6px 14px;
            border-radius:20px;
            font-size:14px;
            margin-bottom:20px;
        }
        .detail-body .harga{
            font-size:32px;
            color:#0d8c84;
            font-weight:700;
            margin-bottom:6px;
        }
        .detail-body .harga small{
            font-size:16px;
            font-weight:400;
            color:#777;
        }
        .detail-divider{
            height:1px;
            background:#eee;
            margin:20px 0;
        }
        .detail-body h2{
            font-size:20px;
            color:#222;
            margin-bottom:15px;
        }
        .form-booking{
            display:flex;
            flex-direction:column;
            gap:16px;
        }
        .form-row{
            display:flex;
            gap:12px;
        }
        .form-row .form-group{
            flex:1;
        }
        .form-group label{
            display:block;
            font-size:13px;
            font-weight:600;
            color:#555;
            margin-bottom:6px;
        }
        .form-group input, .form-group select{
            width:100%;
            padding:12px 14px;
            border:2px solid #e0e0e0;
            border-radius:12px;
            font-size:15px;
            outline:none;
            transition:.3s;
            background:#fafafa;
        }
        .form-group input:focus, .form-group select:focus{
            border-color:#0d8c84;
            background:#fff;
        }
        .btn-booking{
            width:100%;
            padding:16px;
            border:none;
            border-radius:14px;
            background:linear-gradient(135deg,#0d8c84,#0a7a73);
            color:#fff;
            font-size:18px;
            font-weight:600;
            cursor:pointer;
            transition:.3s;
            margin-top:5px;
        }
        .btn-booking:hover{
            transform:translateY(-2px);
            box-shadow:0 10px 25px rgba(13,140,132,.3);
        }
        .total-display{
            background:#f3fefc;
            border:2px solid #d4f0ed;
            border-radius:12px;
            padding:16px;
            text-align:center;
            margin-top:5px;
        }
        .total-display span{
            font-size:13px;
            color:#666;
        }
        .total-display strong{
            font-size:24px;
            color:#0d8c84;
            display:block;
            margin-top:4px;
        }
        .fav-btn{
            position:absolute;
            top:20px;
            right:20px;
            z-index:2;
            width:42px;
            height:42px;
            border-radius:50%;
            background:rgba(255,255,255,.9);
            border:none;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
            cursor:pointer;
            transition:.3s;
            color:<?= $is_fav ? '#ff4757' : '#999'; ?>;
        }
        .fav-btn:hover{
            transform:scale(1.1);
            background:#fff;
        }
        @media(max-width:480px){
            .detail-header{height:240px;}
            .detail-body{padding:20px 16px;}
            .detail-body h1{font-size:24px;}
            .form-row{flex-direction:column;}
        }
    </style>
</head>
<body>

<div class="container" style="padding-bottom:0;">

    <div class="detail-header">
        <a href="dashboard.php" class="back"><i class="fa-solid fa-arrow-left"></i></a>
        <form action="proses_favorite.php" method="POST" style="position:absolute;top:20px;right:20px;z-index:2;">
            <input type="hidden" name="hotel_id" value="<?= $id; ?>">
            <button type="submit" class="fav-btn" style="position:static;border-radius:50%;width:42px;height:42px;">
                <i class="<?= $is_fav ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
            </button>
        </form>
        <img src="<?= $h['gambar']; ?>" alt="<?= $h['nama']; ?>">
    </div>

    <div class="detail-body">
        <h1><?= $h['nama']; ?></h1>
        <p class="lokasi"><i class="fa-solid fa-location-dot"></i> <?= $h['lokasi']; ?></p>
        <div class="rating"><i class="fa-solid fa-star"></i> <?= $h['rating']; ?></div>
        <div class="harga">Rp <?= number_format($h['harga']); ?> <small>/ malam</small></div>

        <div class="detail-divider"></div>

        <h2>Booking</h2>
        <form action="proses_booking.php" method="POST" class="form-booking">
            <input type="hidden" name="hotel_id" value="<?= $id; ?>">
            <input type="hidden" name="harga" value="<?= $h['harga']; ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Check-in</label>
                    <input type="date" name="check_in" required onchange="hitungTotal()">
                </div>
                <div class="form-group">
                    <label>Check-out</label>
                    <input type="date" name="check_out" required onchange="hitungTotal()">
                </div>
            </div>

            <div class="form-group">
                <label>Tamu</label>
                <select name="guests">
                    <?php for($i=1;$i<=5;$i++): ?>
                    <option value="<?= $i; ?>"><?= $i; ?> <?= $i > 1 ? 'Tamu' : 'Tamu'; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="total-display">
                <span>Total</span>
                <strong id="totalText">Rp 0</strong>
            </div>

            <button type="submit" class="btn-booking">Pesan Sekarang <i class="fa-solid fa-arrow-right"></i></button>
        </form>
    </div>

</div>

<script>
const harga = <?= $h['harga']; ?>;
function hitungTotal(){
    const ci = document.querySelector('input[name="check_in"]').value;
    const co = document.querySelector('input[name="check_out"]').value;
    if(ci && co){
        const d1 = new Date(ci), d2 = new Date(co);
        const diff = Math.max(0, Math.ceil((d2 - d1) / (1000*60*60*24)));
        const total = diff * harga;
        document.getElementById('totalText').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }
}
</script>

</body>
</html>
