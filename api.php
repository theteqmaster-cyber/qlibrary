<?php
require_once('/var/www/html/ci_guard.php');
require_once('/var/www/html/reader/bridge_core.php');

header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

define('QLIB_DATA_DIR', __DIR__ . '/data');
define('QLIB_CACHE_DIR', QLIB_DATA_DIR . '/cache');
define('QLIB_PROGRESS_DB', QLIB_DATA_DIR . '/progress.db');
define('QLIB_EXTRACTOR', __DIR__ . '/extract_book.py');

const QLIB_ALLOWED_EXTS = [
    'md', 'markdown', 'txt',
    'pdf',
    'epub', 'mobi',
    'jpg', 'jpeg', 'png', 'webp', 'gif', 'svg',
];

function ensureQlibStorage(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    foreach ([QLIB_DATA_DIR, QLIB_CACHE_DIR] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
            @chmod($dir, 0777);
        }
    }

    $isNew = !file_exists(QLIB_PROGRESS_DB);
    $pdo = new PDO('sqlite:' . QLIB_PROGRESS_DB);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA journal_mode = WAL');
    $pdo->exec('PRAGMA busy_timeout = 5000');

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reading_progress (
            book_id TEXT PRIMARY KEY,
            title TEXT NOT NULL,
            course TEXT DEFAULT '',
            book_type TEXT NOT NULL,
            spread_index INTEGER DEFAULT 0,
            total_spreads INTEGER DEFAULT 1,
            percent INTEGER DEFAULT 0,
            completed INTEGER DEFAULT 0,
            last_read_at TEXT NOT NULL
        )
    ");

    if ($isNew) {
        @chmod(QLIB_PROGRESS_DB, 0666);
    }
    return $pdo;
}

