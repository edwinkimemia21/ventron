<?php
$section = 'articles'; $admin_title = 'Insights';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $id = $_POST['id'] ?? '';
  $done = false;
  if (($_POST['act'] ?? '') === 'delete') { $done = db_write(fn() => db()->prepare('DELETE FROM articles WHERE id=?')->execute([$id])); if ($done) flash('ok', 'Article deleted.'); }
  elseif (($_POST['act'] ?? '') === 'toggle') {
    $done = db_write(function () use ($id) {
      $r = db()->prepare('SELECT published FROM articles WHERE id=?'); $r->execute([$id]); $row = $r->fetch();
      if ($row) db()->prepare('UPDATE articles SET published=1-published, published_at=CASE WHEN published=0 THEN NOW() ELSE published_at END WHERE id=?')->execute([$id]);
    });
    if ($done) flash('ok', 'Article updated.');
  }
  if (!$done) flash('err', 'Database write failed: ' . (db_error() ?? 'unknown error'));
  redirect('/admin/articles.php');
}
$rows = db_rows('SELECT a.*, c.name AS cat FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id ORDER BY a.created_at DESC LIMIT 200');
?>
<div class="space-y-6">
<?= db_banner() ?>
<?= f_page_header('Insights', count($rows) . ' articles — published posts appear on the site with SEO metadata', f_btn_primary('/admin/article-edit.php', '+ New article')) ?>
<?php if ($rows): ?>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm"><div class="divide-y divide-steel-100">
<?php foreach ($rows as $a): ?>
<div class="flex flex-wrap items-center gap-4 p-4">
  <?php if ($a['featured_image']): ?><img src="<?= e($a['featured_image']) ?>" alt="" class="h-12 w-20 rounded object-cover border border-steel-200"><?php else: ?><div class="h-12 w-20 rounded bg-steel-100 grid place-items-center text-[10px] font-bold text-steel-400">NO IMG</div><?php endif; ?>
  <div class="flex-1 min-w-[200px]">
    <p class="font-semibold text-navy-950"><?= e($a['title']) ?></p>
    <p class="text-xs text-steel-500 mt-0.5">/<?= e($a['slug']) ?> • <?= e($a['cat'] ?? 'Uncategorised') ?> • <?= e($a['author_name']) ?></p>
  </div>
  <?= pill((bool)$a['published']) ?>
  <div class="flex items-center gap-2">
    <?= f_btn_link('/admin/article-edit.php?id=' . urlencode($a['id']), 'Edit') ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($a['id']) ?>"><input type="hidden" name="act" value="toggle"><button class="px-4 py-2 text-xs font-bold uppercase tracking-widest rounded-md border border-steel-300 hover:border-navy-900"><?= $a['published'] ? 'Unpublish' : 'Publish' ?></button></form>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($a['id']) ?>"><input type="hidden" name="act" value="delete"><?= f_delete() ?></form>
  </div>
</div>
<?php endforeach; ?>
</div></div>
<?php else: ?>
<?= f_empty('No articles yet', 'Write your first technical insight', f_btn_primary('/admin/article-edit.php', '+ New article')) ?>
<?php endif; ?>
</div>
<?php require __DIR__ . '/_foot.php'; ?>
