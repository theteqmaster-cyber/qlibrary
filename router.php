<?php
require_once('/var/www/html/ci_guard.php');

/**
 * router.php — PHP built-in server router
 * Routes all requests correctly: API files → php, static files → direct, else → index.html
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $uri;

// Serve static assets directly (CSS, JS, images, fonts)
if ($uri !== '/' && is_file($file)) {
    // Let PHP handle .php files
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        return false; // PHP handles it
    }
    // Serve static file with correct mime type
    $mime = mime_for($file);
    header("Content-Type: $mime");
    header('Cache-Control: public, max-age=3600');
    readfile($file);
    return true;
}

// API routes → let PHP serve them
if (str_starts_with($uri, '/api/')) {
    return false;
}

// Everything else → index.html (SPA)
include __DIR__ . '/index.html';
return true;

function mime_for(string $path): string {
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    return match($ext) {
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'json' => 'application/json',
        'png'  => 'image/png',
        'jpg','jpeg' => 'image/jpeg',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'woff','woff2' => 'font/woff2',
        'pdf'  => 'application/pdf',
        default => 'application/octet-stream',
    };
}
