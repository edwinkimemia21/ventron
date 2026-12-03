<?php
$section = 'inq'; $admin_title = 'Enquiries';
require __DIR__ . '/_head.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $id = $_POST['id'] ?? ''; $status = $_POST['status'] ?? 'NEW';
  if (in_array($status, ['NEW','CONTACTED','QUOTED','WON','LOST','ARCHIVED'])) {
    if (db_write(fn() => db()->prepare('UPDATE inquiries SET status=? WHERE id=?')->execute([$status, $id]))) flash('ok', 'Enquiry updated.');
    else flash('err', 'Update failed: ' . (db_error() ?? 'unknown error'));
  }
  redirect('/admin/inquiries.php');
}
$rows = db_rows('SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 200');
?>
<?= db_banner() ?>
<?= page_header('Enquiries', count($rows) . ' total — contact form submissions land here.') ?>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm mt-6 divide-y divide-steel-100">
<?php foreach ($rows as $r): ?>
<div class="p-4 px-5 text-sm flex flex-col md:flex-row md:items-center gap-3 justify-between">
<div><b class="text-navy-900"><?= e($r['name']) ?></b> <span class="text-steel-500">(<?= e($r['email']) ?> • <?= e($r['created_at']) ?>)</span> <?= pill($r['status']) ?>
<div class="text-charcoal-700 mt-1"><?= e(substr($r['message'],0,200)) ?></div>
<div class="text-xs text-steel-500"><?= e($r['service'] ?? '') ?> <?= e($r['company'] ?? '') ?> <?= e($r['phone'] ?? '') ?></div></div>
<form method="post" class="flex gap-2 items-center shrink-0"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($r['id']) ?>">
<select name="status" onchange="this.form.requestSubmit()" class="border border-steel-300 rounded-md text-xs font-semibold px-2 py-1.5 bg-white cursor-pointer"><?php foreach (['NEW','CONTACTED','QUOTED','WON','LOST','ARCHIVED'] as $s): ?><option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select>
<button class="bg-navy-900 text-white text-xs font-bold px-3 py-2 uppercase rounded-md">Save</button></form>
</div>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="border border-dashed border-steel-300 rounded-lg p-10 text-center m-4"><p class="font-condensed font-semibold uppercase text-navy-900">No enquiries yet</p><p class="text-sm text-steel-500 mt-1">Contact form submissions will appear here.</p></div><?php endif; ?>
</div>
<?php require __DIR__ . '/_foot.php'; ?>
