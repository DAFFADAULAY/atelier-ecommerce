<?php
// =============================================
// admin-users.php - Kelola User & Seniman
// =============================================
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin('login.php');

$user = getCurrentUser();
$db = getDB();

// Verifikasi akses Admin
$stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
if ($stmt->fetchColumn() !== 'admin') {
    die("Akses ditolak. Halaman ini khusus Admin.");
}

// Proses ubah role
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $target_id = (int)$_POST['user_id'];
    $new_role = $_POST['new_role'] === 'admin' ? 'admin' : 'user';
    
    // Jangan izinkan admin mengubah rolenya sendiri untuk mencegah admin kehilangan akses
    if ($target_id !== (int)$user['id']) {
        $updateStmt = $db->prepare("UPDATE users SET role = ? WHERE id = ?");
        $updateStmt->execute([$new_role, $target_id]);
    }
}

// Ambil semua user
$usersList = $db->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola User - Atelier Gallery</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php $activePage = 'admin-users'; include 'includes/header.php'; ?>
    <main style="padding: 40px 20px; max-width: 1000px; margin: auto;">
        <h1 class="page-title">Kelola Pengguna</h1>
        <p class="page-subtitle">Daftar semua user dan seniman yang terdaftar.</p>

        <div style="overflow-x: auto; margin-top: 30px;">
            <table style="width: 100%; border-collapse: collapse; background: var(--card); border: 1px solid var(--border);">
                <tr style="border-bottom: 1px solid var(--border); text-align: left; background: var(--muted);">
                    <th style="padding: 15px;">Nama</th>
                    <th style="padding: 15px;">Email</th>
                    <th style="padding: 15px;">Tanggal Daftar</th>
                    <th style="padding: 15px;">Role Saat Ini</th>
                    <th style="padding: 15px;">Aksi</th>
                </tr>
                <?php foreach ($usersList as $u): ?>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 15px; font-weight: 500;"><?= htmlspecialchars($u['name']) ?></td>
                    <td style="padding: 15px; color: var(--muted-foreground);"><?= htmlspecialchars($u['email']) ?></td>
                    <td style="padding: 15px;"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td style="padding: 15px; text-transform: uppercase; font-weight: bold; color: <?= $u['role'] === 'admin' ? 'var(--primary)' : 'inherit' ?>;">
                        <?= $u['role'] ?>
                    </td>
                    <td style="padding: 15px;">
                        <?php if ((int)$u['id'] !== (int)$user['id']): ?>
                        <form method="POST" style="display:flex; gap:10px;">
                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                            <select name="new_role" class="form-input" style="padding: 5px; width: auto;">
                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin / Seniman</option>
                            </select>
                            <button type="submit" name="change_role" class="btn btn-secondary" style="padding: 5px 10px;">Update</button>
                        </form>
                        <?php else: ?>
                            <span style="color: var(--muted-foreground); font-size: 0.85rem;">(Akun Anda)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </main>
</body>
</html>