<?php
session_start();

// 1. Cek Login Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// 2. Koneksi Database
include '../config/database.php';

// 3. Logika Statistik (Menggunakan Try-Catch agar tidak error jika tabel kosong)
try {
    $countProd = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $countUser = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    // Ambil data produk terbaru untuk ditampilkan di tabel
    $products = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 5")->fetchAll();
} catch (Exception $e) {
    $countProd = 0;
    $countUser = 0;
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KYYN Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-crown"></i> KYYN.<span style="font-size:1rem; color:#fff;">Admin</span>
        </div>

        <div class="menu">
            <a href="index.php" class="menu-item active">
                <i class="fas fa-th-large" style="width:25px;"></i> Dashboard
            </a>
            <a href="produk.php" class="menu-item">
                <i class="fas fa-box-open" style="width:25px;"></i> Produk
            </a>
            <a href="pesanan.php" class="menu-item">
                <i class="fas fa-shopping-cart" style="width:25px;"></i> Pesanan
                <span style="font-size:0.7rem; background:red; padding:2px 6px; border-radius:50%;">New</span>
            </a>
            <a href="pelanggan.php" class="menu-item">
                <i class="fas fa-users" style="width:25px;"></i> Pelanggan
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-cog" style="width:25px;"></i> Pengaturan
            </a>

            <a href="../logout.php" class="menu-item"
                style="margin-top: 5rem; color: #ff6b6b; border: 1px solid rgba(255,107,107,0.3);">
                <i class="fas fa-sign-out-alt" style="width:25px;"></i> Logout
            </a>
        </div>
    </div>

    <div class="main-content">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 2rem;">
            <div>
                <h2 style="font-family:'Playfair Display'; color:var(--gold);">Dashboard Overview</h2>
                <p style="color:#aaa;">Laporan perkembangan toko hari ini.</p>
            </div>

            <div class="profile" style="display:flex; align-items:center; gap:15px;">
                <div style="text-align:right;">
                    <span style="display:block; font-weight:bold; color:#fff;">Rizky Maulana</span>
                    <span style="font-size:0.8rem; color:var(--gold);">Super Admin</span>
                </div>
                <div
                    style="width:50px; height:50px; border-radius:50%; border:2px solid var(--gold); overflow:hidden; box-shadow: 0 0 10px rgba(212, 175, 55, 0.5);">
                    <img src="../assets/images/admin.jpg" alt="Profile"
                        style="width:100%; height:100%; object-fit:cover;"
                        onerror="this.src='https://ui-avatars.com/api/?name=Rizky+Maulana&background=D4AF37&color=000'">
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>
                        <?= $countProd; ?>
                    </h3>
                    <p>Total Produk</p>
                </div>
                <div class="stat-icon"><i class="fas fa-box"></i></div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>
                        <?= $countUser; ?>
                    </h3>
                    <p>Total User</p>
                </div>
                <div class="stat-icon"><i class="fas fa-users"></i></div>
            </div>

            <div class="stat-card" style="border-color: var(--gold);">
                <div class="stat-info">
                    <h3>Rp 15M</h3>
                    <p>Pendapatan</p>
                </div>
                <div class="stat-icon"><i class="fas fa-wallet" style="color:var(--gold);"></i></div>
            </div>
        </div>

        <div class="table-container">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                <h3><i class="fas fa-list"></i> Daftar Produk Aktif</h3>
                <a href="tambah.php" class="btn-gold"><i class="fas fa-plus"></i> Tambah Barang</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <?php $imgCheck = "../assets/images/" . $p['image']; ?>
                                    <img src="<?= (file_exists($imgCheck) && !empty($p['image'])) ? $imgCheck : 'https://via.placeholder.com/60?text=No+Img' ?>"
                                        class="product-img" alt="Produk">
                                </td>
                                <td style="font-weight:600; font-size:1.1rem;">
                                    <?= htmlspecialchars($p['name']); ?>
                                </td>
                                <td style="color:var(--gold);">Rp
                                    <?= number_format($p['price']); ?>
                                </td>
                                <td><span
                                        style="background:rgba(0,255,0,0.1); color:#4ade80; padding:5px 10px; border-radius:5px; font-size:0.8rem;">Ready
                                        Stock</span></td>
                                <td>
                                    <a href="edit.php?id=<?= $p['id']; ?>" class="btn-del"
                                        style="background:#3b82f6; color:#fff; margin-right:5px;" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <a href="hapus.php?id=<?= $p['id']; ?>" class="btn-del"
                                        onclick="return confirm('Yakin hapus permanen?');" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; color:#aaa;">Belum ada produk. Silakan tambah barang.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>