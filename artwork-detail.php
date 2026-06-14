<?php
// =============================================
// artwork-detail.php - Detail Karya Seni
// =============================================
require_once 'includes/db.php';
require_once 'includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$notFound = false;
$artwork  = null;

if ($id > 0) {
    $db   = getDB();
    $stmt = $db->prepare("SELECT * FROM artworks WHERE id = ?");
    $stmt->execute([$id]);
    $artwork = $stmt->fetch();
}

if (!$artwork) {
    $notFound = true;
}

$user = getCurrentUser();

// Tentukan URL gambar
$imgSrc = '';
if ($artwork) {
    $imgSrc = (str_starts_with($artwork['filename'], 'http'))
        ? $artwork['filename']
        : 'uploads/' . htmlspecialchars($artwork['filename']);
}

// Cek apakah artwork ini milik user yang sedang login
$isOwner = $user && $artwork && ((int)$artwork['user_id'] === (int)$user['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $artwork ? sanitize($artwork['title']) . ' - Atelier Gallery' : 'Not Found - Atelier Gallery' ?></title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <?php $activePage = 'home'; include 'includes/header.php'; ?>

    <!-- Main Content -->
    <main <?= $notFound ? 'style="display:none"' : '' ?>>
        <section class="artwork-detail-section">
            <div class="artwork-detail-container">
                <div class="back-button-container">
                    <a href="index.php" class="back-button" id="backButton">
                        <svg class="back-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5M5 12L12 19M5 12L12 5"/>
                        </svg>
                        <span>Back to Gallery</span>
                    </a>
                </div>

                <?php if ($artwork): ?>
                <div class="artwork-content">
                    <!-- Artwork Image -->
                    <div class="artwork-image-container">
                        <img id="artworkImage" src="<?= $imgSrc ?>" alt="<?= sanitize($artwork['title']) ?>" class="artwork-image">
                    </div>

                    <!-- Artwork Details -->
                    <div class="artwork-details">
                        <div class="artwork-header">
                            <h1 id="artworkTitle" class="artwork-title"><?= sanitize($artwork['title']) ?></h1>
                            <p id="artworkId" class="artwork-id">Artwork #<?= (int)$artwork['id'] ?></p>
                        </div>

                        <div class="artwork-description">
                            <p id="artworkDescription" class="description-text"><?= sanitize($artwork['description'] ?? '') ?></p>
                        </div>

                        <div class="artwork-metadata">
                            <div class="metadata-item">
                                <span class="metadata-label">Medium</span>
                                <span class="metadata-value"><?= sanitize($artwork['medium']) ?></span>
                            </div>
                            <div class="metadata-item">
                                <span class="metadata-label">Year</span>
                                <span class="metadata-value"><?= (int)$artwork['year'] ?></span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="artwork-actions">
                            <?php 
                            $priceFormat = 'Rp ' . number_format($artwork['price'] ?? 0, 0, ',', '.');
                            if ($artwork['status'] === 'available'): 
                            ?>
                                <a href="checkout.php?id=<?= (int)$artwork['id'] ?>" class="btn btn-primary btn-large">
                                    Buy Now - <?= $priceFormat ?>
                                </a>
                                <a href="chat.php?admin=1" class="btn btn-outline btn-large">Chat Admin</a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-large" disabled>Sold Out</button>
                            <?php endif; ?>
                            
                            <?php 
// Mengecek ke database apakah user yang login adalah admin
$isAdmin = false;
if ($user) {
    $db = getDB();
    $stmtRole = $db->prepare("SELECT role FROM users WHERE id = ?");
    $stmtRole->execute([$user['id']]);
    $isAdmin = ($stmtRole->fetchColumn() === 'admin');
}

if ($isOwner || $isAdmin): 
?>
                            <form method="POST" action="api/delete-artwork.php" style="display:inline" onsubmit="return confirm('Are you sure?')">
                                <input type="hidden" name="id" value="<?= (int)$artwork['id'] ?>">
                                <button type="submit" class="btn btn-secondary btn-large delete-artwork-btn">Delete</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <!-- Not Found State -->
    <div class="not-found-container" id="notFound" <?= $notFound ? '' : 'style="display:none"' ?>>
        <div class="not-found-content">
            <h1 class="not-found-title">Artwork not found</h1>
            <p class="not-found-message">The artwork you're looking for doesn't exist or has been removed.</p>
            <a href="index.php" class="btn btn-primary">Return to gallery</a>
        </div>
    </div>

    <!-- Booking Dialog -->
    <div class="dialog-overlay" id="bookingDialog">
        <div class="dialog-content">
            <div class="dialog-header">
                <h3 class="dialog-title">Confirm Booking</h3>
                <p class="dialog-description">Are you sure you want to book a gallery visit?</p>
            </div>
            <div class="dialog-body">
                <div class="gallery-preview">
                    <img src="https://picsum.photos/seed/gallery/600/400.jpg" alt="Gallery" class="gallery-preview-image">
                    <div class="gallery-info">
                        <h4>Gallery Visit</h4>
                        <p>Book a private tour of our collection</p>
                        <div class="visit-details">
                            <div class="detail-item">
                                <span class="detail-label">Location</span>
                                <span class="detail-value">Atelier Gallery</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Duration</span>
                                <span class="detail-value">1 hour</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dialog-footer">
                <button class="btn btn-secondary" id="cancelBooking">No</button>
                <button class="btn btn-primary" id="confirmBooking">Yes</button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
    // Tambah animasi saat load
    setTimeout(() => {
        document.querySelector('.artwork-image-container')?.classList.add('animate-in');
        document.querySelector('.artwork-details')?.classList.add('animate-in');
    }, 100);
    </script>
</body>
</html>
