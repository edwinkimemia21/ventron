<?php
$section = 'industries'; $admin_title = 'Industries';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check() && ($_POST['act'] ?? '') === 'delete') {
  if (db_write(fn() => db()->prepare('DELETE FROM industries WHERE id=?')->execute([$_POST['id']]))) flash('ok', 'Industry deleted.');
  else flash('err', 'Delete failed: ' . (db_error() ?? 'unknown error'));
  redirect('/admin/industries.php');
}
$rows = db_rows('SELECT * FROM industries ORDER BY `order` ASC');
?>
<div class="space-y-6">
<?= db_banner() ?>
<?= f_page_header('Industries', count($rows) . ' industry pages', f_btn_primary('/admin/industry-edit.php', '+ New industry')) ?>
<?php if ($rows): ?>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm"><div class="divide-y divide-steel-100">
<?php foreach ($rows as $r): ?>
<div class="flex flex-wrap items-center gap-4 p-4">
  <?php if ($r['image']): ?><img src="<?= e($r['image']) ?>" alt="" class="h-12 w-20 rounded object-cover border border-steel-200"><?php else: ?><div class="h-12 w-20 rounded bg-steel-100 grid place-items-center text-[10px] font-bold text-steel-400">NO IMG</div><?php endif; ?>
  <div class="flex-1 min-w-[200px]">
    <p class="font-semibold text-navy-950"><?= e($r['name']) ?></p>
    <p class="text-xs text-steel-500 mt-0.5">/<?= e($r['slug']) ?> • <?= e(substr((string)$r['description'], 0, 90)) ?></p>
  </div>
  <div class="flex items-center gap-2">
    <?= f_btn_link('/admin/industry-edit.php?id=' . urlencode($r['id']), 'Edit') ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($r['id']) ?>"><input type="hidden" name="act" value="delete"><?= f_delete() ?></form>
  </div>
</div>
<?php endforeach; ?>
</div></div>
<?php else: ?>
<?= f_empty('No industries yet', '', f_btn_primary('/admin/industry-edit.php', '+ New industry')) ?>
<?php endif; ?>
</div>
<?php require __DIR__ . '/_foot.php'; ?>
