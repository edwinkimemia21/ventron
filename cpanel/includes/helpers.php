<?php
require_once __DIR__ . '/db.php';

function e($s): string { return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8'); }
function site_url(string $p = ''): string { return SITE_URL . $p; }
function slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-') ?: 'item';
}
function uid(string $prefix = ''): string {
    // cuid-like: 25 char base36
    $t = strtolower(base_convert((string)(microtime(true)*10000), 10, 36));
    $r = strtolower(substr(bin2hex(random_bytes(9)), 0, 12));
    return substr($prefix . $t . $r, 0, 25);
}
function redirect(string $url): void { header('Location: ' . $url); exit; }
function flash(string $k, $v = null) {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if ($v === null) { $m = $_SESSION['_flash'][$k] ?? null; unset($_SESSION['_flash'][$k]); return $m; }
    $_SESSION['_flash'][$k] = $v;
}
function old(string $k, $d = ''): string { return e($_SESSION['_old'][$k] ?? $d); }
function csrf_token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): bool {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return hash_equals($_SESSION['_csrf'] ?? '', $_POST['_csrf'] ?? '');
}
// Simple IP rate-limit (file based, cPanel-safe)
function ratelimit(string $key, int $max = 10, int $window = 3600): bool {
    $dir = sys_get_temp_dir() . '/ventron_rl';
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    $f = $dir . '/' . preg_replace('/[^a-z0-9_]/i', '_', $key) . '_' . ($_SERVER['REMOTE_ADDR'] ?? 'cli');
    $now = time(); $hits = [];
    if (is_file($f)) { $hits = array_filter(array_map('intval', explode(',', (string)file_get_contents($f))), fn($t) => $now - $t < $window); }
    if (count($hits) >= $max) return false;
    $hits[] = $now; @file_put_contents($f, implode(',', $hits), LOCK_EX);
    return true;
}
function send_notification(string $to, string $subject, string $text): void {
    if (!SMTP_HOST) { error_log("[email:skipped] $subject -> $to\n$text"); return; }
    // Minimal SMTP via mail() with headers; for full SMTP auth install PHPMailer.
    // cPanel PHP mail() usually works when EMAIL_FROM is a domain mailbox.
    $headers = 'From: ' . EMAIL_FROM . "\r\n" . 'Reply-To: ' . EMAIL_FROM . "\r\n" . 'Content-Type: text/plain; charset=UTF-8';
    @mail($to, $subject, $text, $headers);
}
function setting(string $key, string $fallback = ''): string {
    try {
        $st = db()->prepare('SELECT `value` FROM site_settings WHERE `key`=? LIMIT 1');
        $st->execute([$key]);
        $v = $st->fetchColumn();
        return $v !== false ? (string)$v : $fallback;
    } catch (Throwable $e) { return $fallback; }
}
function read_minutes(string $content): int {
    return max(3, (int)round(str_word_count(strip_tags($content)) / 200));
}
// Normalize line breaks: real newlines, Windows CRLF, AND literal "\n" text
// (stored when SQL was imported with backslash escapes disabled).
function norm_nl(?string $s): string {
    $s = str_replace(["\r\n", "\r"], "\n", (string)$s);
    if (strpos($s, '\\n') !== false) $s = str_replace('\\n', "\n", $s);
    return $s;
}
function render_article_body(string $content): string {
    $content = norm_nl($content);
    // Fallback format: blank-line blocks; "## " = H2, "- " = bullets, [label](/path) = link
    $blocks = preg_split("/\n\s*\n/", trim($content));
    $html = '';
    foreach ($blocks as $b) {
        $b = trim($b); if ($b === '') continue;
        $b = preg_replace_callback('/\[([^\]]+)\]\(([^)]+)\)/', fn($m) => '<a class="text-blue-700 underline" href="' . e($m[2]) . '">' . e($m[1]) . '</a>', e($b));
        if (str_starts_with(trim($b), '## ')) { $html .= '<h2 class="font-condensed text-xl font-semibold uppercase text-navy-900 mt-8 mb-3">' . ltrim($b, '# ') . '</h2>'; }
        elseif (str_starts_with(trim($b), '- ')) {
            $html .= '<ul class="list-disc pl-6 space-y-1.5 my-4 text-charcoal-700">';
            foreach (explode("\n", $b) as $li) { $li = trim($li); if ($li === '') continue; $html .= '<li>' . ltrim($li, '- ') . '</li>'; }
            $html .= '</ul>';
        } else { $html .= '<p class="text-charcoal-700 leading-relaxed my-4">' . nl2br($b) . '</p>'; }
    }
    return $html;
}
// Local image maps (images in public_html root). Central fallback so cards,
// heroes and detail pages use the site's own photography instead of stock URLs.
function svc_image(string $slug): string {
    static $m = [
        'mechanical-engineering' => '/mechanical.jpg',
        'oil-gas-engineering' => '/oil.jpg',
        'fire-protection-engineering' => '/fire.jpg',
        'process-piping-engineering' => '/petrol-storage.jpg',
        'engineering-consultancy' => '/industrial.jpg',
        'procurement' => '/procurement.jpg',
        'project-management' => '/commercial.jpg',
        'qa-qc' => '/utilities.jpg',
    ];
    return $m[$slug] ?? '/industrial.jpg';
}
function ind_image(string $slug): string {
    static $m = [
        'oil-gas' => '/oil.jpg',
        'lpg' => '/lpg.jpg',
        'energy' => '/hero.png',
        'manufacturing' => '/industrial.jpg',
        'petroleum-storage' => '/petrol-storage.jpg',
        'commercial-infrastructure' => '/commercial.jpg',
        'utilities' => '/utilities.jpg',
        'industrial-processing' => '/mechanical.jpg',
    ];
    return $m[$slug] ?? '/industrial.jpg';
}
function eqcat_image(string $slug): string {
    static $m = [
        'pumps' => '/mechanical.jpg',
        'fire-protection-equipment' => '/fire.jpg',
        'mechanical-equipment' => '/industrial.jpg',
        'lpg-equipment' => '/lpg.jpg',
    ];
    return $m[$slug] ?? '/industrial.jpg';
}
function nl2br_e(?string $s): string { return nl2br(e(norm_nl($s ?? ''))); }

