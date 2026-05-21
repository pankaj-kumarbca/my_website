<?php
/**
 * Citizen Voice System - Database Configuration
 *
 * Central configuration file. All database credentials and
 * application-wide constants are defined here.
 */

// ── Database credentials ────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'citizen_voice');
define('DB_USER', 'root');
define('DB_PASS', '');

// ── Application settings ────────────────────────────────
define('APP_NAME',    'Citizen Voice System');
define('APP_VERSION', '1.0.0');
define('BASE_URL',    '/');          // adjust when deploying
define('UPLOAD_DIR',  __DIR__ . '/../assets/uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10 MB

// ── PDO connection (singleton) ──────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

// ── Session bootstrap ───────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Helper: flash messages ──────────────────────────────
function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ── Helper: redirect ────────────────────────────────────
function redirect(string $url): void {
    header("Location: $url");
    exit;
}

// ── Helper: check login ─────────────────────────────────
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin(): void {
    if (!isLoggedIn()) { redirect(BASE_URL . 'login.php'); }
}

function requireAdmin(): void {
    if (!isAdmin()) { redirect(BASE_URL . 'login.php'); }
}

// ── Helper: generate complaint ID ───────────────────────
function generateComplaintId(): string {
    return 'CV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
}

// ── Helper: sanitize input ──────────────────────────────
function clean(string $data): string {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// ── Helper: time ago ────────────────────────────────────
function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)    return 'just now';
    if ($diff < 3600)  return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return date('M j, Y', strtotime($datetime));
}
