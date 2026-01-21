<?php
session_start();
include 'config/database.php';

// Logika Pencarian Produk
$keyword = isset($_GET['cari']) ? $_GET['cari'] : "";
if ($keyword) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$keyword%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
}
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Koleksi - KYYN Luxury</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-3"></div>

    <nav class="navbar">
        <div class="brand"><i class="fas fa-crown"></i> KYYN.Store</div>

        <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="koleksi.php" class="active">Koleksi</a> <a href="tentang.php">Tentang</a>

            <?php if (isset($_SESSION['user'])): ?>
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

    <div class="page-container">
        <h2 class="text-shine" style="font-size:3rem; margin-bottom:10px;">Exclusive Collection</h2>
        <p style="color:#aaa;">Temukan produk impian Anda di sini.</p>

        <div class="search-wrapper">
            <form class="search-box" method="GET">
                <input type="text" name="cari" class="search-input" placeholder="Cari produk..."
                    value="<?= htmlspecialchars($keyword) ?>">
                <button class="search-btn"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <div class="product-grid">
            <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <div class="product-img-box">
                            <?php $img = "assets/images/" . $p['image']; ?>
                        <img
                            src="<?= (file_exists($img) && !empty($p['image'])) ? $img : 'https://source.unsplash.com/random/400x400/?luxury' ?>">
                    </div>
                    <div class="product-info">
                        <h3 style="color:#fff; margin-bottom:5px;"><?= htmlspecialchars($p['name']) ?></h3>
                        <p style="color:var(--gold); font-weight:bold;">Rp <?= number_format($p['price']) ?></p>
                        <button class="btn-gold" style="margin-top:10px;">Beli Sekarang</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>