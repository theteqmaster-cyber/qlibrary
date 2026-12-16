<?php
require_once('/var/www/html/ci_guard.php');

/**
 * api/stats.php
 * Returns aggregate counts for the dashboard header.
 */
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

$vault = realpath(VAULT_PATH);
$stats = ['md' => 0, 'pdf' => 0, 'folders' => 0, 'total_size' => 0];

if ($vault && is_dir($vault)) {
    $dir_iter = new DirectoryIterator($vault);
    foreach ($dir_iter as $item) {
        if ($item->isDot() || !$item->isDir()) continue;
        if ($item->getFilename()[0] === '.') continue;
        $stats['folders']++;
    }

    $file_iter = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($vault, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($file_iter as $f) {
        if (!$f->isFile()) continue;
        $ext = strtolower($f->getExtension());
        if ($ext === 'md')  { $stats['md']++;  $stats['total_size'] += $f->getSize(); }
        if ($ext === 'pdf') { $stats['pdf']++; $stats['total_size'] += $f->getSize(); }
    }
}

$stats['total']      = $stats['md'] + $stats['pdf'];
$stats['total_size_h'] = human_size($stats['total_size']);

json_response($stats);
