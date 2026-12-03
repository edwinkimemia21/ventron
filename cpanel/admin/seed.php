<?php
// One-click starter content loader (mirrors seedStarterContent). Upsert-safe.
// Runs database/seed.sql then database/seed-articles.sql (full 6 articles).
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { redirect(SITE_URL . '/admin/index.php'); }

function split_sql(string $sql): array {
    // Quote-aware splitter: only breaks on semicolons outside single-quoted strings.
    $stmts = []; $buf = ''; $inStr = false; $len = strlen($sql);
    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        if ($inStr) {
            $buf .= $ch;
            if ($ch === "'") {
                if (($sql[$i + 1] ?? '') === "'") { $buf .= "'"; $i++; } // escaped ''
                else $inStr = false;
            } elseif ($ch === "\\") { $buf .= ($sql[$i + 1] ?? ''); $i++; }
        } else {
            if ($ch === "'") { $inStr = true; $buf .= $ch; }
            elseif ($ch === ';') { $stmts[] = $buf; $buf = ''; }
            else $buf .= $ch;
        }
    }
    if (trim($buf) !== '') $stmts[] = $buf;
    return $stmts;
}

$files = [__DIR__ . '/../database/seed.sql', __DIR__ . '/../database/seed-projects.sql', __DIR__ . '/../database/seed-articles.sql'];
$ok = 0; $err = '';
try {
    foreach ($files as $sqlFile) {
        if (!is_file($sqlFile)) continue;
        $sql = file_get_contents($sqlFile);
        $sql = preg_replace('/^--[^\n]*$/m', '', $sql); // strip comment lines
        foreach (split_sql($sql) as $s) {
            $s = trim($s);
            if ($s === '') continue;
            db()->exec($s); $ok++;
        }
    }
    bootstrap_admin();
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $_SESSION['_flash']['ok'] = "Starter content loaded ($ok statements: services, industries, 7 projects, 6 articles, equipment, stats).";
} catch (Throwable $e) {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $_SESSION['_flash']['err'] = 'Seed failed partway: ' . $e->getMessage();
}
redirect(SITE_URL . '/admin/index.php');
