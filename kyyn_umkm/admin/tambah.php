<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/database.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $price = $_POST['price'];

    // Upload Gambar Sederhana
    $imgName = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../assets/images/" . $imgName);

    $sql = "INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$name, $desc, $price, $imgName]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="glass-container" style="max-width: 600px;">
        <h2>Tambah Produk Baru</h2>
        <form method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:15px;">
            <input type="text" name="name" placeholder="Nama Produk"
                style="padding:15px; border-radius:10px; border:none;" required>
            <textarea name="desc" placeholder="Deskripsi" style="padding:15px; border-radius:10px; border:none;"
                rows="3"></textarea>
            <input type="number" name="price" placeholder="Harga (Rp)"
                style="padding:15px; border-radius:10px; border:none;" required>
            <span style="color:#ddd;">Foto Produk:</span>
            <input type="file" name="image" required style="color:#fff;">

            <button type="submit" name="submit" class="btn-luxury">Simpan Produk</button>
            <a href="index.php" style="text-align:center; color:#fff; text-decoration:none; margin-top:10px;">Batal</a>
        </form>
    </div>
</body>

</html>