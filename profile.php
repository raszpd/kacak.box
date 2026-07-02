<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Bobobox</title>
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
        .profile-card{
            margin:30px 20px;
            text-align:center;
            padding:30px;
            background:#fff;
            border-radius:20px;
            box-shadow:0 4px 15px rgba(0,0,0,.06);
        }
        .profile-card .big-avatar{
            width:80px;
            height:80px;
            border-radius:50%;
            background:linear-gradient(135deg,#eef7f6,#d4f0ed);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:36px;
            color:#0d8c84;
            margin:0 auto 15px;
        }
        .profile-card h2{
            font-size:22px;
            color:#222;
            margin-bottom:4px;
        }
        .profile-card p{
            color:#888;
            font-size:14px;
        }
        .menu-list{
            margin:0 20px 30px;
            display:flex;
            flex-direction:column;
            gap:12px;
        }
        .menu-list a{
            display:flex;
            align-items:center;
            gap:14px;
            padding:16px 18px;
            background:#fff;
            border-radius:14px;
            text-decoration:none;
            color:#333;
            font-size:15px;
            font-weight:500;
            box-shadow:0 2px 8px rgba(0,0,0,.04);
            border:1px solid #f0f0f0;
            transition:.3s;
        }
        .menu-list a:hover{
            border-color:#0d8c84;
            transform:translateX(4px);
        }
        .menu-list a i:first-child{
            width:40px;
            height:40px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:18px;
            background:#eef7f6;
            color:#0d8c84;
        }
        .menu-list a .arrow{
            margin-left:auto;
            color:#ccc;
        }
        .menu-list a.logout-link i:first-child{
            background:#ffe8e8;
            color:#e74c3c;
        }
        .menu-list a.logout-link{
            color:#e74c3c;
        }
    </style>
</head>
<body>

<div class="container" style="padding-bottom:0;">
    <div class="page-header">
        <a href="dashboard.php"><i class="fa-solid fa-arrow-left"></i></a>
        <h1>Profile</h1>
    </div>

    <div class="profile-card">
        <div class="big-avatar"><i class="fa-solid fa-user"></i></div>
        <h2><?= $_SESSION['nama']; ?></h2>
        <p>@<?= $_SESSION['username']; ?></p>
    </div>

    <div class="menu-list">
        <a href="my_bookings.php">
            <i class="fa-solid fa-calendar-check"></i>
            My Bookings
            <i class="fa-solid fa-chevron-right arrow"></i>
        </a>
        <a href="favorites.php">
            <i class="fa-solid fa-heart"></i>
            Favorites
            <i class="fa-solid fa-chevron-right arrow"></i>
        </a>
        <a href="logout.php" class="logout-link">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
            <i class="fa-solid fa-chevron-right arrow"></i>
        </a>
    </div>
</div>

</body>
</html>
