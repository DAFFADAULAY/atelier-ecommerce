<?php
// chat.php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin('login.php');

$user = getCurrentUser();
$db = getDB();

// Cek role saya saat ini
$stmtRole = $db->prepare("SELECT role FROM users WHERE id = ?");
$stmtRole->execute([$user['id']]);
$myRole = $stmtRole->fetchColumn();

$chat_partner_id = 0;
$partner_name = "Pengguna";

// Logika cerdas untuk menentukan lawan bicara
if ($myRole === 'admin') {
    // Jika saya admin, bicara dengan user yang ID-nya diklik
    if (isset($_GET['user_id'])) {
        $chat_partner_id = (int)$_GET['user_id'];
    } else {
        // Jika langsung buka menu chat, cari siapa yang terakhir kali nge-chat
        $stmtLast = $db->prepare("SELECT sender_id FROM messages WHERE receiver_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmtLast->execute([$user['id']]);
        $chat_partner_id = $stmtLast->fetchColumn() ?: 0;
    }
} else {
    // Jika saya pembeli, otomatis cari akun yang rolenya admin
    $stmtAdmin = $db->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
    $chat_partner_id = $stmtAdmin->fetchColumn() ?: 0;
}

// Ambil nama lawan bicara
if ($chat_partner_id) {
    $stmtName = $db->prepare("SELECT name FROM users WHERE id = ?");
    $stmtName->execute([$chat_partner_id]);
    $partner_name = $stmtName->fetchColumn() ?: "Akun Terhapus";
}

// Proses jika tombol Kirim ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message']) && $chat_partner_id) {
    $stmt = $db->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$user['id'], $chat_partner_id, $_POST['message']]);
    
    // Refresh halaman agar chat ter-update
    $redirect = "chat.php" . ($myRole === 'admin' ? "?user_id=" . $chat_partner_id : "");
    header("Location: " . $redirect);
    exit;
}

// Ambil riwayat percakapan kita dengan lawan bicara
$chats = [];
if ($chat_partner_id) {
    $stmtChats = $db->prepare("
        SELECT m.*, u.name as sender_name 
        FROM messages m 
        JOIN users u ON m.sender_id = u.id 
        WHERE (m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?)
        ORDER BY m.created_at ASC
    ");
    $stmtChats->execute([$user['id'], $chat_partner_id, $chat_partner_id, $user['id']]);
    $chats = $stmtChats->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Live Chat - Atelier</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php $activePage = ''; include 'includes/header.php'; ?>
    <main style="padding: 40px 20px; max-width: 600px; margin: auto;">
        <div class="form-card" style="display: flex; flex-direction: column; height: 60vh;">
            <div class="dialog-header" style="border-bottom: 1px solid var(--border); padding-bottom: 15px;">
                <h3 class="dialog-title">Chat dengan <?= htmlspecialchars($partner_name) ?></h3>
            </div>
            
            <div style="flex: 1; overflow-y: auto; padding: 20px; background: var(--background);">
                <?php if (!$chat_partner_id): ?>
                    <p style="text-align:center; color:var(--muted-foreground);">Belum ada percakapan.</p>
                <?php else: ?>
                    <?php foreach ($chats as $chat): 
                        $isMe = $chat['sender_id'] === $user['id'];
                    ?>
                    <div style="margin-bottom: 15px; text-align: <?= $isMe ? 'right' : 'left' ?>;">
                        <div style="display: inline-block; padding: 10px 15px; border-radius: 8px; background: <?= $isMe ? 'var(--primary)' : 'var(--border)' ?>; color: <?= $isMe ? 'var(--primary-foreground)' : 'var(--foreground)' ?>;">
                            <small style="display: block; font-size: 10px; opacity: 0.7; margin-bottom: 4px;"><?= htmlspecialchars($chat['sender_name']) ?></small>
                            <?= htmlspecialchars($chat['message']) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <?php if ($chat_partner_id): ?>
            <form method="POST" style="padding: 20px; border-top: 1px solid var(--border); display: flex; gap: 10px;">
                <input type="text" name="message" class="form-input" placeholder="Tulis pesan..." required style="flex: 1;">
                <button type="submit" class="btn btn-primary">Kirim</button>
            </form>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>