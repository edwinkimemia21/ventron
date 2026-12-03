<?php
$section = 'services'; $admin_title = 'Services';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check() && ($_POST['act'] ?? '') === 'delete') {
  if (db_write(fn() => db()->prepare('DELETE FROM services WHERE id=?')->execute([$_POST['id']]))) flash('ok', 'Service deleted.');
  else flash('err', 'Delete failed: ' . (db_error() ?? 'unknown error'));
  redirect('/admin/services.php');
}
$rows = db_rows('SELECT * FROM services ORDER BY `order` ASC');
?>
<div class="space-y-6">
<?= db_banner() ?>
<?= f_page_header('Services', count($rows) . ' service lines — order controls homepage display', f_btn_primary('/admin/service-edit.php', '+ New service')) ?>
<?php if ($rows): ?>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm"><div class="divide-y divide-steel-100">
<?php foreach ($rows as $s): ?>
<div class="flex flex-wrap items-center gap-4 p-4">
  <div class="grid h-11 w-11 shrink-0 place-items-center rounded-md bg-navy-950 font-condensed font-bold text-white"><?= str_pad((string)$s['order'], 2, '0', STR_PAD_LEFT) ?></div>
  <div class="flex-1 min-w-[200px]">
    <p class="font-semibold text-navy-950"><?= e($s['name']) ?></p>
    <p class="text-xs text-steel-500 mt-0.5">/<?= e($s['slug']) ?> • <?= e($s['tagline'] ?: substr((string)$s['description'], 0, 80)) ?></p>
  </div>
  <div class="flex items-center gap-2">
    <?= pill((bool)$s['published']) ?>
    <?php if ($s['featured']): ?><span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider" style="background:rgba(37,99,235,.1);color:#2563EB">★ Featured</span><?php endif; ?>
  </div>
  <div class="flex items-center gap-2">
    <?= f_btn_link('/admin/service-edit.php?id=' . urlencode($s['id']), 'Edit') ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($s['id']) ?>"><input type="hidden" name="act" value="delete"><?= f_delete() ?></form>
  </div>
</div>
<?php endforeach; ?>
</div></div>
<?php else: ?>
<?= f_empty('No services yet', '', f_btn_primary('/admin/service-edit.php', '+ New service')) ?>
<?php endif; ?>
</div>
<?php require __DIR__ . '/_foot.php'; ?>
