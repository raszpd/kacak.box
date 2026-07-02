<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bobobox Login</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="login.css">

</head>

<body>

<div class="container">

    <!-- ================= LEFT ================= -->

    <div class="left">

        <div class="wifi">

            🛖

        </div>

        <h1>

            Welcome to <br>

            <span>Bobobox</span>

        </h1>

        <p>

            Enjoy your stay with Bobobox Indonesia.
            Experience smart cabin, comfortable sleep,
            and unforgettable nature.

        </p>

        <div class="tab" id="tabContainer">

            <button class="active" onclick="switchTab('member')">

                Member

            </button>

            <button onclick="switchTab('voucher')">

                Voucher

            </button>

        </div>

        <small id="tabLabel">

            Please login using your account.

        </small>

        <form id="loginForm" action="proses_login.php" method="POST">

            <div class="form-group">

                <label>

                    Username

                </label>

                <input
                    type="text"
                    name="username"
                    placeholder="Enter username"
                    required>

            </div>

            <div class="form-group">

                <label>

                    Password

                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    required>

            </div>

            <button class="login-btn" type="submit">

                Login →

            </button>

        </form>

        <form id="voucherForm" action="proses_login.php" method="POST" style="display:none;">

            <div class="form-group">

                <label>

                    Voucher Code

                </label>

                <input
                    type="text"
                    name="voucher"
                    placeholder="Enter voucher code"
                    required>

            </div>

            <button class="login-btn" type="submit">

                Redeem →

            </button>

        </form>

        <script>
        function switchTab(tab){
            document.querySelectorAll('.tab button').forEach(b => b.classList.remove('active'));
            document.querySelector(`.tab button[onclick*="${tab}"]`).classList.add('active');
            document.getElementById('loginForm').style.display = tab === 'member' ? '' : 'none';
            document.getElementById('voucherForm').style.display = tab === 'voucher' ? '' : 'none';
            document.getElementById('tabLabel').textContent = tab === 'member'
                ? 'Please login using your account.'
                : 'Enter your voucher code to redeem.';
        }
        </script>

    </div>

    <!-- ================= RIGHT ================= -->

    <div class="right">

        <nav>

            <a class="active" href="#">

                Login

            </a>

            <a href="#" onclick="alert('Lihat paket kami di dashboard setelah login.');return false;">

                Package

            </a>

            <a href="#" onclick="alert('Hubungi kami: support@bobobox.com');return false;">

                Contact

            </a>

            <a href="#" onclick="alert('Bobobox — Smart Cabin Indonesia');return false;">

                About

            </a>

        </nav>

        <div class="logo">

            <h2>

                Bobobox

            </h2>

            <span>

                HOTEL

            </span>

        </div>

        <img
        src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1400"
        alt="hotel">

        <div class="dots">

            <span class="active"></span>

            <span></span>

            <span></span>

            <span></span>

        </div>

    </div>

</div>

</body>
</html>