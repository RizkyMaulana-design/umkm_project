<?php
session_start();
// BUTUH DATABASE JUGA UNTUK NAVBAR
include 'config/database.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tentang - KYYN Luxury</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <nav class="navbar">
        <div class="brand"><i class="fas fa-crown"></i> KYYN.Store</div>

        <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="koleksi.php">Koleksi</a>
            <a href="tentang.php" class="active">Tentang</a> <?php if (isset($_SESSION['user'])): ?>
                <?php
                $stmtNav = $pdo->prepare("SELECT avatar FROM users WHERE username = ?");
                $stmtNav->execute([$_SESSION['user']]);
                $currentUser = $stmtNav->fetch();

                $avatarImg = ($currentUser && $currentUser['avatar'])
                    ? "assets/images/" . $currentUser['avatar']
                    : "https://ui-avatars.com/api/?name=" . $_SESSION['user'] . "&background=D4AF37&color=000";
                ?>
                <a href="profil.php" class="nav-profile"
                    style="display:flex; align-items:center; gap:10px; padding:5px 10px; border:1px solid rgba(255,255,255,0.1); border-radius:30px;">
                    <img src="<?= $avatarImg ?>"
                        style="width:35px; height:35px; border-radius:50%; object-fit:cover; border:2px solid #D4AF37;">
                    <span style="font-size:0.9rem; color:#fff;"><?= htmlspecialchars($_SESSION['user']) ?></span>
                </a>
                <a href="logout.php" style="color:#ff6b6b; margin-left:5px;" title="Logout"><i
                        class="fas fa-sign-out-alt"></i></a>

            <?php else: ?>
                <a href="login.php" class="btn-glow" style="padding:5px 20px; font-size:0.8rem;">LOGIN</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="page-container" style="display:flex; flex-direction:column; justify-content:center; min-height:80vh;">
        <h2 class="text-shine" style="font-size:3rem;">Why Choose Us?</h2>
        <p style="color:#aaa; max-width:600px; margin:0 auto;">Kami berdedikasi untuk memberikan pengalaman belanja
            terbaik dengan standar kualitas yang tak tertandingi.</p>

        <div class="features">
            <div class="feature-box">
                <i class="fas fa-gem fa-3x" style="color:var(--gold); margin-bottom:1rem;"></i>
                <h3>Kualitas Premium</h3>
                <p style="color:#aaa;">Jaminan keaslian dan kualitas bahan terbaik.</p>
            </div>
            <div class="feature-box">
                <i class="fas fa-shipping-fast fa-3x" style="color:var(--gold); margin-bottom:1rem;"></i>
                <h3>Pengiriman Cepat</h3>
                <p style="color:#aaa;">Layanan prioritas ke seluruh Indonesia.</p>
            </div>
            <div class="feature-box">
                <i class="fas fa-shield-alt fa-3x" style="color:var(--gold); margin-bottom:1rem;"></i>
                <h3>Transaksi Aman</h3>
                <p style="color:#aaa;">Garansi uang kembali 100%.</p>
            </div>
        </div>
    </div>
</body>

</html>