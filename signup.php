<?php
// =============================================
// signup.php - Halaman Registrasi
// =============================================
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$name || !$email || !$password) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $db   = getDB();

        // Cek email sudah terdaftar
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Email already registered. Please sign in.';
        } else {
            // Hash password dan simpan
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);

            flashMessage('success', 'Account created! Please sign in.');
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Atelier Gallery</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background: #ffffff; margin: 0; padding: 0; }
        .auth-container { max-width: 420px; margin: 120px auto; text-align: center; }
        .auth-title { font-family: 'Playfair Display', serif; font-size: 48px; margin-bottom: 10px; }
        .auth-subtitle { font-size: 15px; color: #666; margin-bottom: 40px; }
        .auth-card { background: #f7f7f7; padding: 35px; border-radius: 12px; text-align: left; border: 1px solid #e5e5e5; }
        label { font-size: 14px; font-weight: 600; display: block; margin-bottom: 6px; }
        .input-field { width: 100%; padding: 12px 14px; margin-bottom: 18px; border-radius: 8px; border: 1px solid #dcdcdc; font-size: 15px; outline: none; transition: 0.2s; box-sizing: border-box; }
        .input-field:focus { border-color: #000; }
        .btn-primary { background: #000; color: #fff; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 15px; margin-top: 10px; width: 100%; }
        .btn-primary:hover { opacity: 0.9; }
        .auth-footer { margin-top: 30px; font-size: 14px; color: #555; }
        .auth-footer a { color: #000; font-weight: 600; text-decoration: none; }
        .auth-footer a:hover { text-decoration: underline; }
        .error-msg { background: #fee2e2; color: #dc2626; padding: 10px 14px; border-radius: 8px; font-size: 14px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <?php $activePage = 'signup'; include 'includes/header.php'; ?>

    <div class="auth-container">
        <h1 class="auth-title">Sign up</h1>
        <p class="auth-subtitle">Create your account to start uploading and curating artworks.</p>

        <div class="auth-card">
            <?php if ($error): ?>
                <div class="error-msg"><?= sanitize($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="signup.php">
                <label>Full Name</label>
                <input type="text" name="name" class="input-field" placeholder="Your name"
                       value="<?= sanitize($_POST['name'] ?? '') ?>" required>

                <label>Email</label>
                <input type="email" name="email" class="input-field" placeholder="you@domain.com"
                       value="<?= sanitize($_POST['email'] ?? '') ?>" required>

                <label>Password</label>
                <input type="password" name="password" class="input-field" placeholder="Create a password (min 6 chars)" required>

                <button class="btn-primary" type="submit">Create account</button>
            </form>
        </div>

        <div class="auth-footer">
            Already have an account?
            <a href="login.php">Sign in</a>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
