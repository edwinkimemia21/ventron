<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
bootstrap_admin();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = strtolower(trim($_POST['email'] ?? ''));
  $pass = $_POST['password'] ?? '';
  try {
    $st = db()->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
    $st->execute([$email]); $u = $st->fetch();
    // Bootstrap first login from config (mirrors Next.js)
    if (!$u && $email === strtolower(trim(ADMIN_EMAIL)) && $pass === ADMIN_PASSWORD && strlen($pass) >= 8) {
      $h = password_hash($pass, PASSWORD_BCRYPT, ['cost'=>12]);
      $id = uid('c'); $now = date('Y-m-d H:i:s');
      db()->prepare('INSERT INTO users (id,name,email,password_hash,role,created_at,updated_at) VALUES (?,?,?,?,?,?,?)')->execute([$id,'Ventron Admin',$email,$h,'SUPER_ADMIN',$now,$now]);
      $u = ['id'=>$id,'name'=>'Ventron Admin','email'=>$email,'role'=>'SUPER_ADMIN'];
    }
    if ($u && password_verify($pass, $u['password_hash'])) { login_user($u); redirect(SITE_URL . '/admin/index.php'); }
    else $err = 'Invalid email or password.';
  } catch (Throwable $e) { $err = 'Database unreachable. Import database/schema.sql first.'; }
}
?><!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin login | Ventron</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-navy-950 min-h-screen grid place-items-center p-4" style="background:#071A3E">
<form method="post" class="bg-white rounded-lg p-8 w-full max-w-sm shadow-2xl">
<h1 class="font-bold uppercase tracking-widest text-navy-900">Ventron Admin</h1>
<p class="text-xs text-gray-500 mt-1">Sign in with ADMIN_EMAIL / ADMIN_PASSWORD</p>
<?php if ($err): ?><p class="text-sm text-red-700 bg-red-50 border border-red-200 rounded px-3 py-2 mt-4"><?= htmlspecialchars($err) ?></p><?php endif; ?>
<label class="block text-xs font-bold uppercase mt-5">Email<input name="email" type="email" required class="mt-1 w-full border px-3 py-2.5 text-sm"></label>
<label class="block text-xs font-bold uppercase mt-3">Password<input name="password" type="password" required class="mt-1 w-full border px-3 py-2.5 text-sm"></label>
<button class="mt-5 w-full bg-blue-600 text-white font-bold py-3 text-sm uppercase">Sign in</button>
<a href="/" class="block text-center text-xs mt-4 text-gray-500">← Back to site</a>
</form></body></html>
