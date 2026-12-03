<?php
// Ventron diagnostics — visit https://yourdomain.com/diag.php
// Shows exactly why pages fail. DELETE this file after the site works.
header('Content-Type: text/html; charset=UTF-8');
$ok = fn($c) => $c ? '<b style="color:green">OK</b>' : '<b style="color:red">FAIL</b>';
$rows = [];
$rows[] = ['PHP version (need 8.0+)', phpversion() . ' ' . $ok(version_compare(phpversion(), '8.0', '>='))];
$rows[] = ['PDO extension', $ok(extension_loaded('pdo'))];
$rows[] = ['PDO MySQL driver', $ok(extension_loaded('pdo_mysql'))];
$rows[] = ['mod_rewrite loaded', (function_exists('apache_get_modules') ? $ok(in_array('mod_rewrite', apache_get_modules())) : 'unknown (shared hosting — clean URLs need .htaccess + AllowOverride)')];
$rows[] = ['.htaccess present', $ok(is_file(__DIR__ . '/.htaccess')) . ' <small>' . htmlspecialchars(__DIR__ . '/.htaccess') . '</small>'];

$cfg = is_file(__DIR__ . '/includes/config.php');
$rows[] = ['includes/config.php', $ok($cfg)];
$dbMsg = 'skipped';
$tables = [];
if ($cfg) {
    try {
        require_once __DIR__ . '/includes/config.php';
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . (defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4');
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $dbMsg = $ok(true) . " <small>connected to `" . htmlspecialchars(DB_NAME) . "` @ " . htmlspecialchars(DB_HOST) . " as " . htmlspecialchars(DB_USER) . "</small>";
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    } catch (Throwable $e) {
        $dbMsg = $ok(false) . ' <small>' . htmlspecialchars(substr($e->getMessage(), 0, 300)) . '</small>';
    }
}
$rows[] = ['Database connection', $dbMsg];
$rows[] = ['Tables found', (count($tables) >= 15 ? $ok(true) : $ok(false)) . ' <small>' . count($tables) . ' tables (need 15+): ' . htmlspecialchars(implode(', ', array_slice($tables, 0, 20))) . '</small>'];

$need = ['includes/header.php','includes/footer.php','includes/helpers.php','includes/db.php','includes/services-rich.php','admin/_head.php','admin/_form.php','admin/_icons.php','index.php','about.php','capabilities.php','equipment.php','contact.php','admin/projects.php','admin/industries.php'];
$missing = [];
foreach ($need as $f) if (!is_file(__DIR__ . '/' . $f)) $missing[] = $f;
$rows[] = ['Required files', ($missing ? $ok(false) . ' <small>missing: ' . htmlspecialchars(implode(', ', $missing)) . '</small>' : $ok(true))];
$rows[] = ['uploads/ writable', $ok(is_dir(__DIR__ . '/uploads') && is_writable(__DIR__ . '/uploads'))];
$rows[] = ['Server software', '<small>' . htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'unknown') . '</small>'];
$rows[] = ['HTTPS', '<small>' . ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'on' : 'off') . '</small>'];
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ventron diagnostics</title></head>
<body style="font-family:sans-serif;max-width:900px;margin:2rem auto;padding:0 1rem">
<h1>Ventron diagnostics</h1>
<p>Visit <code>/diag.php</code> on the live domain. <b>Delete this file when done.</b></p>
<table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">
<tr><th align="left">Check</th><th align="left">Result</th></tr>
<?php foreach ($rows as [$k,$v]): ?><tr><td><?= htmlspecialchars($k) ?></td><td><?= $v ?></td></tr><?php endforeach; ?>
</table>
<h2>What to do</h2>
<ol>
<li>Any <b style="color:red">FAIL</b> on PHP/MySQL/files = fix that first (cPanel → Select PHP Version needs 8.1+ with <code>pdo_mysql</code>).</li>
<li>Database FAIL = create DB + user in cPanel → import <code>database/schema.sql</code> (+ seeds) via phpMyAdmin → set credentials in <code>includes/config.php</code>.</li>
<li>If everything is OK here but <code>/capabilities</code> 404s while <code>/capabilities.php</code> works → <code>.htaccess</code> was not uploaded (File Manager hides dotfiles — enable “Show Hidden Files”) or mod_rewrite is off.</li>
</ol>
</body></html>
