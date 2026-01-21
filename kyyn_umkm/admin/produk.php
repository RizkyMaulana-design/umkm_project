<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/database.php';
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Kelola Produk - KYYN</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="sidebar">
        <div class="brand"><i class="fas fa-crown"></i> KYYN.<span style="font-size:1rem;">Admin</span></div>
        <div class="menu">
            <a href="index.php" class="menu-item"><i class="fas fa-th-large" style="width:25px;"></i> Dashboard</a>
            <a href="produk.php" class="menu-item active"><i class="fas fa-box-open" style="width:25px;"></i> Produk</a>
            <a href="pesanan.php" class="menu-item"><i class="fas fa-shopping-cart" style="width:25px;"></i> Pesanan</a>
            <a href="pelanggan.php" class="menu-item"><i class="fas fa-users" style="width:25px;"></i> Pelanggan</a>
            <a href="../logout.php" class="menu-item" style="margin-top:5rem; color:#ff6b6b;">Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
            <h2 style="font-family:'Playfair Display'; color:var(--gold);">Manajemen Produk</h2>
            <div class="profile" style="display:flex; align-items:center; gap:10px;">
                <span style="font-weight:bold;">Rizky Maulana</span>
                <img src="../assets/images/admin.jpg"
                    style="width:40px; height:40px; border-radius:50%; border:2px solid var(--gold); object-fit:cover;">
            </div>
        </div>

        <div class="table-container">
            <div style="display:flex; justify-content:space-between; margin-bottom:1.5rem;">
                <h3>Daftar Barang</h3>
                <a href="tambah.php" class="btn-gold"><i class="fas fa-plus"></i> Tambah</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><img src="<?= $p['image'] ? '../assets/images/' . $p['image'] : 'https://via.placeholder.com/60' ?>"
                                    class="product-img"></td>
                            <td>
                                <?= htmlspecialchars($p['name']) ?>
                            </td>
                            <td style="color:var(--gold);">Rp
                                <?= number_format($p['price']) ?>
                            </td>
                            <td>
                                <a href="hapus.php?id=<?= $p['id'] ?>" class="btn-del" onclick="return confirm('Hapus?')"><i
                                        class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>