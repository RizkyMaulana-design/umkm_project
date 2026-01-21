<?php
session_start();
include 'config/database.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Cek Akun di Database
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
$stmt->execute([$username, $password]);
$user = $stmt->fetch();

if ($user) {
    // 1. Simpan Data Sesi
    $_SESSION['user'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    // 2. PAKSA SIMPAN SESI SEKARANG (Penting!)
    session_write_close();

    // 3. Tampilkan Pesan Sukses Dulu (Biar ketahuan kalau berhasil)
    echo '<h1 style="color:green; text-align:center; margin-top:20%;">LOGIN BERHASIL!</h1>';
    echo '<p style="text-align:center;">Mengalihkan ke beranda...</p>';

    // 4. Redirect Otomatis setelah 1 detik
    if ($user['role'] == 'admin') {
        echo '<meta http-equiv="refresh" content="1;url=admin/index.php">';
    } else {
        echo '<meta http-equiv="refresh" content="1;url=index.php">';
    }
    exit;
} else {
    echo "<script>alert('Gagal! Username/Password Salah.'); window.location='login.php';</script>";
}
?>