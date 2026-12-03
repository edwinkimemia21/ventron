<?php
$section = 'equipment'; $admin_title = 'Equipment';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $done = false;
  if (($_POST['act'] ?? '') === 'delete') { $done = db_write(fn() => db()->prepare('DELETE FROM equipment WHERE id=?')->execute([$_POST['id']])); if ($done) flash('ok', 'Item deleted.'); }
  if (($_POST['act'] ?? '') === 'cat') {
    $done = db_write(function () {
      if (!empty($_POST['id'])) db()->prepare('UPDATE equipment_categories SET name=?,slug=?,description=? WHERE id=?')->execute([$_POST['name'], slugify($_POST['name']), $_POST['description'] ?? '', $_POST['id']]);
      else db()->prepare('INSERT INTO equipment_categories (id,name,slug,description) VALUES (?,?,?,?)')->execute([uid('c'), $_POST['name'], slugify($_POST['name']), $_POST['description'] ?? '']);
    });
    if ($done) flash('ok', 'Category saved.');
  }
  if (!$done) flash('err', 'Database write failed: ' . (db_error() ?? 'unknown error'));
  redirect('/admin/equipment.php');
}
$items = db_rows('SELECT e.*, c.name AS cat FROM equipment e LEFT JOIN equipment_categories c ON c.id=e.category_id ORDER BY e.name');
$cats = db_rows('SELECT * FROM equipment_categories ORDER BY name');
?>
<div class="space-y-6">
<?= db_banner() ?>
<?= f_page_header('Equipment', count($items) . ' items', f_btn_primary('/admin/equipment-edit.php', '+ New item')) ?>
<?php if ($items): ?>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm"><div class="divide-y divide-steel-100">
<?php foreach ($items as $r): ?>
<div class="flex flex-wrap items-center gap-4 p-4">
  <?php if ($r['image']): ?><img src="<?= e($r['image']) ?>" alt="" class="h-12 w-20 rounded object-cover border border-steel-200"><?php else: ?><div class="h-12 w-20 rounded bg-steel-100 grid place-items-center text-[10px] font-bold text-steel-400">NO IMG</div><?php endif; ?>
  <div class="flex-1 min-w-[200px]">
    <p class="font-semibold text-navy-950"><?= e($r['name']) ?></p>
    <p class="text-xs text-steel-500 mt-0.5">/<?= e($r['slug']) ?> • <?= e($r['cat'] ?? 'No category') ?></p>
  </div>
  <?= pill((bool)$r['published']) ?>
  <div class="flex items-center gap-2">
    <?= f_btn_link('/admin/equipment-edit.php?id=' . urlencode($r['id']), 'Edit') ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($r['id']) ?>"><input type="hidden" name="act" value="delete"><?= f_delete() ?></form>
  </div>
</div>
<?php endforeach; ?>
</div></div>
<?php else: ?>
<?= f_empty('No equipment yet', '', f_btn_primary('/admin/equipment-edit.php', '+ New item')) ?>
<?php endif; ?>
<h2 class="font-condensed text-sm font-semibold uppercase tracking-widest text-navy-950">Categories</h2>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm divide-y divide-steel-100"><?php foreach ($cats as $c): ?><div class="p-3 px-4 text-sm"><b class="text-navy-950"><?= e($c['name']) ?></b> <span class="text-steel-500">/<?= e($c['slug']) ?></span></div><?php endforeach; ?></div>
<form method="post" class="bg-white border border-steel-200 rounded-lg shadow-sm p-4 flex gap-2"><?= csrf_field() ?><input type="hidden" name="act" value="cat"><input name="name" required placeholder="New category name" class="flex-1 border border-steel-300 rounded-md px-3 py-2 text-sm"><button class="bg-navy-900 text-white text-xs font-bold px-4 uppercase rounded-md">Add</button></form>
</div>
<?php require __DIR__ . '/_foot.php'; ?>
