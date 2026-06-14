<?php
// =============================================
// upload.php - Upload Karya Seni
// =============================================
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Harus login untuk upload
requireLogin('login.php');

$user    = getCurrentUser();
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!$title) {
        $error = 'Title is required.';
    } elseif (empty($_FILES['images']['name'][0])) {
        $error = 'Please select at least one image.';
    } else {
        $db          = getDB();
        $uploadDir   = __DIR__ . '/uploads/';
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $uploaded    = 0;

        foreach ($_FILES['images']['tmp_name'] as $i => $tmpName) {
            if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;

            $mimeType = mime_content_type($tmpName);
            if (!in_array($mimeType, $allowedTypes)) {
                $error = 'Only JPEG, PNG, GIF, and WebP images are allowed.';
                break;
            }

            // Buat nama file unik
            $ext      = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
            $filename = uniqid('art_', true) . '.' . strtolower($ext);
            $destPath = $uploadDir . $filename;

            if (move_uploaded_file($tmpName, $destPath)) {
                // Simpan ke database
                $stmt = $db->prepare(
                    "INSERT INTO artworks (user_id, title, description, filename, medium, year)
                     VALUES (?, ?, ?, ?, 'Digital Art', YEAR(NOW()))"
                );
                $stmt->execute([$user['id'], $title, $description, $filename]);
                $uploaded++;
            }
        }

        if (!$error) {
            if ($uploaded > 0) {
                flashMessage('success', "$uploaded artwork(s) uploaded successfully!");
                header('Location: index.php');
                exit;
            } else {
                $error = 'No files were uploaded. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Artwork - Atelier Gallery</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <?php $activePage = 'upload'; include 'includes/header.php'; ?>

    <!-- Main Content -->
    <main>
        <section class="upload-section">
            <div class="upload-container">
                <header class="upload-header">
                    <h1 class="page-title">Upload artwork</h1>
                    <p class="page-subtitle">Add images with title and optional description. Files disimpan ke server.</p>
                </header>

                <!-- Upload Form -->
                <form class="upload-form" id="uploadForm"
                      method="POST" action="upload.php"
                      enctype="multipart/form-data">
                    <div class="form-card">
                        <div class="form-content">
                            <?php if ($error): ?>
                            <div class="upload-status error" style="display:block; margin-bottom:16px;">
                                <?= sanitize($error) ?>
                            </div>
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" id="title" name="title" class="form-input"
                                       placeholder="Artwork title" required
                                       value="<?= sanitize($_POST['title'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="description" name="description" class="form-textarea"
                                          placeholder="Short description (optional)" rows="4"><?= sanitize($_POST['description'] ?? '') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="images" class="form-label">Images</label>
                                <input type="file" id="images" name="images[]" class="form-input"
                                       accept="image/*" multiple>
                                <p class="form-hint">Select one or more images to upload (JPEG, PNG, GIF, WebP)</p>
                            </div>

                            <!-- Image Previews (JavaScript preview sebelum upload) -->
                            <div class="image-previews" id="imagePreviews"></div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary" id="uploadBtn">
                                    <span class="btn-text">Upload</span>
                                </button>
                                <div class="upload-status" id="uploadStatus"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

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
    // Preview gambar sebelum submit (JavaScript murni, tidak butuh PHP)
    document.getElementById('images').addEventListener('change', function(e) {
        const previews = document.getElementById('imagePreviews');
        previews.innerHTML = '';
        Array.from(e.target.files).forEach((file, i) => {
            const url = URL.createObjectURL(file);
            previews.innerHTML += `
                <div class="image-preview" style="animation-delay:${i*0.04}s">
                    <img src="${url}" alt="${file.name}">
                    <figcaption>${file.name}</figcaption>
                </div>`;
        });
    });
    </script>
</body>
</html>
