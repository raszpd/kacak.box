<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}

// Filter
$lokasi = isset($_GET['lokasi']) ? $_GET['lokasi'] : '';
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

$where = [];
if($lokasi) $where[] = "lokasi LIKE '%" . mysqli_real_escape_string($koneksi, $lokasi) . "%'";
if($cari) $where[] = "nama LIKE '%" . mysqli_real_escape_string($koneksi, $cari) . "%'";

$sql = "SELECT * FROM hotel";
if($where) $sql .= " WHERE " . implode(" AND ", $where);
$hotel = mysqli_query($koneksi, $sql);

// Ambil daftar favorit user (tabel opsional)
$fav_set = [];
$cek_fav = @mysqli_query($koneksi, "SHOW TABLES LIKE 'favorites'");
if($cek_fav && mysqli_num_rows($cek_fav) > 0){
    $q_fav = @mysqli_query($koneksi, "SELECT hotel_id FROM favorites WHERE username='{$_SESSION['username']}'");
    if($q_fav){
        while($f = mysqli_fetch_assoc($q_fav)){
            $fav_set[] = $f['hotel_id'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bobobox</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .menu-item a{text-decoration:none;color:inherit;display:block;}
        .banner-content a{text-decoration:none;color:inherit;}
        .hotel-card-link{text-decoration:none;color:inherit;display:block;}
        .nav-item a{text-decoration:none;color:inherit;display:flex;flex-direction:column;align-items:center;}
    </style>
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <header class="header">

        <div class="header-top">

            <div class="profile">

                <div class="avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div class="text">
                    <h3>Hi, <?= $_SESSION['nama']; ?></h3>
                    <p>Any destination to explore?</p>
                </div>

            </div>

          <div class="header-icon">

    <a href="favorites.php" style="text-decoration:none;color:inherit;">
        <button type="button"><i class="fa-regular fa-heart"></i></button>
    </a>

    <button type="button" onclick="alert('Fitur foto belum tersedia.')"><i class="fa-regular fa-camera"></i></button>

    <a href="logout.php" class="logout-btn">
        <i class="fa-solid fa-right-from-bracket"></i>
        Logout
    </a>

</div>

        </div>

    </header>


    <!-- CARD POINT -->
    <section class="point-card">

        <div class="point-item">

            <div class="icon icon-gold">
                <i class="fa-solid fa-coins"></i>
            </div>

            <div>
                <h4>Bobopoints</h4>
                <span>0</span>
            </div>

        </div>

        <div class="divider"></div>

        <div class="point-item">

            <div class="icon icon-gold">
                <i class="fa-solid fa-ticket"></i>
            </div>

            <div>
                <h4>Voucher</h4>
                <span>0 Available</span>
            </div>

        </div>

    </section>


    <!-- MENU -->
    <section class="menu">

        <div class="menu-item">
            <a href="?cari=Bobopod">
                <div class="menu-icon"><i class="fa-solid fa-bed"></i></div>
                <p>Bobopod</p>
            </a>
        </div>

        <div class="menu-item">
            <a href="?cari=Bobocabin">
                <div class="menu-icon"><i class="fa-solid fa-tree"></i></div>
                <p>Bobocabin</p>
            </a>
        </div>

        <div class="menu-item">
            <a href="?cari=Boboliving">
                <div class="menu-icon"><i class="fa-solid fa-house"></i></div>
                <p>Boboliving</p>
            </a>
        </div>

        <div class="menu-item">
            <a href="?cari=CRIB">
                <div class="menu-icon"><i class="fa-solid fa-cube"></i></div>
                <p>CRIB</p>
            </a>
        </div>

        <div class="menu-item">
            <a href="?cari=Boboplay">
                <div class="menu-icon"><i class="fa-solid fa-gamepad"></i></div>
                <p>Boboplay</p>
            </a>
        </div>

    </section>


    <!-- BANNER -->
    <section class="banner">

        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=1200">

        <div class="banner-content">

            <h2>Quick Getaways,<br>Better Rates</h2>

            <p>Enjoy 15% selected locations</p>

            <a href="?lokasi=Bali"><button>PODGETAWAY</button></a>

        </div>

    </section>


    <!-- TITLE -->
    <section class="title" style="display:flex;justify-content:space-between;align-items:center;">

        <div>
            <h2>Reaching Every Corner of Indonesia</h2>
            <p>Explore our branches spread throughout Indonesia.</p>
        </div>

        <?php if($lokasi || $cari): ?>
        <a href="dashboard.php" style="color:#0d8c84;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;">Reset <i class="fa-solid fa-xmark"></i></a>
        <?php endif; ?>

    </section>


    <!-- CATEGORY -->
    <section class="category">

        <a href="dashboard.php" style="text-decoration:none;"><button class="<?= !$lokasi ? 'active' : ''; ?>">All</button></a>
        <a href="?lokasi=Bali" style="text-decoration:none;"><button class="<?= $lokasi=='Bali' ? 'active' : ''; ?>">Bali</button></a>
        <a href="?lokasi=Banten" style="text-decoration:none;"><button class="<?= $lokasi=='Banten' ? 'active' : ''; ?>">Banten</button></a>
        <a href="?lokasi=Jakarta" style="text-decoration:none;"><button class="<?= $lokasi=='Jakarta' ? 'active' : ''; ?>">Jakarta</button></a>
        <a href="?lokasi=Bandung" style="text-decoration:none;"><button class="<?= $lokasi=='Bandung' ? 'active' : ''; ?>">Bandung</button></a>

    </section>


    <!-- HOTEL LIST -->
    <section class="hotel-list">

        <?php if(mysqli_num_rows($hotel) > 0): ?>

        <?php while($h = mysqli_fetch_assoc($hotel)):
            $hid = isset($h['id']) ? $h['id'] : reset($h);
            $is_fav = in_array($hid, $fav_set);
        ?>

        <a href="detail.php?id=<?= urlencode($hid); ?>" class="hotel-card-link">

        <div class="hotel-card">

            <form action="proses_favorite.php" method="POST" class="favorite" style="position:absolute;top:15px;right:15px;z-index:3;background:transparent;width:auto;height:auto;border-radius:0;box-shadow:none;padding:0;" onclick="event.stopPropagation();">
                <input type="hidden" name="hotel_id" value="<?= htmlspecialchars($hid); ?>">
                <button type="submit" style="width:40px;height:40px;border-radius:50%;border:none;background:rgba(255,255,255,.92);display:flex;align-items:center;justify-content:center;font-size:18px;cursor:pointer;color:<?= $is_fav ? '#ff4757' : '#999'; ?>;box-shadow:0 3px 10px rgba(0,0,0,.1);transition:.3s;">
                    <i class="<?= $is_fav ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                </button>
            </form>

            <img src="<?= $h['gambar']; ?>">

            <div class="hotel-content">

                <h3><?= $h['nama']; ?></h3>

                <p><?= $h['lokasi']; ?></p>

                <div class="rating">
                    <i class="fa-solid fa-star" style="color:#f39c12;"></i> <?= $h['rating']; ?>
                </div>

                <h4>
                    Rp <?= number_format($h['harga']); ?>/malam
                </h4>

            </div>

        </div>

        </a>

        <?php endwhile; ?>

        <?php else: ?>
        <div style="text-align:center;padding:40px 20px;color:#999;">
            <i class="fa-regular fa-building" style="font-size:48px;margin-bottom:15px;color:#ddd;display:block;"></i>
            Tidak ada hotel ditemukan.
        </div>
        <?php endif; ?>

    </section>


    <!-- BOTTOM NAVIGATION -->

    <nav class="bottom-nav">

        <a href="dashboard.php" style="text-decoration:none;color:inherit;">
            <div class="nav-item active">
                <span><i class="fa-solid fa-house"></i></span>
                <p>Home</p>
            </div>
        </a>

        <a href="my_bookings.php" style="text-decoration:none;color:inherit;">
            <div class="nav-item">
                <span><i class="fa-regular fa-calendar"></i></span>
                <p>Stays</p>
            </div>
        </a>

        <a href="profile.php" style="text-decoration:none;color:inherit;">
            <div class="nav-item">
                <span><i class="fa-regular fa-user"></i></span>
                <p>Profile</p>
            </div>
        </a>

    </nav>

</div>

</body>
</html>
