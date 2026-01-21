<?php
session_start();
// Cek apakah admin
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/database.php';

// Ambil ID produk dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = $_GET['id'];

// Ambil data produk yang mau diedit dari database
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

// Kalau produk tidak ditemukan, kembalikan ke index
if (!$product) {
    header("Location: index.php");
    exit;
}

// Proses Update Data saat tombol Simpan ditekan
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $oldImage = $_POST['old_image'];
    $newImage = $_FILES['image']['name'];

    // Cek apakah user upload gambar baru?
    if ($newImage != "") {
        // Kalau ada gambar baru, upload dan pakai nama file baru
        $imgToSave = $newImage;
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $newImage);
        // Opsional: Hapus gambar lama biar hemat storage
        // if(file_exists("../assets/images/".$oldImage)) { unlink("../assets/images/".$oldImage); }
    } else {
        // Kalau tidak upload gambar baru, pakai nama file lama
        $imgToSave = $oldImage;
    }

    // Update database
    $sql = "UPDATE products SET name=?, price=?, image=? WHERE id=?";
    $pdo->prepare($sql)->execute([$name, $price, $imgToSave, $id]);

    // Redirect kembali setelah sukses
    echo "<script>alert('Produk Berhasil Diupdate!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Edit Produk - KYYN</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body style="display:flex; justify-content:center; align-items:center; min-height:100vh;">
    <div class="glass-container" style="width:100%; max-width:500px;">
        <h2 style="color:var(--gold); text-align:center;">Edit Produk</h2>

        <form method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:15px;">
            <input type="hidden" name="old_image" value="<?= $product['image'] ?>">

            <label>Nama Produk:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

            <label>Harga (Rp):</label>
            <input type="number" name="price" value="<?= $product['price'] ?>" required>

            <label>Gambar Saat Ini:</label>
            <div style="text-align:center; margin-bottom:10px;">
                <img src="../assets/images/<?= $product['image'] ?>"
                    style="width:100px; border-radius:10px; border:2px solid var(--gold);">
            </div>

            <label>Ganti Gambar (Opsional):</label>
            <input type="file" name="image" style="color:#fff;">

            <button type="submit" name="update" class="btn-gold" style="width:100%; margin-top:10px;">Update
                Produk</button>
            <a href="index.php"
                style="display:block; text-align:center; margin-top:10px; color:#fff; text-decoration:none;">Batal</a>
        </form>
    </div>
</body>

</html>