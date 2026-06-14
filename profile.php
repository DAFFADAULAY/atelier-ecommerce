<?php
// =============================================
// profile.php - Dashboard Profil User
// =============================================
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin('login.php');

$user = getCurrentUser();
$db = getDB();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    
    if ($name) {
        $stmt = $db->prepare("UPDATE users SET name = ? WHERE id = ?");
        $stmt->execute([$name, $user['id']]);
        $_SESSION['user_name'] = $name; // Update session
        $user['name'] = $name;
        $message = "Profil berhasil diperbarui!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Atelier Gallery</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php $activePage = 'profile'; include 'includes/header.php'; ?>
    <main class="upload-section">
        <div class="upload-container" style="max-width: 600px;">
            <header class="upload-header">
                <h1 class="page-title">Profil Saya</h1>
                <p class="page-subtitle">Kelola informasi akun Anda.</p>
            </header>

            <form method="POST" class="form-card">
                <div class="form-content">
                    <?php if ($message): ?>
                    <div class="upload-status success" style="display:block; margin-bottom:16px; color: var(--accent);">
                        <?= htmlspecialchars($message) ?>
                    </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="form-label">Role Akun</label>
                        <input type="text" class="form-input" value="<?= strtoupper($user['role'] ?? 'USER') ?>" disabled style="background: var(--muted); cursor: not-allowed;">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background: var(--muted); cursor: not-allowed;">
                        <p class="form-hint">Email tidak dapat diubah untuk saat ini.</p>
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-input" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</body>
</html>