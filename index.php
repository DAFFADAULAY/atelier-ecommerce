<?php
// =============================================
// index.php - Halaman Utama Galeri
// =============================================
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Ambil semua artwork dari database
$db = getDB();
$artworks = $db->query("SELECT * FROM artworks ORDER BY created_at ASC")->fetchAll();

$user   = getCurrentUser();
$flash  = getFlash();

// Marquee images (URL eksternal, tidak berubah)
$marqueeImages = array_map(fn($i) => "https://picsum.photos/seed/marquee{$i}/360/240.jpg", range(1, 10));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier Gallery</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <?php $activePage = 'home'; include 'includes/header.php'; ?>

    <?php if ($flash): ?>
    <div class="flash-message flash-<?= sanitize($flash['type']) ?>" id="flashMsg">
        <?= sanitize($flash['message']) ?>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main>
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">A modern gallery with exquisite detail</h1>
                <p class="hero-subtitle">Subtle motion. Editorial typography. A luxurious palette for your art.</p>
            </div>

            <!-- Marquee -->
            <div class="marquee-container">
                <div class="marquee-content" id="marquee">
                    <?php
                    // Duplicate untuk seamless loop
                    $allMarquee = array_merge($marqueeImages, $marqueeImages);
                    foreach ($allMarquee as $imgSrc): ?>
                        <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Artwork preview" class="marquee-image">
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section class="gallery-section">
            <div class="gallery-container">
                <header class="gallery-header">
                    <h2 class="gallery-title">Curated works with an editorial eye</h2>
                    <p class="gallery-subtitle">A modern gallery interface with subtle motion and a luxurious aesthetic. Hover tiles to reveal details.</p>
                </header>

                <div class="gallery-grid" id="galleryGrid">
                    <?php foreach ($artworks as $index => $art):
                        // Tentukan src gambar: URL eksternal atau file upload lokal
                        $imgSrc = (str_starts_with($art['filename'], 'http'))
                            ? $art['filename']
                            : 'uploads/' . htmlspecialchars($art['filename']);
                    ?>
                    <div class="gallery-item" style="animation-delay: <?= $index * 0.05 ?>s">
                        <a href="artwork-detail.php?id=<?= (int)$art['id'] ?>" class="gallery-link" data-id="<?= (int)$art['id'] ?>">
                            <figure class="gallery-figure">
                                <div class="image-container">
                                    <img src="<?= $imgSrc ?>" alt="<?= sanitize($art['title']) ?>" class="gallery-image" loading="lazy">
                                    <div class="loading-overlay-item">
                                        <div class="loading-spinner"></div>
                                        <p>Loading...</p>
                                    </div>
                                </div>
                                <figcaption class="gallery-caption">
                                    <span class="artwork-title"><?= sanitize($art['title']) ?></span>
                                    <span class="view-link">View →</span>
                                </figcaption>
                            </figure>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <!-- Booking Dialog -->
    <div class="dialog-overlay" id="bookingDialog">
        <div class="dialog-content">
            <div class="dialog-header">
                <h3 class="dialog-title">Confirm Booking</h3>
                <p class="dialog-description">Are you sure you want to book a gallery visit? This will create a reservation for you.</p>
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
    // Auto-hide flash message
    setTimeout(() => {
        const f = document.getElementById('flashMsg');
        if (f) f.style.opacity = '0';
    }, 3000);

    // Override handleBooking: kirim ke PHP backend
    GalleryApp.prototype.handleBooking = async function() {
        const res = await fetch('api/booking.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'book' })
        });
        const data = await res.json();
        if (data.success) {
            window.location.href = 'index.php';
        } else {
            alert(data.error || 'Booking failed');
        }
    };
    </script>
</body>
</html>
