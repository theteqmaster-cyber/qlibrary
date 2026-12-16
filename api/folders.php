<?php
require_once('/var/www/html/ci_guard.php');

/**
 * api/folders.php
 * Returns the folder tree from StudyVault (top-level folders + sub-type counts).
 */
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

$vault = realpath(VAULT_PATH);
if (!$vault || !is_dir($vault)) {
    json_response(['error' => 'Vault not found'], 404);
}

$folders = [];
$iter = new DirectoryIterator($vault);

foreach ($iter as $item) {
    if ($item->isDot() || !$item->isDir()) continue;
    $name = $item->getFilename();
    // Skip hidden / system dirs
    if ($name[0] === '.') continue;

    $folder_path = $item->getPathname();
    $sub_dirs = [];
    $total_md  = 0;
    $total_pdf = 0;

    // Scan sub-folders (Notes, PDFs, Slides, etc.)
    $sub_iter = new DirectoryIterator($folder_path);
    foreach ($sub_iter as $sub) {
        if ($sub->isDot() || !$sub->isDir()) continue;
        $sub_name = $sub->getFilename();
        if ($sub_name[0] === '.') continue;

        $counts = ['md' => 0, 'pdf' => 0];
        $file_iter = new DirectoryIterator($sub->getPathname());
        foreach ($file_iter as $f) {
            if (!$f->isFile()) continue;
            $ext = strtolower($f->getExtension());
            if ($ext === 'md')  $counts['md']++;
            if ($ext === 'pdf') $counts['pdf']++;
        }
        $total_md  += $counts['md'];
        $total_pdf += $counts['pdf'];
        $sub_dirs[] = [
            'name'  => $sub_name,
            'md'    => $counts['md'],
            'pdf'   => $counts['pdf'],
        ];
    }

    // Also scan root-level files in the folder itself
    $root_iter = new DirectoryIterator($folder_path);
    foreach ($root_iter as $f) {
        if (!$f->isFile()) continue;
        $ext = strtolower($f->getExtension());
        if ($ext === 'md')  $total_md++;
        if ($ext === 'pdf') $total_pdf++;
    }

    $folders[] = [
        'name'     => $name,
        'total_md' => $total_md,
        'total_pdf'=> $total_pdf,
        'total'    => $total_md + $total_pdf,
        'sub_dirs' => $sub_dirs,
    ];
}

// Sort alphabetically
usort($folders, fn($a, $b) => strcasecmp($a['name'], $b['name']));

json_response(['folders' => $folders, 'vault' => $vault]);
