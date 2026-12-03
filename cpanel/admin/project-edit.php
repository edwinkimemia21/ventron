<?php
// New / edit project — mirrors ProjectForm.tsx
$section = 'projects';
$id = $_GET['id'] ?? null;
$admin_title = $id ? 'Edit project' : 'New project';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $d = $_POST;
  $title = trim($d['title'] ?? '');
  if ($title === '') { flash('err', 'Title is required.'); redirect('/admin/project-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  $slug = trim($d['slug'] ?? '') ?: slugify($title);
  if (db_one('SELECT id FROM projects WHERE slug=?' . ($id ? ' AND id<>?' : '') . ' LIMIT 1', $id ? [$slug, $id] : [$slug])) $slug .= '-' . substr(base_convert(time(), 10, 36), -4);
  $opt = fn($v) => trim((string)$v) === '' ? null : trim((string)$v);
  $vals = [$title, $slug, trim($d['excerpt'] ?? ''), trim($d['description'] ?? ''), $opt($d['challenge'] ?? ''), $opt($d['solution'] ?? ''), $opt($d['scope'] ?? ''), $opt($d['deliverables'] ?? ''), trim($d['location'] ?? '') ?: 'Kenya', trim($d['client'] ?? '') ?: 'Confidential Client', (int)($d['year'] ?? date('Y')) ?: (int)date('Y'), in_array($d['status'] ?? '', ['COMPLETED','ONGOING','DESIGN','CONCEPT']) ? $d['status'] : 'COMPLETED', isset($d['featured']) ? 1 : 0, isset($d['published']) ? 1 : 0, $opt($d['featuredImage'] ?? ''), $opt($d['industryId'] ?? ''), $opt($d['serviceId'] ?? '')];
  $saved = false;
  if ($id) { $vals[] = $id; $saved = db_write(fn() => db()->prepare('UPDATE projects SET title=?,slug=?,excerpt=?,description=?,challenge=?,solution=?,scope=?,deliverables=?,location=?,client=?,year=?,status=?,featured=?,published=?,featured_image=?,industry_id=?,service_id=? WHERE id=?')->execute($vals)); }
  else { $id = uid('c'); array_unshift($vals, $id); $saved = db_write(fn() => db()->prepare('INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute($vals)); }
  if (!$saved) { flash('err', 'Save failed: ' . (db_error() ?? 'unknown error')); redirect('/admin/project-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  flash('ok', 'Project saved.');
  redirect('/admin/projects.php');
}
$p = ['title'=>'','slug'=>'','excerpt'=>'','description'=>'','challenge'=>'','solution'=>'','scope'=>'','deliverables'=>'','location'=>'Kenya','client'=>'Confidential Client','year'=>date('Y'),'status'=>'COMPLETED','featured'=>0,'published'=>1,'featured_image'=>'','industry_id'=>'','service_id'=>''];
if ($id) { $row = db_one('SELECT *, featured_image AS featuredImage, industry_id AS industryId, service_id AS serviceId FROM projects WHERE id=? LIMIT 1', [$id]); if ($row) $p = array_merge($p, $row); else $id = null; }
$inds = db_rows('SELECT id,name FROM industries ORDER BY name');
$svcs = db_rows('SELECT id,name FROM services ORDER BY name');
$indOpts = ['' => '— None —'] + array_column($inds, 'name', 'id');
$svcOpts = ['' => '— None —'] + array_column($svcs, 'name', 'id');
?>
<div class="space-y-6">
<?= f_page_header($id ? 'Edit project' : 'New project', '', f_btn_link('/admin/projects.php', '← Back to list')) ?>
<form method="post">
<?= csrf_field() ?>
<div class="grid lg:grid-cols-3 gap-6 items-start">
  <?= f_card(
    '<div class="grid sm:grid-cols-2 gap-5">'
    . f_field('Title *', f_input('title', $p['title'], 'required placeholder="e.g. Firewater Hydraulic Study — Petroleum Terminal"'))
    . f_field('Slug', f_input('slug', $p['slug'], 'placeholder="auto-from-title"'), 'Auto-generated from title if left blank')
    . '</div>'
    . f_field('Excerpt *', f_area('excerpt', $p['excerpt'], 3, 'required'), '1–2 lines shown on cards and search results')
    . f_field('Project overview *', f_richtext('description', (string)($p['description'] ?? '')), '## Headings, - bullets and [links](/url) supported')
    . f_field('Client challenge', f_richtext('challenge', (string)($p['challenge'] ?? '')))
    . f_field('Ventron solution', f_richtext('solution', (string)($p['solution'] ?? '')))
    . '<div class="grid sm:grid-cols-2 gap-5">'
    . f_field('Scope of work', f_richtext('scope', (string)($p['scope'] ?? '')), 'Use - bullets, one per line')
    . f_field('Engineering deliverables', f_richtext('deliverables', (string)($p['deliverables'] ?? '')), 'Use - bullets, one per line')
    . '</div>',
    'lg:col-span-2') ?>
  <div class="space-y-6">
    <?= f_card(f_card_title('Publish')
      . '<div class="flex gap-6">' . f_check('published', (bool)$p['published'], 'Published') . f_check('featured', (bool)$p['featured'], 'Featured') . '</div>'
      . f_submit($id ? 'Save changes' : 'Create project')) ?>
    <?= f_card(f_card_title('Details')
      . f_field('Featured image', f_image_upload('featuredImage', (string)($p['featuredImage'] ?? $p['featured_image'] ?? '')))
      . '<div class="grid grid-cols-2 gap-4">'
      . f_field('Location', f_input('location', $p['location']))
      . f_field('Year', f_input('year', $p['year'], 'type="number"'))
      . '</div>'
      . f_field('Client', f_input('client', $p['client']))
      . f_field('Status', f_select('status', array_combine(['COMPLETED','ONGOING','DESIGN','CONCEPT'], ['COMPLETED','ONGOING','DESIGN','CONCEPT']), $p['status']))
      . f_field('Industry', f_select('industryId', $indOpts, $p['industryId'] ?? $p['industry_id'] ?? ''))
      . f_field('Service', f_select('serviceId', $svcOpts, $p['serviceId'] ?? $p['service_id'] ?? ''))) ?>
  </div>
</div>
</form>
</div>
<?= f_form_js() ?>
<?php require __DIR__ . '/_foot.php'; ?>
