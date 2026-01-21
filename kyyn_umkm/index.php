<?php
session_start();
// KITA BUTUH DATABASE UNTUK CEK FOTO PROFIL DI NAVBAR
include 'config/database.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Beranda - KYYN Luxury</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <nav class="navbar">
        <div class="brand">
            <i class="fas fa-crown"></i> KYYN.<span style="font-size:1rem; color:#fff;">Store</span>
        </div>

        <div class="nav-links">
            <a href="index.php" class="active">Beranda</a>
            <a href="koleksi.php">Koleksi</a>
            <a href="tentang.php">Tentang</a>

            <?php if (isset($_SESSION['user']) && !empty($_SESSION['user'])): ?>

                <a href="profil.php" class="nav-profile"
                    style="display:flex; align-items:center; gap:10px; padding:5px 15px; background:rgba(255,255,255,0.1); border-radius:30px;">
                    <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['user'] ?>&background=D4AF37&color=000"
                        style="width:35px; height:35px; border-radius:50%; border:2px solid #D4AF37;">

                    <span style="color:#fff; font-weight:bold;"><?= htmlspecialchars($_SESSION['user']) ?></span>
                </a>

                <a href="logout.php" style="color:#ff6b6b; margin-left:10px; font-size:1.2rem;" title="Keluar">
                    <i class="fas fa-sign-out-alt"></i>
                </a>

            <?php else: ?>

                <a href="login.php" class="btn-glow"
                    style="padding:8px 25px; border-width:1px; font-size:0.8rem; box-shadow:none;">LOGIN</a>

            <?php endif; ?>
        </div>
    </nav>

    <header class="hero">
        <div class="glass-box">
            <h1>Excellence in<br>Every Detail</h1>
            <p>Selamat datang di KYYN UMKM. <br>Kemewahan dan kualitas terbaik hanya untuk Anda.</p>
            <a href="koleksi.php" class="btn-glow">Lihat Katalog <i class="fas fa-arrow-right"></i></a>
        </div>
    </header>
</body>

</html>