<?php
// checkout.php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin('login.php');

$user = getCurrentUser();
$artwork_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$db = getDB();

// Ambil data artwork
$stmt = $db->prepare("SELECT * FROM artworks WHERE id = ? AND status = 'available'");
$stmt->execute([$artwork_id]);
$artwork = $stmt->fetch();

if (!$artwork) {
    die("Artwork tidak ditemukan atau sudah terjual.");
}

// Proses jika tombol konfirmasi ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Buat order
    $stmt = $db->prepare("INSERT INTO orders (user_id, artwork_id, total_price) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], $artwork['id'], $artwork['price']]);
    
    // 2. Ubah status artwork sementara agar tidak dibeli orang lain
    $stmt = $db->prepare("UPDATE artworks SET status = 'sold' WHERE id = ?");
    $stmt->execute([$artwork['id']]);

    header("Location: user-dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Atelier</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php $activePage = ''; include 'includes/header.php'; ?>
    <main class="upload-section">
        <div class="upload-container" style="max-width: 600px;">
            <header class="upload-header">
                <h1 class="page-title">Checkout</h1>
                <p class="page-subtitle">Konfirmasi pembelian karya seni Anda.</p>
            </header>
            <form method="POST" class="form-card">
                <div class="form-content">
                    <h3><?= htmlspecialchars($artwork['title']) ?></h3>
                    <p style="margin-bottom: 20px;">Harga: Rp <?= number_format($artwork['price'], 0, ',', '.') ?></p>
                    <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">Konfirmasi & Buat Pesanan</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>