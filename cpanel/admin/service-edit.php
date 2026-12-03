<?php
// New / edit service — mirrors ServiceForm.tsx
$section = 'services';
$id = $_GET['id'] ?? null;
$admin_title = $id ? 'Edit service' : 'New service';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';
$ICONS = ['Cog','Flame','Droplets','GitBranch','ClipboardCheck','Package','HardHat','ShieldCheck'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $d = $_POST;
  $name = trim($d['name'] ?? '');
  if ($name === '') { flash('err', 'Name is required.'); redirect('/admin/service-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  $slug = trim($d['slug'] ?? '') ?: slugify($name);
  if (db_one('SELECT id FROM services WHERE slug=?' . ($id ? ' AND id<>?' : '') . ' LIMIT 1', $id ? [$slug, $id] : [$slug])) $slug .= '-' . substr(base_convert(time(), 10, 36), -4);
  $vals = [$name, $slug, trim($d['tagline'] ?? '') ?: null, trim($d['description'] ?? ''), trim($d['content'] ?? ''), trim($d['icon'] ?? 'Cog'), trim($d['image'] ?? '') ?: null, isset($d['featured']) ? 1 : 0, (int)($d['order'] ?? 0), isset($d['published']) ? 1 : 0];
  $saved = false;
  if ($id) { $vals[] = $id; $saved = db_write(fn() => db()->prepare('UPDATE services SET name=?,slug=?,tagline=?,description=?,content=?,icon=?,image=?,featured=?,`order`=?,published=? WHERE id=?')->execute($vals)); }
  else { $id = uid('c'); array_unshift($vals, $id); $saved = db_write(fn() => db()->prepare('INSERT INTO services (id,name,slug,tagline,description,content,icon,image,featured,`order`,published) VALUES (?,?,?,?,?,?,?,?,?,?,?)')->execute($vals)); }
  if (!$saved) { flash('err', 'Save failed: ' . (db_error() ?? 'unknown error')); redirect('/admin/service-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  flash('ok', 'Service saved.');
  redirect('/admin/services.php');
}
$s = ['name'=>'','slug'=>'','tagline'=>'','description'=>'','content'=>'','icon'=>'Cog','image'=>'','featured'=>0,'order'=>0,'published'=>1];
if ($id) { $row = db_one('SELECT * FROM services WHERE id=? LIMIT 1', [$id]); if ($row) $s = $row; else $id = null; }
?>
<div class="space-y-6">
<?= f_page_header($id ? 'Edit service' : 'New service', $id ? '' : 'Add a service line with full detail content', f_btn_link('/admin/services', '← Back to list')) ?>
<form method="post">
<?= csrf_field() ?>
<div class="grid lg:grid-cols-3 gap-6 items-start">
  <?= f_card(
    '<div class="grid sm:grid-cols-2 gap-5">'
    . f_field('Name *', f_input('name', $s['name'], 'required'))
    . f_field('Slug', f_input('slug', $s['slug']), 'Auto-generated if blank')
    . '</div>'
    . f_field('Tagline', f_input('tagline', $s['tagline']))
    . f_field('Short description *', f_area('description', $s['description'], 3, 'required'))
    . f_field('Full content', f_richtext('content', $s['content']), 'Shown on the service detail page'),
    'lg:col-span-2') ?>
  <div class="space-y-6">
    <?= f_card(f_card_title('Publish')
      . '<div class="flex gap-6">' . f_check('published', (bool)$s['published'], 'Published') . f_check('featured', (bool)$s['featured'], 'Featured') . '</div>'
      . f_submit($id ? 'Save changes' : 'Create service')) ?>
    <?= f_card(f_card_title('Details')
      . f_field('Image', f_image_upload('image', (string)($s['image'] ?? '')))
      . '<div class="grid grid-cols-2 gap-4">'
      . f_field('Icon', f_select('icon', array_combine($ICONS, $ICONS), $s['icon']))
      . f_field('Order', f_input('order', $s['order'], 'type="number"'))
      . '</div>') ?>
  </div>
</div>
</form>
</div>
<?= f_form_js() ?>
<?php require __DIR__ . '/_foot.php'; ?>
