<?php
// PDO singleton
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $opts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
    return $pdo;
}

function db_ok(): bool {
    try { db()->query('SELECT 1'); return true; }
    catch (Throwable $e) { return false; }
}

// DB-safe fetch: returns [] / null and records the error instead of fataling the page.
function db_rows(string $sql, array $params = []): array {
    try { $st = db()->prepare($sql); $st->execute($params); return $st->fetchAll(); }
    catch (Throwable $e) { $GLOBALS['db_error'] = $e->getMessage(); return []; }
}
function db_one(string $sql, array $params = []): ?array {
    try { $st = db()->prepare($sql); $st->execute($params); $r = $st->fetch(); return $r === false ? null : $r; }
    catch (Throwable $e) { $GLOBALS['db_error'] = $e->getMessage(); return null; }
}
// DB-safe write: true on success, false + recorded error on failure.
function db_write(callable $fn): bool {
    try { $fn(); return true; }
    catch (Throwable $e) { $GLOBALS['db_error'] = $e->getMessage(); return false; }
}
function db_error(): ?string { return $GLOBALS['db_error'] ?? null; }
function db_banner(): string {
    $e = db_error();
    if (!$e) return '';
    return '<div class="bg-red-50 border border-red-300 rounded-lg p-5 mb-4"><b class="text-red-800 uppercase text-sm">Database unreachable</b>'
        . '<p class="text-sm text-red-700 mt-1">Import <code>database/schema.sql</code> (+ seeds) via phpMyAdmin and check <code>includes/config.php</code> (DB_HOST/DB_NAME/DB_USER/DB_PASS). Technical: ' . htmlspecialchars(substr($e, 0, 200), ENT_QUOTES, 'UTF-8') . '</p></div>';
}
