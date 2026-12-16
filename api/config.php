<?php
require_once('/var/www/html/ci_guard.php');

// ─── Q-Library Config ────────────────────────────────────────────────────────
define('VAULT_PATH', '/home/mphatic/StudyVault');
define('ALLOWED_EXT',  ['md', 'pdf']);
define('PAGE_SIZE',    20);          // files per page

// Only serve JSON for API routes
function json_response(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Access-Control-Allow-Origin: *');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// Safe path resolver: ensure resolved path is inside VAULT_PATH
function safe_path(string $rel): string|false {
    $real = realpath(VAULT_PATH . DIRECTORY_SEPARATOR . ltrim($rel, '/'));
    if ($real === false) return false;
    if (strpos($real, realpath(VAULT_PATH)) !== 0) return false;
    return $real;
}

// Human-friendly file size
function human_size(int $bytes): string {
    if ($bytes < 1024)       return "{$bytes} B";
    if ($bytes < 1048576)    return round($bytes / 1024, 1) . ' KB';
    if ($bytes < 1073741824) return round($bytes / 1048576, 1) . ' MB';
    return round($bytes / 1073741824, 1) . ' GB';
}
