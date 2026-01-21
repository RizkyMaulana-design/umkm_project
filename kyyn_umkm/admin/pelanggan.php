<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/database.php';
// Ambil semua user kecuali admin
$users = $pdo->query("SELECT * FROM users WHERE role='user'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="sidebar">
        <div class="brand"><i class="fas fa-crown"></i> KYYN.<span style="font-size:1rem;">Admin</span></div>
        <div class="menu">
            <a href="index.php" class="menu-item"><i class="fas fa-th-large" style="width:25px;"></i> Dashboard</a>
            <a href="produk.php" class="menu-item"><i class="fas fa-box-open" style="width:25px;"></i> Produk</a>
            <a href="pesanan.php" class="menu-item"><i class="fas fa-shopping-cart" style="width:25px;"></i> Pesanan</a>
            <a href="pelanggan.php" class="menu-item active"><i class="fas fa-users" style="width:25px;"></i>
                Pelanggan</a>
            <a href="../logout.php" class="menu-item" style="margin-top:5rem; color:#ff6b6b;">Logout</a>
        </div>
    </div>

    <div class="main-content">
        <h2 style="font-family:'Playfair Display'; color:var(--gold); margin-bottom:2rem;">Data Pelanggan</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>#
                                <?= $u['id'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($u['username']) ?>
                            </td>
                            <td><span
                                    style="background:rgba(255,255,255,0.1); padding:5px 10px; border-radius:5px;">User</span>
                            </td>
                            <td style="color:#4ade80;">Aktif</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>