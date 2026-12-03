<?php
// New / edit article — mirrors ArticleForm.tsx
$section = 'articles';
$id = $_GET['id'] ?? null;
$admin_title = $id ? 'Edit article' : 'New article';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $d = $_POST;
  $title = trim($d['title'] ?? '');
  if ($title === '') { flash('err', 'Title is required.'); redirect('/admin/article-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  $slug = trim($d['slug'] ?? '') ?: slugify($title);
  if (db_one('SELECT id FROM articles WHERE slug=?' . ($id ? ' AND id<>?' : '') . ' LIMIT 1', $id ? [$slug, $id] : [$slug])) $slug .= '-' . substr(base_convert(time(), 10, 36), -4);
  $opt = fn($v) => trim((string)$v) === '' ? null : trim((string)$v);
  $pub = isset($d['published']) ? 1 : 0;
  $vals = [$title, $slug, trim($d['excerpt'] ?? ''), trim($d['content'] ?? ''), $opt($d['categoryId'] ?? ''), $opt($d['featuredImage'] ?? ''), $pub, isset($d['featured']) ? 1 : 0, $opt($d['metaTitle'] ?? ''), $opt($d['metaDescription'] ?? ''), trim($d['tags'] ?? '')];
  $saved = false;
  if ($id) { $vals[] = $id; $saved = db_write(fn() => db()->prepare('UPDATE articles SET title=?,slug=?,excerpt=?,content=?,category_id=?,featured_image=?,published=?,featured=?,meta_title=?,meta_description=?,tags=? WHERE id=?')->execute($vals)); }
  else {
    $id = uid('c');
    $ins = [$id, $vals[0], $vals[1], $vals[2], $vals[3], $vals[4], $vals[5], $vals[6], $vals[7], $vals[8], $vals[9], $vals[10]];
    $saved = db_write(fn() => db()->prepare("INSERT INTO articles (id,title,slug,excerpt,content,category_id,featured_image,published,featured,author_name,meta_title,meta_description,tags,published_at) VALUES (?,?,?,?,?,?,?,?,?,'Ventron Engineering',?,?,?," . ($pub ? 'NOW()' : 'NULL') . ')')->execute($ins));
  }
  if (!$saved) { flash('err', 'Save failed: ' . (db_error() ?? 'unknown error')); redirect('/admin/article-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  flash('ok', 'Article saved.');
  redirect('/admin/articles.php');
}
$a = ['title'=>'','slug'=>'','excerpt'=>'','content'=>'','category_id'=>'','featured_image'=>'','published'=>0,'featured'=>0,'meta_title'=>'','meta_description'=>'','tags'=>''];
if ($id) { $row = db_one('SELECT *, category_id AS categoryId, featured_image AS featuredImage, meta_title AS metaTitle, meta_description AS metaDescription FROM articles WHERE id=? LIMIT 1', [$id]); if ($row) $a = array_merge($a, $row); else $id = null; }
$cats = db_rows('SELECT id,name FROM article_categories ORDER BY name');
$catOpts = ['' => '— None —'] + array_column($cats, 'name', 'id');
?>
<div class="space-y-6">
<?= f_page_header($id ? 'Edit article' : 'New article', '', f_btn_link('/admin/articles.php', '← Back to list')) ?>
<form method="post">
<?= csrf_field() ?>
<div class="grid lg:grid-cols-3 gap-6 items-start">
  <?= f_card(
    '<div class="grid sm:grid-cols-2 gap-5">'
    . f_field('Title *', f_input('title', $a['title'], 'required placeholder="Article headline"'))
    . f_field('Slug', f_input('slug', $a['slug']), 'Auto-generated if blank')
    . '</div>'
    . f_field('Excerpt *', f_area('excerpt', $a['excerpt'], 3, 'required'), 'Shown on cards + meta description fallback')
    . f_field('Body content *', f_richtext('content', (string)($a['content'] ?? '')), '## Headings, - bullets, **bold**, [links](/url)')
    . '<div class="grid sm:grid-cols-2 gap-5">'
    . f_field('Meta title', f_input('metaTitle', $a['metaTitle'] ?? $a['meta_title'] ?? ''), '~60 chars, keyword-first')
    . f_field('Tags', f_input('tags', $a['tags'], 'placeholder="firewater pumps Kenya, NPSH"'), 'Comma separated')
    . '</div>'
    . f_field('Meta description', f_area('metaDescription', $a['metaDescription'] ?? $a['meta_description'] ?? '', 2), '~155 chars'),
    'lg:col-span-2') ?>
  <div class="space-y-6">
    <?= f_card(f_card_title('Publish')
      . f_check('published', (bool)$a['published'], 'Published')
      . f_check('featured', (bool)$a['featured'], 'Featured')
      . f_submit($id ? 'Save changes' : 'Create article')) ?>
    <?= f_card(f_card_title('Details')
      . f_field('Featured image', f_image_upload('featuredImage', (string)($a['featuredImage'] ?? $a['featured_image'] ?? '')))
      . f_field('Category', f_select('categoryId', $catOpts, $a['categoryId'] ?? $a['category_id'] ?? ''))) ?>
  </div>
</div>
</form>
</div>
<?= f_form_js() ?>
<?php require __DIR__ . '/_foot.php'; ?>
