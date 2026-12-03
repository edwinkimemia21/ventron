<?php
// New / edit job — mirrors JobForm.tsx
$section = 'jobs';
$id = $_GET['id'] ?? null;
$admin_title = $id ? 'Edit role' : 'New role';
require __DIR__ . '/_head.php';
require_once __DIR__ . '/_form.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
  $d = $_POST;
  $title = trim($d['title'] ?? '');
  if ($title === '') { flash('err', 'Title is required.'); redirect('/admin/job-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  $slug = trim($d['slug'] ?? '') ?: slugify($title);
  if (db_one('SELECT id FROM jobs WHERE slug=?' . ($id ? ' AND id<>?' : '') . ' LIMIT 1', $id ? [$slug, $id] : [$slug])) $slug .= '-' . substr(base_convert(time(), 10, 36), -4);
  $vals = [$title, $slug, trim($d['location'] ?? '') ?: 'Nairobi, Kenya', trim($d['department'] ?? '') ?: 'Engineering', in_array($d['employmentType'] ?? '', ['Full-time','Part-time','Contract','Internship']) ? $d['employmentType'] : 'Full-time', trim($d['description'] ?? ''), trim($d['requirements'] ?? ''), trim($d['closingDate'] ?? '') ?: null, isset($d['published']) ? 1 : 0];
  $saved = false;
  if ($id) { $vals[] = $id; $saved = db_write(fn() => db()->prepare('UPDATE jobs SET title=?,slug=?,location=?,department=?,employment_type=?,description=?,requirements=?,closing_date=?,published=? WHERE id=?')->execute($vals)); }
  else { $id = uid('c'); array_unshift($vals, $id); $saved = db_write(fn() => db()->prepare('INSERT INTO jobs (id,title,slug,location,department,employment_type,description,requirements,closing_date,published) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute($vals)); }
  if (!$saved) { flash('err', 'Save failed: ' . (db_error() ?? 'unknown error')); redirect('/admin/job-edit.php' . ($id ? '?id=' . urlencode($id) : '')); }
  flash('ok', 'Role saved.');
  redirect('/admin/jobs.php');
}
$j = ['title'=>'','slug'=>'','location'=>'Nairobi, Kenya','department'=>'Engineering','employment_type'=>'Full-time','description'=>'','requirements'=>'','closing_date'=>'','published'=>1];
if ($id) {
  $row = db_one('SELECT *, employment_type AS employmentType, closing_date AS closingDate FROM jobs WHERE id=? LIMIT 1', [$id]);
  if ($row) { $j = array_merge($j, $row); if (!empty($j['closingDate'])) { try { $j['closingDate'] = date('Y-m-d', strtotime($j['closingDate'])); } catch (Throwable $e) {} } }
  else $id = null;
}
$empOpts = array_combine(['Full-time','Part-time','Contract','Internship'], ['Full-time','Part-time','Contract','Internship']);
?>
<div class="space-y-6">
<?= f_page_header($id ? 'Edit role' : 'New role', '', f_btn_link('/admin/jobs.php', '← Back to list')) ?>
<form method="post">
<?= csrf_field() ?>
<div class="grid lg:grid-cols-3 gap-6 items-start">
  <?= f_card(
    '<div class="grid sm:grid-cols-2 gap-5">'
    . f_field('Job title *', f_input('title', $j['title'], 'required'))
    . f_field('Slug', f_input('slug', $j['slug']), 'Auto-generated if blank')
    . '</div>'
    . f_field('Role description *', f_richtext('description', (string)($j['description'] ?? '')))
    . f_field('Requirements *', f_richtext('requirements', (string)($j['requirements'] ?? ''))),
    'lg:col-span-2') ?>
  <div class="space-y-6">
    <?= f_card(f_card_title('Publish')
      . f_check('published', (bool)$j['published'], 'Open for applications')
      . f_submit($id ? 'Save changes' : 'Create role')) ?>
    <?= f_card(f_card_title('Details')
      . f_field('Location', f_input('location', $j['location']))
      . f_field('Department', f_input('department', $j['department']))
      . f_field('Employment type', f_select('employmentType', $empOpts, $j['employmentType'] ?? $j['employment_type'] ?? 'Full-time'))
      . f_field('Closing date', f_input('closingDate', $j['closingDate'] ?? $j['closing_date'] ?? '', 'type="date"'))) ?>
  </div>
</div>
</form>
</div>
<?= f_form_js() ?>
<?php require __DIR__ . '/_foot.php'; ?>