// Absolute URL for OG/Twitter images — scrapers reject root-relative paths.
function abs_url(?string $u): string {
    $u = trim((string)$u);
    if ($u === '') return SITE_URL . '/og-image.jpg';
    if (preg_match('#^https?://#i', $u)) return $u;
    if (str_starts_with($u, '//')) return 'https:' . $u;
    if (!str_starts_with($u, '/')) $u = '/' . $u;
    return SITE_URL . $u;
}
function default_keywords(): string {
    return 'Ventron Mechanical Systems, mechanical engineering Kenya, fire protection engineering Kenya,'
        . ' oil and gas engineering East Africa, LPG facility design Kenya, firewater pump sizing,'
        . ' hydraulic modelling, process and piping engineering, engineering consultancy Nairobi,'
        . ' industrial procurement Kenya, project management, QA QC inspection, petroleum storage terminals,'
        . ' tank farm piping, fire suppression systems Kenya';
}

// --- Page-specific WhatsApp messages — mirrors lib/whatsapp.ts ---
function wa_link(string $msg): string {
    return 'https://wa.me/254180707774?text=' . urlencode($msg);
}
function wa_default(): string {
    return wa_link("Hello Ventron Mechanical Systems Ltd, I'd like to discuss a project.");
}
function whatsapp_for(string $virtualPath): string {
    $rules = [
        ['/services/fire-protection', "Hello Ventron, I'd like to discuss a fire protection / firewater project (demand assessment, pumps, hydrants)."],
        ['/services/oil-gas', "Hello Ventron, I'd like to discuss an oil & gas / LPG facility project."],
        ['/services/mechanical', "Hello Ventron, I'd like to discuss a mechanical engineering scope."],
        ['/services/process-piping', "Hello Ventron, I'd like to discuss a process / piping engineering scope."],
        ['/services/engineering-consultancy', "Hello Ventron, I'd like to discuss an engineering study / audit."],
        ['/services/procurement', "Hello Ventron, I'd like to enquire about equipment procurement (pumps, valves, fire equipment)."],
        ['/services/project-management', "Hello Ventron, I'd like to discuss project management / site supervision support."],
        ['/services/qa-qc', "Hello Ventron, I'd like to discuss QA/QC / inspection services."],
        ['/services', "Hello Ventron, I'd like to discuss an engineering service."],
        ['/equipment', "Hello Ventron, I'd like to enquire about equipment (please share your BOQ/datasheet guidance)."],
        ['/projects/', "Hello Ventron, I saw a project on your website and I'd like to discuss something similar."],
        ['/projects', "Hello Ventron, I'd like to discuss a project similar to your portfolio work."],
        ['/insights/', "Hello Ventron, I read your article and I'd like to discuss applying it to our site."],
        ['/quote', "Hello Ventron, I'm requesting a quote — here are my project details: "],
        ['/contact', "Hello Ventron, I'd like to get in touch about a project."],
        ['/careers', "Hello Ventron, I'd like to enquire about career opportunities."],
        ['/job', "Hello Ventron, I'd like to enquire about career opportunities."],
    ];
    foreach ($rules as [$prefix, $msg]) {
        if ($virtualPath === $prefix || str_starts_with($virtualPath, $prefix . '/') || (str_ends_with($prefix, '/') && str_starts_with($virtualPath, $prefix))) return wa_link($msg);
    }
    foreach ($rules as [$prefix, $msg]) {
        if (str_starts_with($virtualPath, $prefix)) return wa_link($msg);
    }
    return wa_default();
}
function current_virtual_path(): string {
    $script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php');
    $slug = trim($_GET['slug'] ?? '');
    return match ($script) {
        'index' => '/',
        'service' => '/services/' . $slug,
        'project' => '/projects/' . $slug,
        'article' => '/insights/' . $slug,
        'equipment-item' => '/equipment/' . $slug,
        default => '/' . $script,
    };
}

