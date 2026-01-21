<?php
include 'config/database.php';
include 'includes/header.php';

// Ambil data produk
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll();
?>

<div class="glass-container">
    <h2 style="text-align: center; margin-bottom: 3rem;">Koleksi Eksklusif</h2>

    <div class="product-grid">
        <?php foreach ($products as $row): ?>
            <div class="card">
                <div
                    style="height: 200px; background: #000; border-radius: 10px; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <img src="assets/images/<?php echo $row['image']; ?>" alt="Produk"
                        style="width:100%; height:100%; object-fit: cover; opacity: 0.8;">
                </div>

                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p style="font-size: 0.9rem; color: #ccc;"><?php echo htmlspecialchars($row['description']); ?></p>
                <h4 style="color: var(--gold); margin: 1rem 0;">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?>
                </h4>

                <button class="btn-luxury">Beli Sekarang</button>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>