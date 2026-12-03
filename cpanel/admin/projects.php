<?php
$section = 'projects'; $admin_title = 'Projects';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $id = $_POST['id'] ?? '';
  $done = false;
  if (($_POST['act'] ?? '') === 'delete') { $done = db_write(fn() => db()->prepare('DELETE FROM projects WHERE id=?')->execute([$id])); if ($done) flash('ok', 'Project deleted.'); }
  elseif (($_POST['act'] ?? '') === 'toggle') {
    $f = ($_POST['field'] ?? '') === 'featured' ? 'featured' : 'published';
    $done = db_write(fn() => db()->prepare("UPDATE projects SET `$f` = 1-`$f` WHERE id=?")->execute([$id]));
    if ($done) flash('ok', 'Project updated.');
  }
  if (!$done) flash('err', 'Database write failed: ' . (db_error() ?? 'unknown error'));
  redirect('/admin/projects.php');
}
$rows = db_rows('SELECT p.*, i.name AS iname FROM projects p LEFT JOIN industries i ON i.id=p.industry_id ORDER BY p.created_at DESC LIMIT 200');
?>
<div class="space-y-6">
<?= db_banner() ?>
<?= f_page_header('Projects', count($rows) . ' case studies — featured items appear on the homepage', f_btn_primary('/admin/project-edit.php', '+ New project')) ?>
<?php if ($rows): ?>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm"><div class="divide-y divide-steel-100">
<?php foreach ($rows as $p): ?>
<div class="flex flex-wrap items-center gap-4 p-4">
  <?php if ($p['featured_image']): ?><img src="<?= e($p['featured_image']) ?>" alt="" class="h-12 w-20 rounded object-cover border border-steel-200"><?php else: ?><div class="h-12 w-20 rounded bg-steel-100 grid place-items-center text-[10px] font-bold text-steel-400">NO IMG</div><?php endif; ?>
  <div class="flex-1 min-w-[200px]">
    <p class="font-semibold text-navy-950"><?= e($p['title']) ?></p>
    <p class="text-xs text-steel-500 mt-0.5">/<?= e($p['slug']) ?> • <?= e($p['location']) ?> • <?= e($p['year']) ?> • <?= e($p['iname'] ?? 'No industry') ?></p>
  </div>
  <div class="flex items-center gap-2">
    <?= pill((bool)$p['published']) ?>
    <?php if ($p['featured']): ?><span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider" style="background:rgba(37,99,235,.1);color:#2563EB">★ Featured</span><?php endif; ?>
  </div>
  <div class="flex items-center gap-2">
    <?= f_btn_link('/admin/project-edit.php?id=' . urlencode($p['id']), 'Edit') ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($p['id']) ?>"><input type="hidden" name="act" value="toggle"><input type="hidden" name="field" value="featured"><button class="px-4 py-2 text-xs font-bold uppercase tracking-widest rounded-md border border-steel-300 hover:border-navy-900"><?= $p['featured'] ? 'Unfeature' : 'Feature' ?></button></form>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($p['id']) ?>"><input type="hidden" name="act" value="delete"><?= f_delete() ?></form>
  </div>
</div>
<?php endforeach; ?>
</div></div>
<?php else: ?>
<?= f_empty('No projects yet', 'Create your first case study', f_btn_primary('/admin/project-edit.php', '+ New project')) ?>
<?php endif; ?>
</div>
<?php require __DIR__ . '/_foot.php'; ?>
