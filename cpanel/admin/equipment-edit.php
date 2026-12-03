<?php
// New / edit equipment — mirrors EquipmentForm.tsx
$section = 'equipment';
$id = $_GET['id'] ?? null;
$admin_title = $id ? 'Edit equipment' : 'New equipment';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $d = $_POST;
  $name = trim($d['name'] ?? '');
  if ($name === '') { flash('err', 'Name is required.'); redirect('/admin/equipment-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  $slug = trim($d['slug'] ?? '') ?: slugify($name);
  if (db_one('SELECT id FROM equipment WHERE slug=?' . ($id ? ' AND id<>?' : '') . ' LIMIT 1', $id ? [$slug, $id] : [$slug])) $slug .= '-' . substr(base_convert(time(), 10, 36), -4);
  $opt = fn($v) => trim((string)$v) === '' ? null : trim((string)$v);
  $vals = [$name, $slug, trim($d['description'] ?? ''), $opt($d['categoryId'] ?? ''), $opt($d['image'] ?? ''), isset($d['published']) ? 1 : 0];
  $saved = false;
  if ($id) { $vals[] = $id; $saved = db_write(fn() => db()->prepare('UPDATE equipment SET name=?,slug=?,description=?,category_id=?,image=?,published=? WHERE id=?')->execute($vals)); }
  else { $id = uid('c'); array_unshift($vals, $id); $saved = db_write(fn() => db()->prepare('INSERT INTO equipment (id,name,slug,description,category_id,image,published) VALUES (?,?,?,?,?,?,?)')->execute($vals)); }
  if (!$saved) { flash('err', 'Save failed: ' . (db_error() ?? 'unknown error')); redirect('/admin/equipment-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  flash('ok', 'Equipment saved.');
  redirect('/admin/equipment.php');
}
$v = ['name'=>'','slug'=>'','description'=>'','category_id'=>'','image'=>'','published'=>1];
if ($id) { $row = db_one('SELECT *, category_id AS categoryId FROM equipment WHERE id=? LIMIT 1', [$id]); if ($row) $v = array_merge($v, $row); else $id = null; }
$cats = db_rows('SELECT id,name FROM equipment_categories ORDER BY name');
$catOpts = ['' => '— None —'] + array_column($cats, 'name', 'id');
?>
<div class="space-y-6">
<?= f_page_header($id ? 'Edit equipment' : 'New equipment', '', f_btn_link('/admin/equipment', '← Back to list')) ?>
<form method="post">
<?= csrf_field() ?>
<div class="grid lg:grid-cols-3 gap-6 items-start">
  <?= f_card(
    '<div class="grid sm:grid-cols-2 gap-5">'
    . f_field('Name *', f_input('name', $v['name'], 'required'))
    . f_field('Slug', f_input('slug', $v['slug']), 'Auto-generated if blank')
    . '</div>'
    . f_field('Description *', f_area('description', $v['description'], 5, 'required'))
    . f_field('Image', f_image_upload('image', (string)($v['image'] ?? ''))),
    'lg:col-span-2') ?>
  <div class="space-y-6">
    <?= f_card(f_card_title('Publish')
      . f_check('published', (bool)$v['published'], 'Published')
      . f_submit($id ? 'Save changes' : 'Create item')) ?>
    <?= f_card(f_card_title('Details')
      . f_field('Category', f_select('categoryId', $catOpts, $v['categoryId'] ?? $v['category_id'] ?? ''))) ?>
  </div>
</div>
</form>
</div>
<?= f_form_js() ?>
<?php require __DIR__ . '/_foot.php'; ?>
