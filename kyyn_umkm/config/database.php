<?php
$host = 'localhost';
$port = '3307';      // <-- Tambahkan konfigurasi port di sini
$db = 'kyyn_db';
$user = 'root';
$pass = '';          // Isi jika ada password database, kosongkan jika default

try {
    // Perhatikan penambahan ";port=$port" di dalam string koneksi di bawah ini
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);

    // Set mode error agar jika ada masalah, pesan error muncul jelas
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Tampilkan pesan jika gagal connect
    die("Koneksi Gagal (Cek Port/XAMPP): " . $e->getMessage());
}
?>