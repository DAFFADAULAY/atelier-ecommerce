<?php
// Cek apakah user yang login adalah admin
$isAdminUser = false;
if (isset($user) && $user) {
    $dbHeader = getDB();
    $stmtRole = $dbHeader->prepare("SELECT role FROM users WHERE id = ?");
    $stmtRole->execute([$user['id']]);
    $isAdminUser = ($stmtRole->fetchColumn() === 'admin');
}
?>

<nav class="nav-menu" id="navMenu">
    <a href="index.php" class="nav-link <?= ($activePage === 'home') ? 'active' : '' ?>">Home</a>
    
    <?php if (isset($user) && $user): ?>
        <?php if ($isAdminUser): ?>
            <a href="admin-dashboard.php" class="nav-link <?= ($activePage === 'admin-dashboard') ? 'active' : '' ?>">Dashboard Admin</a>
            <a href="admin-users.php" class="nav-link <?= ($activePage === 'admin-users') ? 'active' : '' ?>">Kelola User</a>
            <a href="upload.php" class="nav-link <?= ($activePage === 'upload') ? 'active' : '' ?>">Upload Karya</a>
            
        <?php else: ?>
            <a href="user-dashboard.php" class="nav-link <?= ($activePage === 'user-dashboard') ? 'active' : '' ?>">Pesanan Saya</a>
        <?php endif; ?>

        <a href="profile.php" class="nav-link <?= ($activePage === 'profile') ? 'active' : '' ?>">Profil</a>
        <a href="logout.php" class="btn btn-outline" style="padding: 8px 16px;">Logout</a>
        
    <?php else: ?>
        <a href="login.php" class="nav-link <?= ($activePage === 'login') ? 'active' : '' ?>">Log in</a>
        <a href="signup.php" class="btn btn-primary" style="padding: 8px 16px;">Sign up</a>
    <?php endif; ?>
    
    <button id="themeToggle" class="theme-toggle" aria-label="Toggle Dark Mode">🌙</button>
</nav>