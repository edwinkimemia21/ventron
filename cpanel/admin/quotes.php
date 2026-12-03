<?php
$section = 'quotes'; $admin_title = 'Quotes';
require __DIR__ . '/_head.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $id = $_POST['id'] ?? '';
  $done = false;
  if (($_POST['act'] ?? '') === 'status' && in_array($_POST['status'] ?? '', ['NEW','CONTACTED','QUOTED','WON','LOST','ARCHIVED'])) {
    $done = db_write(fn() => db()->prepare('UPDATE quote_requests SET status=? WHERE id=?')->execute([$_POST['status'], $id]));
    if ($done) flash('ok', 'Quote updated.');
  } elseif (($_POST['act'] ?? '') === 'delete') {
    $done = db_write(fn() => db()->prepare('DELETE FROM quote_requests WHERE id=?')->execute([$id]));
    if ($done) flash('ok', 'Quote deleted.');
  }
  if (!$done) flash('err', 'Database write failed: ' . (db_error() ?? 'unknown error'));
  redirect('/admin/quotes.php');
}
$rows = db_rows('SELECT * FROM quote_requests ORDER BY created_at DESC LIMIT 200');
?>
<?= db_banner() ?>
<?= page_header('Quote requests', count($rows) . ' total.') ?>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm mt-6 divide-y divide-steel-100">
<?php foreach ($rows as $r):
  $atts = db_rows('SELECT * FROM quote_attachments WHERE quote_request_id=?', [$r['id']]);
?>
<div class="p-4 px-5 text-sm">
<div class="flex flex-col md:flex-row justify-between gap-3">
<div><b class="text-navy-900"><?= e($r['name']) ?></b> <span class="text-steel-500">(<?= e($r['email']) ?> • <?= e($r['phone']) ?> • <?= e($r['created_at']) ?>)</span> <?= pill($r['status']) ?>
<div class="mt-1"><span class="font-semibold"><?= e($r['service']) ?></span> — <?= e(substr($r['description'],0,220)) ?></div>
<?php if ($atts): ?><div class="text-xs mt-1">Attachments: <?php foreach ($atts as $a): ?><a class="text-blue-700 underline" href="<?= e($a['file_url']) ?>" target="_blank"><?= e($a['file_name']) ?></a> <?php endforeach; ?></div><?php endif; ?></div>
<div class="flex gap-2 items-start shrink-0">
<form method="post" class="flex gap-2"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($r['id']) ?>"><input type="hidden" name="act" value="status">
<select name="status" class="border border-steel-300 rounded-md text-xs font-semibold px-2 py-1.5 bg-white"><?php foreach (['NEW','CONTACTED','QUOTED','WON','LOST','ARCHIVED'] as $s): ?><option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select>
<button class="bg-navy-900 text-white text-xs font-bold px-3 py-2 uppercase rounded-md">Save</button></form>
<form method="post" onsubmit="return confirm('Delete this item? This cannot be undone.')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($r['id']) ?>"><input type="hidden" name="act" value="delete"><button class="inline-flex items-center px-4 py-2 text-xs font-bold uppercase tracking-widest rounded-md border border-red-300 text-red-700 hover:bg-red-50">Delete</button></form>
</div></div></div>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="border border-dashed border-steel-300 rounded-lg p-10 text-center m-4"><p class="font-condensed font-semibold uppercase text-navy-900">No quotes yet</p></div><?php endif; ?>
</div>
<?php require __DIR__ . '/_foot.php'; ?>
