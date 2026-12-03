<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!current_user()) redirect(SITE_URL . '/admin/login.php');
}
function require_admin(): void {
    require_login();
    $r = current_user()['role'] ?? '';
    if ($r !== 'SUPER_ADMIN' && $r !== 'ADMIN') { http_response_code(403); exit('Forbidden'); }
}
function login_user(array $u): void {
    $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']];
}
function logout_user(): void { unset($_SESSION['user']); }
function bootstrap_admin(): void {
    // Ensure first SUPER_ADMIN exists from config (mirrors Next.js authorize bootstrap)
    try {
        $email = strtolower(trim(ADMIN_EMAIL));
        $st = db()->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
        $st->execute([$email]);
        $u = $st->fetch();
        if (!$u && strlen(ADMIN_PASSWORD) >= 8) {
            $h = password_hash(ADMIN_PASSWORD, PASSWORD_BCRYPT, ['cost' => 12]);
            $id = uid('c');
            $ins = db()->prepare('INSERT INTO users (id,name,email,password_hash,role,created_at,updated_at) VALUES (?,?,?,?,?,?,?)');
            $now = date('Y-m-d H:i:s');
            $ins->execute([$id, 'Ventron Admin', $email, $h, 'SUPER_ADMIN', $now, $now]);
        }
    } catch (Throwable $e) { /* tables may not exist yet */ }
}
