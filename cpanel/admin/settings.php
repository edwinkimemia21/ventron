<?php
$section = 'settings'; $admin_title = 'Settings';
require __DIR__ . '/_head.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $done = true;
  if (($_POST['act'] ?? '') === 'settings') {
    $done = db_write(function () {
      foreach (['hero_title','hero_subtitle'] as $k) {
        $v = trim($_POST[$k] ?? '');
        $id = 'ss_' . substr(md5($k),0,8);
        db()->prepare('INSERT INTO site_settings (id,`key`,`value`) VALUES (?,?,?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)')->execute([$id,$k,$v]);
      }
    });
    flash($done ? 'ok' : 'err', $done ? 'Settings saved.' : 'Save failed: ' . (db_error() ?? 'unknown error'));
  }
  if (($_POST['act'] ?? '') === 'password') {
    $p1 = $_POST['p1'] ?? ''; $p2 = $_POST['p2'] ?? '';
    if (strlen($p1) < 8 || $p1 !== $p2) flash('err','Password must be 8+ chars and match.');
    else {
      $done = db_write(fn() => db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash($p1, PASSWORD_BCRYPT, ['cost'=>12]), $user['id']]));
      flash($done ? 'ok' : 'err', $done ? 'Password changed. Update includes/config.php ADMIN_PASSWORD too.' : 'Save failed: ' . (db_error() ?? 'unknown error'));
    }
  }
  if (($_POST['act'] ?? '') === 'stat') {
    $done = db_write(function () {
      if (!empty($_POST['id'])) db()->prepare('UPDATE statistics SET label=?,value=?,suffix=?,`order`=? WHERE id=?')->execute([$_POST['label'],$_POST['value'],$_POST['suffix']??'',(int)$_POST['order'],$_POST['id']]);
      else db()->prepare('INSERT INTO statistics (id,label,value,suffix,`order`) VALUES (?,?,?,?,?)')->execute([uid('c'),$_POST['label'],$_POST['value'],$_POST['suffix']??'',(int)$_POST['order']]);
    });
    flash($done ? 'ok' : 'err', $done ? 'Stat saved.' : 'Save failed: ' . (db_error() ?? 'unknown error'));
  }
  redirect('/admin/settings.php');
}
$heroT = setting('hero_title'); $heroS = setting('hero_subtitle');
$stats = db_rows('SELECT * FROM statistics ORDER BY `order` ASC');
$users = db_rows('SELECT id,name,email,role,created_at FROM users ORDER BY created_at');
?>
<?= db_banner() ?>
<h1 class="font-condensed text-2xl font-bold uppercase">Settings</h1>
<form method="post" class="bg-white border rounded-md p-6 mt-4 max-w-2xl grid gap-3"><?= csrf_field() ?><input type="hidden" name="act" value="settings">
<h2 class="font-bold text-sm uppercase">Homepage hero</h2>
<label class="text-xs font-bold uppercase">Hero title<input name="hero_title" value="<?= e($heroT) ?>" class="mt-1 w-full border px-3 py-2 text-sm font-normal"></label>
<label class="text-xs font-bold uppercase">Hero subtitle<textarea name="hero_subtitle" rows="3" class="mt-1 w-full border px-3 py-2 text-sm font-normal"><?= e($heroS) ?></textarea></label>
<button class="bg-navy-900 text-white text-sm font-bold px-6 py-3 uppercase w-fit">Save settings</button></form>

<div class="bg-white border rounded-md p-6 mt-4 max-w-2xl"><h2 class="font-bold text-sm uppercase">Statistics</h2>
<?php foreach ($stats as $s): ?><form method="post" class="flex gap-2 mt-2 text-sm"><?= csrf_field() ?><input type="hidden" name="act" value="stat"><input type="hidden" name="id" value="<?= e($s['id']) ?>">
<input name="label" value="<?= e($s['label']) ?>" class="border px-2 py-1 flex-1"><input name="value" value="<?= e($s['value']) ?>" class="border px-2 py-1 w-20"><input name="suffix" value="<?= e($s['suffix']) ?>" class="border px-2 py-1 w-14"><input name="order" type="number" value="<?= (int)$s['order'] ?>" class="border px-2 py-1 w-16"><button class="bg-navy-900 text-white text-xs font-bold px-3 uppercase">Save</button></form><?php endforeach; ?>
<form method="post" class="flex gap-2 mt-3 text-sm"><?= csrf_field() ?><input type="hidden" name="act" value="stat"><input name="label" required placeholder="Label" class="border px-2 py-1 flex-1"><input name="value" required placeholder="120" class="border px-2 py-1 w-20"><input name="suffix" placeholder="+" class="border px-2 py-1 w-14"><input name="order" type="number" value="5" class="border px-2 py-1 w-16"><button class="bg-accent text-white text-xs font-bold px-3 uppercase">Add</button></form></div>

<form method="post" class="bg-white border rounded-md p-6 mt-4 max-w-2xl grid gap-3"><?= csrf_field() ?><input type="hidden" name="act" value="password">
<h2 class="font-bold text-sm uppercase">Change my password</h2>
<input name="p1" type="password" required placeholder="New password (8+ chars)" class="border px-3 py-2 text-sm">
<input name="p2" type="password" required placeholder="Confirm" class="border px-3 py-2 text-sm">
<button class="bg-navy-900 text-white text-sm font-bold px-6 py-3 uppercase w-fit">Change password</button></form>

<div class="bg-white border rounded-md p-6 mt-4 max-w-2xl"><h2 class="font-bold text-sm uppercase">Users</h2>
<?php foreach ($users as $u): ?><div class="text-sm border-b py-2"><b><?= e($u['name']) ?></b> <?= e($u['email']) ?> <span class="text-steel-500"><?= e($u['role']) ?></span></div><?php endforeach; ?></div>
<?php require __DIR__ . '/_foot.php'; ?>