// --- Shared sections — mirror Breadcrumb / SectionHeading / CTASection ---
function breadcrumb(array $items): string {
    $h = '<nav class="flex flex-wrap items-center gap-1.5 text-xs font-bold uppercase tracking-widest" aria-label="Breadcrumb">';
    foreach ($items as $i => [$label, $href]) {
        $h .= '<span class="flex items-center gap-1.5">';
        if ($i > 0) $h .= '<span class="text-steel-400">›</span>';
        $h .= $href ? '<a href="' . e($href) . '" class="text-steel-300 hover:text-white transition">' . e($label) . '</a>' : '<span class="text-white" aria-current="page">' . e($label) . '</span>';
        $h .= '</span>';
    }
    return $h . '</nav>';
}
function page_hero(string $title, string $sub, array $crumbs, string $img = '/hero.png'): string {
    return '<section class="bg-navy-950 relative overflow-hidden">'
        . '<img src="' . e($img) . '" alt="" aria-hidden class="absolute inset-0 h-full w-full object-cover opacity-60">'
        . '<div class="absolute inset-0 bg-gradient-to-r from-navy-950/95 via-navy-950/60 to-navy-950/15"></div>'
        . '<div class="relative mx-auto max-w-7xl px-4 md:px-6 py-14">'
        . breadcrumb($crumbs)
        . '<h1 class="font-condensed mt-4 text-4xl md:text-5xl font-semibold uppercase text-white tracking-wide">' . e($title) . '</h1>'
        . '<p class="mt-3 max-w-2xl text-steel-200">' . e($sub) . '</p>'
        . '</div></section>';
}
function section_heading(string $kicker, string $title, string $text = '', bool $dark = false): string {
    $t = $dark ? 'text-white' : 'text-navy-900';
    return '<p class="text-xs font-bold uppercase tracking-widest ' . ($dark ? 'text-accent-light' : 'text-accent') . '">' . e($kicker) . '</p>'
        . '<h2 class="font-condensed text-3xl font-semibold uppercase ' . $t . ' mt-2">' . e($title) . '</h2>'
        . ($text ? '<p class="mt-3 ' . ($dark ? 'text-steel-200' : 'text-charcoal-700') . ' max-w-3xl">' . e($text) . '</p>' : '');
}
function cta_section(?string $title = null, ?string $text = null): string {
    $title ??= 'Stop Guessing. Get It Engineered.';
    $text ??= 'Send drawings, BOQs or site photos — get a scoped proposal with deliverables, timeline and fee within 2 business days.';
    return '<section class="bg-accent relative overflow-hidden">'
        . '<div class="absolute inset-0 bg-gradient-to-r from-accent-dark/60 via-transparent to-accent-dark/60" aria-hidden></div>'
        . '<div class="relative mx-auto max-w-7xl px-4 md:px-6 py-14 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">'
        . '<div><h2 class="font-condensed text-3xl md:text-4xl font-semibold uppercase text-white tracking-wide">' . e($title) . '</h2>'
        . '<p class="mt-2 text-white/90 max-w-2xl">' . e($text) . '</p></div>'
        . '<div class="flex flex-wrap gap-3 shrink-0">'
        . '<a href="/quote" class="bg-navy-950 text-white font-bold px-7 py-3.5 hover:bg-charcoal-900">Discuss Your Project →</a>'
        . '<a href="' . e(wa_default()) . '" target="_blank" rel="noopener" class="border-2 border-white text-white font-bold px-7 py-3 hover:bg-white hover:text-accent">WhatsApp Us</a>'
        . '</div></div></section>';
}

