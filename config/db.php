<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');   
define('DB_PASS', '');      
define('DB_NAME', 'imk_roxe_learning');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('<div style="background:#fee;color:#c00;padding:1rem;font-family:sans-serif;border-radius:8px;margin:1rem;">
        <strong>Koneksi DB gagal:</strong> ' . htmlspecialchars($conn->connect_error) . '
    </div>');
}

// ── Helper: cek login ──
function requireLogin() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// ── Helper: ambil data user aktif ──
function getSessionUser($conn) {
    if (empty($_SESSION['user_id'])) return null;
    $id  = (int)$_SESSION['user_id'];
    $res = $conn->query("SELECT * FROM users WHERE id = $id LIMIT 1");
    return $res ? $res->fetch_assoc() : null;
}

// ── Helper: cek & update status premium ──
function refreshPremiumStatus($conn, $userId) {
    $id = (int)$userId;
    $conn->query("
        UPDATE users SET is_premium = 0, premium_until = NULL
        WHERE id = $id AND premium_until IS NOT NULL AND premium_until < NOW()
    ");
}

// ── Helper: format rupiah ──
function rupiah($n) {
    return 'Rp' . number_format($n, 0, ',', '.');
}

// ── Helper: inisial nama ──
function initials($name) {
    $parts = explode(' ', trim($name));
    $ini   = strtoupper(substr($parts[0], 0, 1));
    if (count($parts) > 1) $ini .= strtoupper(substr(end($parts), 0, 1));
    return $ini;
}