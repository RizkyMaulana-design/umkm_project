<?php
session_start();
include 'config/database.php';

// Cek Login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['user'];

// 1. PROSES UPLOAD FOTO
if (isset($_POST['simpan'])) {
    $fotoName = $_FILES['avatar']['name'];
    $fotoTmp = $_FILES['avatar']['tmp_name'];

    if ($fotoName) {
        // Buat nama file unik biar gak bentrok
        $newFile = time() . '_' . $fotoName;
        $target = "assets/images/" . $newFile;

        // Upload file
        if (move_uploaded_file($fotoTmp, $target)) {
            // Update Database
            $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE username = ?");
            $stmt->execute([$newFile, $username]);
            echo "<script>alert('Foto Profil Berhasil Diubah!');</script>";
        }
    }
}

// 2. AMBIL DATA USER TERBARU
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$userData = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Profil - KYYN</title>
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
            <a href="koleksi.php">Koleksi</a>
            <a href="tentang.php">Tentang</a>
            <a href="logout.php" style="color:#ff6b6b;">Logout</a>
        </div>
    </nav>

    <div class="hero">
        <div class="glass-box" style="max-width: 500px; padding: 2rem;">
            <h2 class="text-shine" style="margin-bottom: 20px;">Edit Profil Saya</h2>

            <form method="POST" enctype="multipart/form-data"
                style="display:flex; flex-direction:column; align-items:center; gap:20px;">

                <div style="position:relative;">
                    <?php
                    $img = $userData['avatar'] ? "assets/images/" . $userData['avatar'] : "https://ui-avatars.com/api/?name=" . $username . "&background=D4AF37&color=000";
                    ?>
                    <img src="<?= $img ?>"
                        style="width:150px; height:150px; border-radius:50%; border:4px solid var(--gold); object-fit:cover; box-shadow: 0 0 20px rgba(212,175,55,0.4);">

                    <div
                        style="position:absolute; bottom:10px; right:10px; background:#fff; color:#000; width:35px; height:35px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer;">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>

                <div style="width:100%; text-align:left;">
                    <label style="color:#aaa; font-size:0.9rem;">Username</label>
                    <input type="text" value="<?= $username ?>" disabled
                        style="width:100%; padding:15px; border-radius:10px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2); color:#fff; margin-top:5px;">
                </div>

                <div style="width:100%; text-align:left;">
                    <label style="color:#aaa; font-size:0.9rem;">Ganti Foto Profil</label>
                    <input type="file" name="avatar" style="margin-top:5px; color:#fff;">
                </div>

                <button type="submit" name="simpan" class="btn-gold" style="width:100%;">Simpan Perubahan</button>
                <a href="index.php" style="color:#ccc; font-size:0.9rem; margin-top:10px;">Kembali ke Beranda</a>
            </form>
        </div>
    </div>
</body>

</html>