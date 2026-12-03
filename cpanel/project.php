<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
$slug = trim($_GET['slug'] ?? '');
$p = null;
try {
  $st = db()->prepare('SELECT p.*, i.name AS iname, s.name AS sname FROM projects p LEFT JOIN industries i ON i.id=p.industry_id LEFT JOIN services s ON s.id=p.service_id WHERE p.slug=? AND p.published=1 LIMIT 1');
  $st->execute([$slug]); $p = $st->fetch();
} catch (Throwable $e) {}
if (!$p) { http_response_code(404); $page_title='Project not found | Ventron'; $page_path='/projects'; include 'includes/header.php'; echo '<div class="mx-auto max-w-3xl px-4 py-20 text-center"><h1 class="font-condensed text-3xl uppercase text-navy-900">Project not found</h1><a class="text-accent font-bold" href="/projects">All projects</a></div>'; include 'includes/footer.php'; exit; }
$page_title = $p['title'] . ' | Ventron Projects';
$page_desc = $p['excerpt'];
$page_path = '/projects/' . $p['slug'];
$page_image = $p['featured_image'] ?: null;
$page_keywords = $p['title'] . ', ' . ($p['iname'] ?? 'industrial engineering') . ' Kenya, ' . default_keywords();
$related = [];
try {
  $st = db()->prepare("SELECT p.*, i.name AS iname FROM projects p LEFT JOIN industries i ON i.id=p.industry_id WHERE p.published=1 AND p.slug<>? ORDER BY p.year DESC LIMIT 3");
  $st->execute([$p['slug']]); $related = $st->fetchAll();
} catch (Throwable $e) {}
function proj_section(string $text): string {
  $text = norm_nl($text);
  $lines = array_values(array_filter(array_map('trim', explode("\n", $text))));
  $isList = count($lines) > 1;
  foreach ($lines as $l) { if (!str_starts_with($l, '- ')) { $isList = false; break; } }
  if ($isList) {
    // PHP < 8.? compat: implement manually below
    $h = '<ul>';
    foreach ($lines as $l) $h .= '<li>' . htmlspecialchars(preg_replace('/^-+\s*/', '', $l)) . '</li>';
    return $h . '</ul>';
  }
  $h = '';
  foreach (preg_split("/\n\s*\n/", trim($text)) as $para) $h .= '<p>' . nl2br(htmlspecialchars(trim($para))) . '</p>';
  return $h;
}
include __DIR__ . '/includes/header.php';
?>
<section class="relative bg-navy-950 overflow-hidden">
  <img src="<?= e($p['featured_image'] ?: '/petrol-storage.jpg') ?>" alt="<?= e($p['title']) ?>" class="absolute inset-0 h-full w-full object-cover opacity-55">
  <div class="absolute inset-0 bg-gradient-to-r from-navy-950/90 via-navy-950/55 to-transparent"></div>
  <div class="relative mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= breadcrumb([['Home','/'],['Projects','/projects'],[$p['title'],null]]) ?>
    <div class="mt-4 flex flex-wrap gap-2 text-[11px] font-bold uppercase tracking-widest">
      <span class="bg-accent text-white px-2.5 py-1"><?= e($p['iname'] ?? 'Industrial') ?></span>
      <span class="bg-white/10 text-white px-2.5 py-1 border border-white/20"><?= e($p['location']) ?></span>
      <span class="bg-white/10 text-white px-2.5 py-1 border border-white/20"><?= e($p['year']) ?></span>
      <span class="bg-white/10 text-white px-2.5 py-1 border border-white/20"><?= e($p['status']) ?></span>
    </div>
    <h1 class="font-condensed mt-4 text-3xl md:text-5xl font-semibold uppercase text-white max-w-4xl"><?= e($p['title']) ?></h1>
    <p class="mt-3 text-steel-200 max-w-2xl"><?= e($p['excerpt']) ?></p>
    <p class="mt-2 text-xs uppercase tracking-widest text-steel-400">Client: <?= e($p['client']) ?><?= $p['sname'] ? ' • Service: ' . e($p['sname']) : '' ?></p>
  </div>
</section>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid lg:grid-cols-3 gap-10">
    <div class="lg:col-span-2 prose-eng">
      <h2>Project overview</h2><?= proj_section($p['description']) ?>
      <?php if ($p['challenge']): ?><h2>Client challenge</h2><?= proj_section($p['challenge']) ?><?php endif; ?>
      <?php if ($p['solution']): ?><h2>Ventron solution</h2><?= proj_section($p['solution']) ?><?php endif; ?>
      <?php if ($p['scope']): ?><h2>Scope of work</h2><?= proj_section($p['scope']) ?><?php endif; ?>
      <?php if ($p['deliverables']): ?><h2>Engineering deliverables</h2><?= proj_section($p['deliverables']) ?><?php endif; ?>
    </div>
    <aside class="space-y-4">
      <div class="border border-steel-200">
        <div class="bg-navy-900 px-5 py-3 font-condensed uppercase text-white text-sm tracking-widest">Project data</div>
        <dl class="p-5 text-sm space-y-2.5">
          <?php foreach ([['Location',$p['location']],['Client',$p['client']],['Year',(string)$p['year']],['Industry',$p['iname'] ?? '—'],['Service',$p['sname'] ?? '—'],['Status',$p['status']]] as [$k,$v]): ?>
          <div class="flex justify-between gap-4 border-b border-steel-100 pb-2"><dt class="text-steel-500 uppercase text-xs font-bold tracking-widest"><?= e($k) ?></dt><dd class="font-semibold text-navy-900 text-right"><?= e($v) ?></dd></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="bg-accent p-6 text-white">
        <h3 class="font-condensed uppercase font-semibold">Similar scope in mind?</h3>
        <p class="text-sm mt-1 text-white/90">Send drawings or a scope note for a scoped response.</p>
        <a href="/quote" class="mt-3 inline-block bg-navy-950 px-5 py-2.5 text-sm font-bold uppercase tracking-widest">Request a quote</a>
      </div>
    </aside>
  </div>
</section>
<?php if ($related): ?>
<section class="bg-steel-100/60 border-t border-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-12">
    <h2 class="font-condensed text-2xl font-semibold uppercase text-navy-900">Related projects</h2>
    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($related as $r): ?>
      <a href="/projects/<?= e($r['slug']) ?>" class="group bg-navy-900 border border-white/10 hover:border-accent transition flex flex-col">
        <div class="relative h-52 overflow-hidden">
          <img src="<?= e($r['featured_image'] ?: '/petrol-storage.jpg') ?>" alt="<?= e($r['title']) ?>" loading="lazy" class="h-full w-full object-cover opacity-90 group-hover:scale-105 transition duration-500">
          <div class="absolute top-3 left-3 flex gap-2"><span class="bg-accent text-white text-[10px] font-bold uppercase tracking-widest px-2 py-1"><?= e($r['iname'] ?? 'Industrial') ?></span><span class="bg-navy-950/90 text-white text-[10px] font-bold uppercase tracking-widest px-2 py-1"><?= e($r['year']) ?></span></div>
        </div>
        <div class="p-5"><h3 class="font-condensed text-lg font-semibold uppercase text-white leading-snug"><?= e($r['title']) ?></h3>
        <p class="mt-1 text-xs uppercase tracking-widest text-steel-300"><?= e($r['location']) ?> • <?= e($r['client']) ?></p>
        <p class="mt-2 text-sm text-steel-200"><?= e(substr((string)$r['excerpt'], 0, 140)) ?></p></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
