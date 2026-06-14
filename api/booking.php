<?php
// =============================================
// api/booking.php - Endpoint Booking Kunjungan
// =============================================
require_once '../includes/db.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$db        = getDB();
$user      = getCurrentUser();
$userId    = $user ? $user['id']    : null;
$userEmail = $user ? $user['email'] : null;

$stmt = $db->prepare(
    "INSERT INTO bookings (user_id, user_email, status) VALUES (?, ?, 'confirmed')"
);
$stmt->execute([$userId, $userEmail]);

jsonResponse(['success' => true, 'message' => 'Booking confirmed!']);
?>
