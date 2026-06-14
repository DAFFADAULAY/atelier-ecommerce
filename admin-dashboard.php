<?php
// admin-dashboard.php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin('login.php');

$user = getCurrentUser();
$db = getDB();

// Verifikasi Admin
$stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
if ($stmt->fetchColumn() !== 'admin') {
    die("Akses ditolak. Anda bukan admin.");
}

// Konfirmasi pesanan (Action)
if (isset($_POST['confirm_order'])) {
    $order_id = (int)$_POST['order_id'];
    $stmt = $db->prepare("UPDATE orders SET status = 'completed' WHERE id = ?");
    $stmt->execute([$order_id]);
}

// --- FUNGSI STATISTIK & LAPORAN ---
// 1. Total Pendapatan (dari pesanan completed)
$statRevenue = $db->query("SELECT SUM(total_price) FROM orders WHERE status = 'completed'")->fetchColumn();
// 2. Total Pesanan
$statOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
// 3. Total User Terdaftar
$statUsers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

// Ambil daftar pesanan
$orders = $db->query("
    SELECT o.*, u.name as buyer_name, a.title 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN artworks a ON o.artwork_id = a.id 
    ORDER BY o.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Atelier Gallery</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php $activePage = 'admin-dashboard'; include 'includes/header.php'; ?>
    <main style="padding: 40px 20px; max-width: 1200px; margin: auto;">
        
        <header class="upload-header" style="text-align: left; margin-bottom: 30px;">
            <h1 class="page-title">Admin Dashboard</h1>
            <p class="page-subtitle">Statistik, laporan pendapatan, dan manajemen pesanan.</p>
        </header>

        <!-- STATISTIK WIDGETS -->
        <div class="gallery-grid" style="grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
            <div class="form-card" style="padding: 24px; border-left: 4px solid var(--primary);">
                <h3 style="color: var(--muted-foreground); font-size: 0.9rem; text-transform: uppercase;">Total Pendapatan</h3>
                <p style="font-family: var(--font-playfair); font-size: 2rem; font-weight: 700; margin-top: 10px;">
                    Rp <?= number_format($statRevenue ?: 0, 0, ',', '.') ?>
                </p>
            </div>
            <div class="form-card" style="padding: 24px;">
                <h3 style="color: var(--muted-foreground); font-size: 0.9rem; text-transform: uppercase;">Total Pesanan Masuk</h3>
                <p style="font-family: var(--font-playfair); font-size: 2rem; font-weight: 700; margin-top: 10px;">
                    <?= (int)$statOrders ?>
                </p>
            </div>
            <div class="form-card" style="padding: 24px;">
                <h3 style="color: var(--muted-foreground); font-size: 0.9rem; text-transform: uppercase;">Total User (Pembeli)</h3>
                <p style="font-family: var(--font-playfair); font-size: 2rem; font-weight: 700; margin-top: 10px;">
                    <?= (int)$statUsers ?>
                </p>
            </div>
        </div>

        <!-- MANAJEMEN PESANAN -->
        <h2 style="font-family: var(--font-playfair); margin-bottom: 20px;">Daftar Pesanan (Order)</h2>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: var(--card); border: 1px solid var(--border);">
                <tr style="border-bottom: 1px solid var(--border); text-align: left; background: var(--muted);">
                    <th style="padding: 15px;">Tgl Pesan</th>
                    <th style="padding: 15px;">Pembeli</th>
                    <th style="padding: 15px;">Karya Seni</th>
                    <th style="padding: 15px;">Total Harga</th>
                    <th style="padding: 15px;">Bukti Bayar</th>
                    <th style="padding: 15px;">Status</th>
                    <th style="padding: 15px;">Aksi</th>
                </tr>
                <?php foreach ($orders as $order): ?>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 15px; font-size: 0.9rem;"><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                    <td style="padding: 15px; font-weight: 500;"><?= htmlspecialchars($order['buyer_name']) ?></td>
                    <td style="padding: 15px;"><?= htmlspecialchars($order['title']) ?></td>
                    <td style="padding: 15px;">Rp <?= number_format($order['total_price'], 0, ',', '.') ?></td>
                    <td style="padding: 15px;">
                        <a href="chat.php?user_id=<?= $order['user_id'] ?>" style="display: inline-block; margin-bottom: 10px; font-size: 0.85rem; color: var(--primary); text-decoration: underline; font-weight: bold;">💬 Chat Pembeli</a>
                        <br>

                        <?php if ($order['status'] === 'paid'): ?>
                        <form method="POST">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <button type="submit" name="confirm_order" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem;">Konfirmasi Selesai</button>
                        </form>
                        <?php endif; ?>
                    </td>
                        <?php if ($order['payment_proof']): ?>
                            <a href="uploads/<?= htmlspecialchars($order['payment_proof']) ?>" target="_blank" style="color: var(--primary); text-decoration: underline;">Lihat Bukti</a>
                        <?php else: ?>
                            <span style="color: var(--muted-foreground);">Belum diupload</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 15px;">
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; background: var(--muted);">
                            <?= $order['status'] ?>
                        </span>
                    </td>
                    <td style="padding: 15px;">
                        <?php if ($order['status'] === 'paid'): ?>
                        <form method="POST">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <button type="submit" name="confirm_order" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem;">Konfirmasi (Selesai)</button>
                        </form>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </main>
</body>
</html>