// Status pill — mirrors components/admin/ui.tsx Pill (string statuses + boolean Live/Draft)
function pill($v, string $live = 'Live'): string {
    if (is_bool($v)) {
        $bg = $v ? 'background:#D1FAE5;color:#065F46' : 'background:#E8EBEE;color:#2F343D';
        $dot = $v ? 'background:#059669' : 'background:#9AA5B1';
        $txt = $v ? $live : 'Draft';
        return '<span style="' . $bg . ';display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:9999px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em"><span style="' . $dot . ';height:6px;width:6px;border-radius:9999px;display:inline-block"></span>' . e($txt) . '</span>';
    }
    $map = [
        'NEW' => 'background:#DBEAFE;color:#1E40AF',
        'CONTACTED' => 'background:#FEF3C7;color:#92400E',
        'QUOTED' => 'background:#EDE9FE;color:#5B21B6',
        'WON' => 'background:#D1FAE5;color:#065F46',
        'COMPLETED' => 'background:#D1FAE5;color:#065F46',
        'ONGOING' => 'background:#DBEAFE;color:#1E40AF',
        'DESIGN' => 'background:#FEF3C7;color:#92400E',
        'LOST' => 'background:#E8EBEE;color:#2F343D',
        'CONCEPT' => 'background:#E8EBEE;color:#2F343D',
        'ARCHIVED' => 'background:#E8EBEE;color:#6B7785',
    ];
    $s = (string)($v ?? '—');
    $style = $map[strtoupper($s)] ?? 'background:#E8EBEE;color:#2F343D';
    return '<span style="' . $style . ';display:inline-flex;padding:4px 10px;border-radius:9999px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em">' . e($s) . '</span>';
}
function page_header(string $title, string $sub = '', string $action = ''): string {
    return '<div class="flex flex-wrap items-start justify-between gap-4"><div>'
        . '<h1 class="font-condensed" style="font-size:1.875rem;font-weight:600;text-transform:uppercase;letter-spacing:.02em;color:#071A3E">' . e($title) . '</h1>'
        . ($sub ? '<p class="text-sm" style="color:#4A5560;margin-top:4px">' . e($sub) . '</p>' : '')
        . '</div>' . $action . '</div>';
}
