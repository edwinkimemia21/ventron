<?php
// New / edit industry — mirrors IndustryForm.tsx
$section = 'industries';
$id = $_GET['id'] ?? null;
$admin_title = $id ? 'Edit industry' : 'New industry';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $d = $_POST;
  $name = trim($d['name'] ?? '');
  if ($name === '') { flash('err', 'Name is required.'); redirect('/admin/industry-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  $slug = trim($d['slug'] ?? '') ?: slugify($name);
  if (db_one('SELECT id FROM industries WHERE slug=?' . ($id ? ' AND id<>?' : '') . ' LIMIT 1', $id ? [$slug, $id] : [$slug])) $slug .= '-' . substr(base_convert(time(), 10, 36), -4);
  $opt = fn($v) => trim((string)$v) === '' ? null : trim((string)$v);
  $vals = [$name, $slug, trim($d['description'] ?? ''), $opt($d['challenges'] ?? ''), $opt($d['systems'] ?? ''), $opt($d['image'] ?? ''), (int)($d['order'] ?? 0)];
  $saved = false;
  if ($id) { $vals[] = $id; $saved = db_write(fn() => db()->prepare('UPDATE industries SET name=?,slug=?,description=?,challenges=?,systems=?,image=?,`order`=? WHERE id=?')->execute($vals)); }
  else { $id = uid('c'); array_unshift($vals, $id); $saved = db_write(fn() => db()->prepare('INSERT INTO industries (id,name,slug,description,challenges,systems,image,`order`) VALUES (?,?,?,?,?,?,?,?)')->execute($vals)); }
  if (!$saved) { flash('err', 'Save failed: ' . (db_error() ?? 'unknown error')); redirect('/admin/industry-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  flash('ok', 'Industry saved.');
  redirect('/admin/industries.php');
}
$v = ['name'=>'','slug'=>'','description'=>'','challenges'=>'','systems'=>'','image'=>'','order'=>0];
if ($id) { $row = db_one('SELECT * FROM industries WHERE id=? LIMIT 1', [$id]); if ($row) $v = array_merge($v, $row); else $id = null; }
?>
<div class="space-y-6">
<?= f_page_header($id ? 'Edit industry' : 'New industry', '', f_btn_link('/admin/industries', '← Back to list')) ?>
<form method="post">
<?= csrf_field() ?>
<div class="grid lg:grid-cols-3 gap-6 items-start">
  <?= f_card(
    '<div class="grid sm:grid-cols-2 gap-5">'
    . f_field('Name *', f_input('name', $v['name'], 'required'))
    . f_field('Slug', f_input('slug', $v['slug']), 'Auto-generated if blank')
    . '</div>'
    . f_field('Description *', f_area('description', $v['description'], 5, 'required'))
    . f_field('Challenges', f_area('challenges', (string)($v['challenges'] ?? ''), 3))
    . f_field('Typical systems', f_area('systems', (string)($v['systems'] ?? ''), 3)),
    'lg:col-span-2') ?>
  <div class="space-y-6">
    <?= f_card(f_submit($id ? 'Save changes' : 'Create industry')) ?>
    <?= f_card(f_card_title('Details')
      . f_field('Image', f_image_upload('image', (string)($v['image'] ?? '')))
      . f_field('Order', f_input('order', $v['order'], 'type="number"'))) ?>
  </div>
</div>
</form>
</div>
<?= f_form_js() ?>
<?php require __DIR__ . '/_foot.php'; ?>
