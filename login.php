<?php
// =============================================
// login.php - Halaman Login
// =============================================
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Jika sudah login, redirect ke home
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Please fill in all fields.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            flashMessage('success', 'Welcome back, ' . $user['name'] . '!');
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Atelier Gallery</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <?php $activePage = 'login'; include 'includes/header.php'; ?>

    <!-- Main Content -->
    <main>
        <section class="login-section">
            <div class="login-container">
                <header class="login-header">
                    <h1 class="page-title">Sign in</h1>
                    <p class="page-subtitle">Access your personal workspace to curate and upload artworks.</p>
                </header>

                <!-- Login Form - method POST ke file ini sendiri -->
                <form class="login-form" id="loginForm" method="POST" action="login.php">
                    <div class="form-card">
                        <div class="form-content">
                            <?php if ($error): ?>
                            <div class="login-status" style="display:block; color: var(--destructive);">
                                <?= sanitize($error) ?>
                            </div>
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-input"
                                       placeholder="you@domain.com" required
                                       value="<?= sanitize($_POST['email'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-input"
                                       placeholder="Enter your password" required>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary" id="loginBtn">
                                    <span class="btn-text">Sign in</span>
                                </button>
                            </div>

                            <div class="login-status" id="loginStatus"></div>
                        </div>
                    </div>
                </form>

                <!-- Additional Options -->
                <div class="login-options">
                    <a href="#" class="forgot-password">Forgot password?</a>
                    <p class="signup-link">
                        Don't have an account?
                        <a href="signup.php">Sign up</a>
                    </p>
                </div>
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
</body>
</html>
