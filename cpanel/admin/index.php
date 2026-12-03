<?php
$section = 'dash'; $admin_title = 'Dashboard';
require __DIR__ . '/_head.php';
$counts = ['projects'=>0,'inquiries'=>0,'quotes'=>0,'jobs'=>0,'articles'=>0,'new'=>0]; $recent = []; $dbOk = true;
try {
  $counts['projects'] = (int)db()->query('SELECT COUNT(*) FROM projects')->fetchColumn();
  $counts['inquiries'] = (int)db()->query('SELECT COUNT(*) FROM inquiries')->fetchColumn();
  $counts['quotes'] = (int)db()->query('SELECT COUNT(*) FROM quote_requests')->fetchColumn();
  $counts['jobs'] = (int)db()->query('SELECT COUNT(*) FROM jobs')->fetchColumn();
  $counts['articles'] = (int)db()->query('SELECT COUNT(*) FROM articles')->fetchColumn();
  $counts['new'] = (int)db()->query("SELECT COUNT(*) FROM inquiries WHERE status='NEW'")->fetchColumn();
  $recent = db()->query('SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 5')->fetchAll();
} catch (Throwable $e) { $dbOk = false; }
?>
<?= page_header('Dashboard', 'Welcome back, ' . $user['name'] . ' — ' . date('l, j F'), '<a href="/admin/project-edit.php" class="inline-flex items-center px-5 py-2.5 text-xs font-bold uppercase tracking-widest rounded-md bg-accent text-white hover:bg-accent-dark shadow-sm">+ New project</a>') ?>
<?php if (!$dbOk): ?>
<div class="bg-white border border-red-300 rounded-lg p-5 mt-6">
  <h2 class="font-condensed font-semibold uppercase tracking-wide text-red-800">Database unreachable</h2>
  <p class="text-sm text-red-700 mt-1">Import <code>database/schema.sql</code>, <code>seed.sql</code> and <code>seed-articles.sql</code> via phpMyAdmin and check <code>includes/config.php</code>. Public pages keep working from built-in content; admin data, forms and login need the database.</p>
</div>
<?php endif; ?>
<?php if ($dbOk && $counts['projects'] === 0 && $counts['articles'] === 0): ?>
<div class="rounded-lg p-6 mt-6 flex flex-col sm:flex-row sm:items-center gap-4 justify-between shadow" style="background:linear-gradient(to right,#071A3E,#0C2B60)">
  <div>
    <h2 class="font-condensed font-semibold uppercase tracking-wide text-white">Database is empty — start in one click</h2>
    <p class="text-sm text-steel-200 mt-1">Loads services, industries, projects, 6 full articles, equipment, stats and site settings. Upsert-safe, never duplicates.</p>
  </div>
  <form method="post" action="/admin/seed.php"><button class="bg-accent hover:bg-accent-dark text-white text-sm font-bold uppercase tracking-widest px-6 py-3 rounded-md shrink-0">Load starter content</button></form>
</div>
<?php endif; ?>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
<?php foreach ([['Projects',$counts['projects'],'/admin/projects','folder-kanban'],['Enquiries',$counts['inquiries'],'/admin/inquiries.php','mail'],['Quotes',$counts['quotes'],'/admin/quotes.php','file-text'],['Jobs',$counts['jobs'],'/admin/jobs.php','briefcase'],['Articles',$counts['articles'],'/admin/articles.php','newspaper'],['New enquiries',$counts['new'],'/admin/inquiries.php','inbox']] as [$l,$v,$h,$ic]): ?>
<a href="<?= $h ?>" class="bg-white border border-steel-200 rounded-lg p-5 hover:shadow-md hover:border-navy-800 transition group">
  <div class="flex items-center justify-between">
    <span class="grid h-10 w-10 place-items-center rounded-md text-navy-900 group-hover:bg-navy-950 group-hover:text-white transition" style="background:rgba(7,26,62,.06)"><?= icon($ic, 18) ?></span>
    <span class="font-condensed font-semibold" style="font-size:2.25rem;color:#071A3E"><?= (int)$v ?></span>
  </div>
  <div class="text-xs font-bold uppercase tracking-widest text-steel-500 mt-3"><?= e($l) ?></div>
</a>
<?php endforeach; ?>
</div>
<div class="bg-white border border-steel-200 rounded-lg shadow-sm mt-6">
  <div class="px-5 py-3 border-b border-steel-100 font-condensed text-sm font-semibold uppercase tracking-widest text-navy-900">Latest enquiries</div>
  <div class="divide-y divide-steel-100">
    <?php foreach ($recent as $r): ?>
    <div class="px-5 py-3.5 text-sm flex flex-wrap justify-between gap-2">
      <span><strong class="text-navy-900"><?= e($r['name']) ?></strong> <span class="text-steel-500">— <?= e($r['service'] ?: 'General') ?> (<?= e($r['email']) ?>)</span></span>
      <?= pill($r['status']) ?>
    </div>
    <?php endforeach; ?>
    <?php if (!$recent): ?><p class="px-5 py-6 text-sm text-steel-500">No enquiries yet — contact form submissions land here.</p><?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/_foot.php'; ?>
