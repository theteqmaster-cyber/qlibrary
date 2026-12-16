<?php
require_once('/var/www/html/ci_guard.php');

/**
 * api/read.php
 * Reads and returns a file's content.
 *
 * Query params:
 *   path - relative path inside StudyVault
 *
 * For .md  → returns rendered HTML (simple markdown → HTML conversion)
 * For .pdf → streams the binary with proper headers
 */
require_once __DIR__ . '/config.php';

$rel = isset($_GET['path']) ? trim($_GET['path']) : '';
if (!$rel) {
    json_response(['error' => 'No path specified'], 400);
}

$real = safe_path($rel);
if (!$real || !is_file($real)) {
    json_response(['error' => 'File not found'], 404);
}

$ext = strtolower(pathinfo($real, PATHINFO_EXTENSION));
if ($ext === '') $ext = 'file';
// ── PDF: stream directly ──────────────────────────────────────────────────
if ($ext === 'pdf') {
    $size = filesize($real);
    header('Content-Type: application/pdf');
    header('Content-Length: ' . $size);
    header('Content-Disposition: inline; filename="' . basename($real) . '"');
    header('Cache-Control: public, max-age=3600');
    header('X-Content-Type-Options: nosniff');
    readfile($real);
    exit;
}

// ── Markdown: convert to HTML ─────────────────────────────────────────────
if ($ext === 'md') {
    header('Content-Type: application/json; charset=UTF-8');
    header('Access-Control-Allow-Origin: *');
    $raw  = file_get_contents($real);
    $html = markdown_to_html($raw);
    echo json_encode([
        'html'     => $html,
        'raw'      => $raw,
        'filename' => basename($real),
        'path'     => $rel,
        'modified' => date('d M Y H:i', filemtime($real)),
        'size_h'   => human_size(filesize($real)),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Other files: open in system app ───────────────────────────────────────
exec('xdg-open ' . escapeshellarg($real) . ' > /dev/null 2>&1 &');
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
echo json_encode(['success' => true, 'message' => 'Opened in external app']);
exit;

// ── Lightweight Markdown → HTML (no external deps) ───────────────────────
function markdown_to_html(string $md): string {
    $lines   = explode("\n", $md);
    $html    = '';
    $in_code = false;
    $in_list = false;
    $in_ol   = false;
    $in_blockquote = false;

    foreach ($lines as $line) {
        $raw = $line;
        $t   = rtrim($line);

        // Fenced code blocks
        if (preg_match('/^```(.*)$/', $t, $m)) {
            if (!$in_code) {
                $lang    = htmlspecialchars($m[1]);
                $html   .= "<pre><code class=\"lang-{$lang}\">";
                $in_code = true;
            } else {
                $html   .= "</code></pre>\n";
                $in_code = false;
            }
            continue;
        }
        if ($in_code) {
            $html .= htmlspecialchars($raw) . "\n";
            continue;
        }

        // Close list if needed
        if ($in_list && !preg_match('/^(\s*[-*+]\s)/', $t)) {
            $html .= "</ul>\n"; $in_list = false;
        }
        if ($in_ol && !preg_match('/^\d+\.\s/', $t)) {
            $html .= "</ol>\n"; $in_ol = false;
        }
        if ($in_blockquote && !preg_match('/^>/', $t)) {
            $html .= "</blockquote>\n"; $in_blockquote = false;
        }

        if ($t === '') { $html .= "<br>\n"; continue; }

        // Headings
        if (preg_match('/^(#{1,6})\s+(.+)$/', $t, $m)) {
            $lvl   = strlen($m[1]);
            $html .= "<h{$lvl}>" . inline_md($m[2]) . "</h{$lvl}>\n";
            continue;
        }

        // Horizontal rule
        if (preg_match('/^[-*_]{3,}$/', $t)) {
            $html .= "<hr>\n"; continue;
        }

        // Blockquote
        if (preg_match('/^>\s?(.*)$/', $t, $m)) {
            if (!$in_blockquote) { $html .= "<blockquote>"; $in_blockquote = true; }
            $html .= inline_md($m[1]) . "\n";
            continue;
        }

        // Unordered list
        if (preg_match('/^(\s*[-*+]\s)(.+)$/', $t, $m)) {
            if (!$in_list) { $html .= "<ul>"; $in_list = true; }
            $html .= "<li>" . inline_md($m[2]) . "</li>\n";
            continue;
        }

        // Ordered list
        if (preg_match('/^\d+\.\s(.+)$/', $t, $m)) {
            if (!$in_ol) { $html .= "<ol>"; $in_ol = true; }
            $html .= "<li>" . inline_md($m[1]) . "</li>\n";
            continue;
        }

        // Paragraph
        $html .= "<p>" . inline_md($t) . "</p>\n";
    }

    // Close open tags
    if ($in_code)       $html .= "</code></pre>\n";
    if ($in_list)       $html .= "</ul>\n";
    if ($in_ol)         $html .= "</ol>\n";
    if ($in_blockquote) $html .= "</blockquote>\n";

    return $html;
}

function inline_md(string $t): string {
    // Escape HTML first for safety
    $t = htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    // Bold+italic
    $t = preg_replace('/\*\*\*(.+?)\*\*\*/', '<strong><em>$1</em></strong>', $t);
    // Bold
    $t = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $t);
    $t = preg_replace('/__(.+?)__/', '<strong>$1</strong>', $t);
    // Italic
    $t = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $t);
    $t = preg_replace('/_(.+?)_/', '<em>$1</em>', $t);
    // Strikethrough
    $t = preg_replace('/~~(.+?)~~/', '<del>$1</del>', $t);
    // Inline code
    $t = preg_replace('/`(.+?)`/', '<code>$1</code>', $t);
    // Links
    $t = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2" target="_blank" rel="noopener">$1</a>', $t);
    return $t;
}