function classifyQlibBookType(string $ext): ?string {
    $e = strtolower(trim($ext));
    if (in_array($e, ['md', 'markdown', 'txt'], true)) return 'md';
    if ($e === 'pdf') return 'pdf';
    if (in_array($e, ['epub', 'mobi'], true)) return 'epub';
    if (in_array($e, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) return 'image';
    return null;
}

function runBookExtractor(string $type, string $filePath, string $cacheKey): array {
    ensureQlibStorage();
    $cacheFile = QLIB_CACHE_DIR . '/' . preg_replace('/[^a-zA-Z0-9_-]/', '', $cacheKey) . '.json';
    $srcMtime = (int)@filemtime($filePath);
    if (is_file($cacheFile) && (int)@filemtime($cacheFile) >= $srcMtime) {
        $cached = @json_decode((string)@file_get_contents($cacheFile), true);
        if (is_array($cached) && !empty($cached['ok'])) {
            return $cached;
        }
    }

    $cmd = [
        '/usr/bin/python3',
        QLIB_EXTRACTOR,
        '--type', $type,
        '--path', $filePath,
    ];
    $proc = @proc_open($cmd, [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ], $pipes);
    if (!is_resource($proc)) {
        return ['ok' => false, 'error' => 'Failed to start book extractor'];
    }
    fclose($pipes[0]);
    $out = stream_get_contents($pipes[1]);
    $err = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exit = proc_close($proc);

    $decoded = $out ? @json_decode($out, true) : null;
    if ($exit === 0 && is_array($decoded) && !empty($decoded['ok'])) {
        @file_put_contents($cacheFile, json_encode($decoded, JSON_UNESCAPED_UNICODE));
        @chmod($cacheFile, 0666);
        return $decoded;
    }
    return is_array($decoded)
        ? $decoded
        : ['ok' => false, 'error' => trim($err ?: 'Could not parse book format.')];
}

function sendJson(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? 'catalog';

if ($action === 'catalog') {
    $pdo = ensureQlibStorage();
    $all = loadUnifiedLibrary();

    // Load saved reading progress map
    $progMap = [];
    $resumeBook = null;
    foreach ($pdo->query("SELECT * FROM reading_progress ORDER BY last_read_at DESC") as $pr) {
        $progMap[$pr['book_id']] = $pr;
        if ($resumeBook === null && (int)$pr['completed'] === 0 && (int)$pr['spread_index'] > 0) {
            $resumeBook = $pr;
        }
    }

    $counts = ['all' => 0, 'md' => 0, 'pdf' => 0, 'epub' => 0, 'image' => 0];
    $courseMap = [];
    $volumes = [];

    foreach ($all as $item) {
        $bType = classifyQlibBookType((string)($item['extension'] ?? ''));
        if ($bType === null) continue;
        if (empty($item['exists']) && strpos((string)$item['id'], 'znote:') !== 0 && strpos((string)$item['id'], 'zlec:') !== 0 && strpos((string)$item['id'], 'zfocus:') !== 0 && strpos((string)$item['id'], 'ztask:') !== 0) {
            continue;
        }

        $counts['all']++;
        $counts[$bType]++;

        $courseName = (string)($item['course'] ?: 'General');
        $courseKey = (string)($item['course_key'] ?: slugifyCourseKey($courseName));
        if (!isset($courseMap[$courseKey])) {
            $courseMap[$courseKey] = ['key' => $courseKey, 'name' => $courseName, 'count' => 0];
        }
        $courseMap[$courseKey]['count']++;

        $bid = (string)$item['id'];
        $prog = $progMap[$bid] ?? null;

        $volumes[] = [
            'id'           => $bid,
            'title'        => (string)$item['title'],
            'course'       => $courseName,
            'course_key'   => $courseKey,
            'source'       => (string)$item['source'],
            'source_label' => (string)($item['source_label'] ?? $item['source']),
            'extension'    => strtolower((string)$item['extension']),
            'book_type'    => $bType,
            'size'         => (int)($item['size'] ?? 0),
            'updated_at'   => (int)($item['updated_at'] ?? 0),
            'snippet'      => (string)($item['snippet'] ?? ''),
            'progress'     => $prog ? [
                'spread_index'  => (int)$prog['spread_index'],
                'total_spreads' => (int)$prog['total_spreads'],
                'percent'       => (int)$prog['percent'],
                'completed'     => (int)$prog['completed'],
            ] : null,
        ];
    }

    $courses = array_values($courseMap);
    usort($courses, fn($a, $b) => $b['count'] <=> $a['count']);

    sendJson([
        'ok'          => true,
        'counts'      => $counts,
        'courses'     => $courses,
        'resume_book' => $resumeBook,
        'volumes'     => $volumes,
    ]);
}

if ($action === 'read_book') {
    $id = trim((string)($_GET['id'] ?? ''));
    if ($id === '') sendJson(['ok' => false, 'error' => 'Missing book id'], 400);

    $resolved = resolveUnifiedItem($id);
    if (!$resolved) sendJson(['ok' => false, 'error' => 'Book could not be located in iLearn.'], 404);

    $ext = strtolower((string)($resolved['extension'] ?? 'md'));
    $bType = classifyQlibBookType($ext);

    if ($resolved['type'] === 'virtual_md') {
        $content = (string)($resolved['content'] ?? '');
        $wc = str_word_count(strip_tags($content));
        sendJson([
            'ok'           => true,
            'id'           => $id,
            'book_type'    => 'md',
            'extension'    => 'md',
            'title'        => (string)$resolved['title'],
            'course'       => (string)$resolved['course'],
            'source'       => (string)$resolved['source'],
            'word_count'   => $wc,
            'read_minutes' => max(1, (int)ceil($wc / 200)),
            'content'      => $content,
        ]);
    }

    $filePath = (string)($resolved['path'] ?? '');
    if ($filePath === '' || !is_file($filePath) || !is_readable($filePath)) {
        sendJson(['ok' => false, 'error' => 'Book file unreadable on disk.'], 404);
    }

    if ($bType === 'md') {
        $content = (string)@file_get_contents($filePath);
        $wc = str_word_count($content);
        sendJson([
            'ok'           => true,
            'id'           => $id,
            'book_type'    => 'md',
            'extension'    => $ext,
            'title'        => (string)$resolved['title'],
            'course'       => (string)$resolved['course'],
            'source'       => (string)$resolved['source'],
            'word_count'   => $wc,
            'read_minutes' => max(1, (int)ceil($wc / 200)),
            'content'      => $content,
        ]);
    }

    if ($bType === 'epub') {
        if ($ext === 'mobi') {
            sendJson([
                'ok'    => false,
                'error' => 'Legacy DRM/MOBI binary format is not directly expandable; download a copy via iLearn or convert to EPUB.',
            ], 400);
        }
        $parsed = runBookExtractor('epub', $filePath, 'epub_' . md5($id));
        if (empty($parsed['ok'])) {
            sendJson(['ok' => false, 'error' => $parsed['error'] ?? 'Could not read EPUB.'], 500);
        }
        $wc = (int)($parsed['word_count'] ?? 0);
        sendJson([
            'ok'           => true,
            'id'           => $id,
            'book_type'    => 'epub',
            'extension'    => 'epub',
            'title'        => (string)($parsed['title'] ?: $resolved['title']),
            'author'       => (string)($parsed['author'] ?? ''),
            'course'       => (string)$resolved['course'],
            'source'       => (string)$resolved['source'],
            'word_count'   => $wc,
            'read_minutes' => max(1, (int)ceil($wc / 200)),
            'content'      => (string)($parsed['markdown'] ?? ''),
        ]);
    }

    sendJson(['ok' => false, 'error' => 'Unsupported text extraction format: ' . $ext], 400);
}

if ($action === 'pdf_text') {
    $id = trim((string)($_GET['id'] ?? ''));
    if ($id === '') sendJson(['ok' => false, 'error' => 'Missing id'], 400);

    $resolved = resolveUnifiedItem($id);
    if (!$resolved || empty($resolved['path']) || !is_file($resolved['path'])) {
        sendJson(['ok' => false, 'error' => 'PDF not found'], 404);
    }

    $parsed = runBookExtractor('pdf', (string)$resolved['path'], 'pdf_' . md5($id));
    if (empty($parsed['ok'])) {
        sendJson(['ok' => false, 'error' => $parsed['error'] ?? 'No extractable text layer in PDF.'], 422);
    }
    $wc = (int)($parsed['word_count'] ?? 0);
    sendJson([
        'ok'           => true,
        'id'           => $id,
        'title'        => (string)$resolved['title'],
        'course'       => (string)$resolved['course'],
        'source'       => (string)$resolved['source'],
        'page_count'   => (int)($parsed['page_count'] ?? 0),
        'word_count'   => $wc,
        'read_minutes' => max(1, (int)ceil($wc / 200)),
        'content'      => (string)($parsed['markdown'] ?? ''),
    ]);
}

if ($action === 'progress') {
    $pdo = ensureQlibStorage();
    $body = json_decode((string)file_get_contents('php://input'), true) ?: $_POST;
    $bookId = trim((string)($body['book_id'] ?? ''));
    if ($bookId === '') sendJson(['ok' => false, 'error' => 'Missing book_id'], 400);

    $title = substr(trim((string)($body['title'] ?? 'Untitled')), 0, 160);
    $course = substr(trim((string)($body['course'] ?? '')), 0, 120);
    $bookType = substr(trim((string)($body['book_type'] ?? 'md')), 0, 16);
    $spreadIndex = max(0, (int)($body['spread_index'] ?? 0));
    $totalSpreads = max(1, (int)($body['total_spreads'] ?? 1));
    $percent = min(100, max(0, (int)($body['percent'] ?? 0)));
    $completed = !empty($body['completed']) ? 1 : 0;
    $now = date('c');

    $pdo->prepare("
        INSERT INTO reading_progress (book_id, title, course, book_type, spread_index, total_spreads, percent, completed, last_read_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON CONFLICT(book_id) DO UPDATE SET
            title = excluded.title,
            course = excluded.course,
            spread_index = excluded.spread_index,
            total_spreads = excluded.total_spreads,
            percent = excluded.percent,
            completed = MAX(reading_progress.completed, excluded.completed),
            last_read_at = excluded.last_read_at
    ")->execute([$bookId, $title, $course, $bookType, $spreadIndex, $totalSpreads, $percent, $completed, $now]);

    sendJson(['ok' => true]);
}

if ($action === 'serve') {
    $id = trim((string)($_GET['id'] ?? ''));
    $resolved = resolveUnifiedItem($id);
    if (!$resolved || empty($resolved['path']) || !is_file($resolved['path']) || !is_readable($resolved['path'])) {
        http_response_code(404);
        echo 'Volume not found';
        exit;
    }

    $real = realpath($resolved['path']);
    if (!$real || strpos($real, '/home/mphatic/') !== 0) {
        http_response_code(403);
        echo 'Access denied';
        exit;
    }

    $ext = strtolower((string)($resolved['extension'] ?: pathinfo($real, PATHINFO_EXTENSION)));
    $mimes = [
        'pdf'  => 'application/pdf',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'epub' => 'application/epub+zip',
    ];
    $mime = $mimes[$ext] ?? 'application/octet-stream';
    $size = filesize($real);
    $fname = str_replace('"', '', $resolved['file_name'] ?: basename($real));

    header('Content-Type: ' . $mime);
    header('Content-Disposition: inline; filename="' . $fname . '"');
    header('Accept-Ranges: bytes');

    if (isset($_SERVER['HTTP_RANGE'])) {
        [, $range] = explode('=', $_SERVER['HTTP_RANGE'], 2);
        [$s, $e] = explode('-', explode(',', $range, 2)[0], 2);
        $start = ($s === '') ? 0 : intval($s);
        $end = ($e === '') ? ($size - 1) : min($size - 1, intval($e));
        if ($start > $end || $start >= $size) {
            header('HTTP/1.1 416 Requested Range Not Satisfiable');
            header("Content-Range: bytes */$size");
            exit;
        }
        $len = $end - $start + 1;
        header('HTTP/1.1 206 Partial Content');
        header("Content-Range: bytes $start-$end/$size");
        header('Content-Length: ' . $len);

        $fp = fopen($real, 'rb');
        fseek($fp, $start);
        $rem = $len;
        while ($rem > 0 && !feof($fp)) {
            if (connection_aborted()) break;
            $chunk = fread($fp, min(16384, $rem));
            if ($chunk === false || $chunk === '') break;
            echo $chunk;
            @ob_flush();
            flush();
            $rem -= strlen($chunk);
        }
        fclose($fp);
        exit;
    }

    header('Content-Length: ' . $size);
    readfile($real);
    exit;
}

sendJson(['ok' => false, 'error' => 'Unknown action'], 400);

