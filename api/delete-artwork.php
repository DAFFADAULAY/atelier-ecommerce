<?php
// =============================================
// api/delete-artwork.php - Hapus Artwork
// =============================================
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin('../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$id   = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$user = getCurrentUser();

if ($id > 0) {
    $db   = getDB();
    $stmt = $db->prepare("SELECT * FROM artworks WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user['id']]);
    $artwork = $stmt->fetch();

    if ($artwork) {
        // Hapus file fisik jika bukan URL eksternal
        if (!str_starts_with($artwork['filename'], 'http')) {
            $filepath = __DIR__ . '/../uploads/' . $artwork['filename'];
            if (file_exists($filepath)) {
                unlink($filepath);
            }
        }

        // Hapus dari database
        $stmt = $db->prepare("DELETE FROM artworks WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user['id']]);

        flashMessage('success', 'Artwork deleted.');
    }
}

header('Location: ../index.php');
exit;
?>
