<?php
require_once('/var/www/html/ci_guard.php');

/**
 * api/search.php
 * Full-text search across all .md and .pdf filenames in StudyVault.
 *
 * Query params:
 *   q    - search term
 *   type - 'md' | 'pdf' | '' (all)
 *   page - page number
 */
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

$q    = trim($_GET['q']    ?? '');
$type = strtolower(trim($_GET['type'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));

if (strlen($q) < 2) {
    json_response(['error' => 'Query too short', 'files' => []], 400);
}

$vault = realpath(VAULT_PATH);
$files = [];

$iter = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($vault, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
);

foreach ($iter as $file) {
    if (!$file->isFile()) continue;
    $ext = strtolower($file->getExtension());
    if (!in_array($ext, ALLOWED_EXT)) continue;
    if ($type && $ext !== $type) continue;

    $rel = str_replace($vault . '/', '', $file->getPathname());
    if (str_starts_with($rel, '.') || str_contains($rel, '/.')) continue;

    $base = $file->getFilename();
    $title = format_title_search($base);

    // Search in filename and title
    if (stripos($base, $q) === false && stripos($title, $q) === false) continue;

    $files[] = [
        'name'      => $base,
        'rel_path'  => $rel,
        'type'      => $ext,
        'size_h'    => human_size($file->getSize()),
        'modified'  => $file->getMTime(),
        'modified_h'=> date('d M Y', $file->getMTime()),
        'title'     => $title,
        'folder'    => dirname($rel),
    ];
}

usort($files, fn($a, $b) => $b['modified'] - $a['modified']);

$total       = count($files);
$total_pages = max(1, (int)ceil($total / PAGE_SIZE));
$offset      = ($page - 1) * PAGE_SIZE;
$page_files  = array_slice($files, $offset, PAGE_SIZE);

json_response([
    'files'       => $page_files,
    'page'        => $page,
    'total_pages' => $total_pages,
    'total'       => $total,
    'q'           => $q,
]);

function format_title_search(string $filename): string {
    $name = pathinfo($filename, PATHINFO_FILENAME);
    $name = preg_replace('/_\d{2}_[a-z]{3}_\d{2}_sf\d+$/i', '', $name);
    $name = str_replace(['_', '-'], ' ', $name);
    return ucwords(trim($name));
}
