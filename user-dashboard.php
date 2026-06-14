<?php
// user-dashboard.php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin('login.php');

$user = getCurrentUser();
$db = getDB();

// Proses upload bukti bayar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['payment_proof'])) {
    $order_id = (int)$_POST['order_id'];
    $tmpName = $_FILES['payment_proof']['tmp_name'];
    $filename = time() . '_' . $_FILES['payment_proof']['name'];
    
    if (move_uploaded_file($tmpName, "uploads/" . $filename)) {
        $stmt = $db->prepare("UPDATE orders SET payment_proof = ?, status = 'paid' WHERE id = ? AND user_id = ?");
        $stmt->execute([$filename, $order_id, $user['id']]);
    }
}

// Ambil daftar pesanan user
$stmt = $db->prepare("
    SELECT o.*, a.title, a.filename as art_img 
    FROM orders o 
    JOIN artworks a ON o.artwork_id = a.id 
    WHERE o.user_id = ? ORDER BY o.created_at DESC
");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Dashboard - Atelier</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php $activePage = ''; include 'includes/header.php'; ?>
    <main style="padding: 40px 20px; max-width: 1000px; margin: auto;">
        <h1 class="page-title">My Orders</h1>
        <div class="gallery-grid" style="grid-template-columns: 1fr; gap: 20px;">
            <?php foreach ($orders as $order): ?>
            <div class="form-card" style="padding: 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3><?= htmlspecialchars($order['title']) ?></h3>
                    <p>Total: Rp <?= number_format($order['total_price'], 0, ',', '.') ?></p>
                    <p>Status: <strong style="text-transform: uppercase;"><?= $order['status'] ?></strong></p>
                </div>
                
                <?php if ($order['status'] === 'pending'): ?>
                <form method="POST" enctype="multipart/form-data" style="display:flex; gap:10px;">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <input type="file" name="payment_proof" class="form-input" style="width:auto;" required>
                    <button type="submit" class="btn btn-primary">Upload Bukti</button>
                </form>
                <?php elseif ($order['status'] === 'paid'): ?>
                    <span class="btn btn-secondary">Menunggu Admin</span>
                <?php else: ?>
                    <span class="btn" style="background-color: #22c55e; color: white; border: none; cursor: default;">Pesanan Selesai</span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>