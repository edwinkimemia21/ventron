<?php
$section = 'jobs'; $admin_title = 'Jobs';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $id = $_POST['id'] ?? '';
  $done = false;
  if (($_POST['act'] ?? '') === 'delete') { $done = db_write(fn() => db()->prepare('DELETE FROM jobs WHERE id=?')->execute([$id])); if ($done) flash('ok', 'Role deleted.'); }
  if (($_POST['act'] ?? '') === 'toggle') {
    $done = db_write(fn() => db()->prepare('UPDATE jobs SET published=1-published WHERE id=?')->execute([$id]));
    if ($done) flash('ok', 'Role updated.');
  }
  if (!$done) flash('err', 'Database write failed: ' . (db_error() ?? 'unknown error'));
  redirect('/admin/jobs.php');
}
$rows = db_rows('SELECT j.*, (SELECT COUNT(*) FROM job_applications a WHERE a.job_id=j.id) AS apps FROM jobs j ORDER BY j.created_at DESC');
$viewApps = null; $viewTitle = '';
if (!empty($_GET['apps'])) {
  $viewTitle = (string)(db_one('SELECT title FROM jobs WHERE id=?', [$_GET['apps']])['title'] ?? '');
  $viewApps = db_rows('SELECT * FROM job_applications WHERE job_id=? ORDER BY created_at DESC', [$_GET['apps']]);
}
?>
<div class="space-y-6">
<?= db_banner() ?>
<?= f_page_header('Jobs', count($rows) . ' open roles', f_btn_primary('/admin/job-edit.php', '+ New role')) ?>
<?php if ($rows): ?>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm"><div class="divide-y divide-steel-100">
<?php foreach ($rows as $r): ?>
<div class="flex flex-wrap items-center gap-4 p-4">
  <div class="flex-1 min-w-[200px]">
    <p class="font-semibold text-navy-950"><?= e($r['title']) ?></p>
    <p class="text-xs text-steel-500 mt-0.5">/<?= e($r['slug']) ?> • <?= e($r['location']) ?> • <?= (int)$r['apps'] ?> applications</p>
  </div>
  <?= pill((bool)$r['published'], 'Open') ?>
  <div class="flex items-center gap-2">
    <a href="/admin/jobs.php?apps=<?= e($r['id']) ?>" class="inline-flex items-center px-4 py-2 text-xs font-bold uppercase tracking-widest rounded-md border border-steel-300 text-navy-900 hover:border-navy-900">Apps (<?= (int)$r['apps'] ?>)</a>
    <?= f_btn_link('/admin/job-edit.php?id=' . urlencode($r['id']), 'Edit') ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($r['id']) ?>"><input type="hidden" name="act" value="toggle"><button class="px-4 py-2 text-xs font-bold uppercase tracking-widest rounded-md border border-steel-300 hover:border-navy-900"><?= $r['published'] ? 'Close' : 'Open' ?></button></form>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($r['id']) ?>"><input type="hidden" name="act" value="delete"><?= f_delete() ?></form>
  </div>
</div>
<?php endforeach; ?>
</div></div>
<?php else: ?>
<?= f_empty('No roles yet', '', f_btn_primary('/admin/job-edit.php', '+ New role')) ?>
<?php endif; ?>
<?php if ($viewApps !== null): ?>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm p-5">
  <h2 class="font-condensed text-sm font-semibold uppercase tracking-widest text-navy-950">Applications — <?= e($viewTitle) ?> (<?= count($viewApps) ?>)</h2>
  <div class="divide-y divide-steel-100 mt-3">
  <?php foreach ($viewApps as $a): ?>
    <div class="py-3 text-sm"><b class="text-navy-950"><?= e($a['name']) ?></b> <span class="text-steel-500">(<?= e($a['email']) ?><?= $a['phone'] ? ' • ' . e($a['phone']) : '' ?>)</span>
    <?= $a['cv_url'] ? ' <a class="text-blue-700 underline font-semibold" href="' . e($a['cv_url']) . '" target="_blank">CV</a>' : '' ?>
    <?php if ($a['cover_letter']): ?><div class="text-charcoal-700 mt-1"><?= nl2br_e($a['cover_letter']) ?></div><?php endif; ?></div>
  <?php endforeach; ?>
  <?php if (!$viewApps): ?><p class="py-4 text-sm text-steel-500">No applications yet.</p><?php endif; ?>
  </div>
</div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/_foot.php'; ?>
