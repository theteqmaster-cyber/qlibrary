<?php
require_once('/var/www/html/ci_guard.php');

/**
 * api/files.php
 * Returns a paginated list of .md / .pdf files from a given folder path.
 *
 * Query params:
 *   folder  - relative path inside StudyVault  (e.g. "web development/Notes")
 *   type    - 'md' | 'pdf' | '' (all)
 *   page    - page number (1-based)
 *   q       - search query (filename match)
 */
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

$folder = isset($_GET['folder']) ? trim($_GET['folder']) : '';
$type   = isset($_GET['type'])   ? strtolower(trim($_GET['type'])) : '';
$page   = max(1, (int)($_GET['page'] ?? 1));
$q      = isset($_GET['q']) ? trim($_GET['q']) : '';

// Build scan path
if ($folder === '' || $folder === 'all') {
    $scan_path = realpath(VAULT_PATH);
    $recursive = true;
} else {
    $safe = safe_path($folder);
    if (!$safe || !is_dir($safe)) {
        json_response(['error' => 'Folder not found'], 404);
    }
    $scan_path = $safe;
    $recursive = false;
}

// Collect files
$files = [];

if ($recursive) {
    $iter = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($scan_path, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
} else {
    // Also scan immediate sub-dirs (Notes, PDFs, etc.) one level deep
    $iter = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($scan_path, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
}

foreach ($iter as $file) {
    if (!$file->isFile()) continue;
    $ext = strtolower($file->getExtension());
    if ($ext === '') $ext = 'file';
    if ($type && $ext !== $type) continue;

    // Skip hidden/metadata paths
    $rel = str_replace(realpath(VAULT_PATH) . '/', '', $file->getPathname());
    if (str_starts_with($rel, '.')) continue;
    if (str_contains($rel, '/.')) continue;

    // Search filter
    $base = $file->getFilename();
    if ($q && stripos($base, $q) === false) continue;

    $files[] = [
        'name'      => $base,
        'rel_path'  => $rel,
        'type'      => $ext,
        'size'      => $file->getSize(),
        'size_h'    => human_size($file->getSize()),
        'modified'  => $file->getMTime(),
        'modified_h'=> date('d M Y', $file->getMTime()),
        // Strip _sf26 suffix and date pattern for display
        'title'     => format_title($base),
        'folder'    => dirname($rel),
    ];
}

// Sort by modified desc
usort($files, fn($a, $b) => $b['modified'] - $a['modified']);

// Paginate
$total      = count($files);
$total_pages = (int)ceil($total / PAGE_SIZE);
$offset     = ($page - 1) * PAGE_SIZE;
$page_files = array_slice($files, $offset, PAGE_SIZE);

json_response([
    'files'       => $page_files,
    'page'        => $page,
    'total_pages' => $total_pages,
    'total'       => $total,
    'per_page'    => PAGE_SIZE,
    'folder'      => $folder,
    'type'        => $type,
    'q'           => $q,
]);

// ── helpers ──────────────────────────────────────────────────────────────────
function format_title(string $filename): string {
    // Remove extension
    $name = pathinfo($filename, PATHINFO_FILENAME);
    // Remove Notak suffix pattern like _06_apr_26_sf26
    $name = preg_replace('/_\d{2}_[a-z]{3}_\d{2}_sf\d+$/i', '', $name);
    // Replace underscores/hyphens with spaces
    $name = str_replace(['_', '-'], ' ', $name);
    // Title case
    return ucwords(trim($name));
}
