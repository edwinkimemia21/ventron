<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'Projects | Ventron Mechanical Systems Ltd';
$page_desc = 'Firewater studies, LPG design, tank farm piping, process installations — searchable project portfolio.';
$page_path = '/projects';
$filters = ['All','Oil & Gas','Fire Protection','LPG','Mechanical','Industrial','Consultancy','Procurement'];
$f = trim($_GET['f'] ?? 'All');
if (!in_array($f, $filters, true)) $f = 'All';
$projects = [];
try {
  if ($f === 'All') {
    $projects = db()->query("SELECT p.*, i.name AS iname FROM projects p LEFT JOIN industries i ON i.id=p.industry_id WHERE p.published=1 ORDER BY p.year DESC")->fetchAll();
  } else {
    $st = db()->prepare("SELECT p.*, i.name AS iname FROM projects p LEFT JOIN industries i ON i.id=p.industry_id LEFT JOIN services s ON s.id=p.service_id WHERE p.published=1 AND (i.name LIKE ? OR s.name LIKE ? OR p.title LIKE ? OR p.excerpt LIKE ?) ORDER BY p.year DESC");
    $like = '%' . $f . '%';
    $st->execute([$like, $like, $like, $like]);
    $projects = $st->fetchAll();
  }
} catch (Throwable $e) {}
include __DIR__ . '/includes/header.php';
?>
<section class="bg-navy-950 relative overflow-hidden">
  <img src="/petrol-storage.jpg" alt="" aria-hidden class="absolute inset-0 h-full w-full object-cover opacity-25">
  <div class="absolute inset-0 bg-gradient-to-r from-navy-950 via-navy-950/85 to-navy-950/40"></div>
  <div class="relative mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= breadcrumb([['Home','/'],['Projects',null]]) ?>
    <h1 class="font-condensed mt-4 text-4xl md:text-5xl font-semibold uppercase text-white">Project Portfolio</h1>
    <p class="mt-3 max-w-2xl text-steel-200">Filter by discipline. Detailed case studies include challenge, solution, scope and deliverables.</p>
    <div class="mt-6 flex flex-wrap gap-2">
      <?php foreach ($filters as $x): ?>
      <a href="<?= $x === 'All' ? '/projects' : '/projects?f=' . urlencode($x) ?>" class="px-4 py-2 text-xs font-bold uppercase tracking-widest border <?= $f === $x ? 'bg-accent border-accent text-white' : 'border-white/25 text-steel-200 hover:border-white' ?>"><?= e($x) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php // filter pills rendered inside hero-style band below to match original placement ?>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= section_heading('Portfolio', $f === 'All' ? 'All projects' : $f) ?>
    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php if ($projects): foreach ($projects as $p): ?>
      <a href="/projects/<?= e($p['slug']) ?>" class="group bg-navy-900 border border-white/10 hover:border-accent transition flex flex-col">
        <div class="relative h-52 overflow-hidden">
          <img src="<?= e($p['featured_image'] ?: '/petrol-storage.jpg') ?>" alt="<?= e($p['title']) ?>" loading="lazy" class="h-full w-full object-cover opacity-90 group-hover:scale-105 transition duration-500">
          <div class="absolute top-3 left-3 flex gap-2">
            <span class="bg-accent text-white text-[10px] font-bold uppercase tracking-widest px-2 py-1"><?= e($p['iname'] ?? 'Industrial') ?></span>
            <span class="bg-navy-950/90 text-white text-[10px] font-bold uppercase tracking-widest px-2 py-1"><?= e($p['year']) ?></span>
          </div>
        </div>
        <div class="p-5">
          <h3 class="font-condensed text-lg font-semibold uppercase text-white leading-snug"><?= e($p['title']) ?></h3>
          <p class="mt-1 text-xs uppercase tracking-widest text-steel-300"><?= e($p['location']) ?> • <?= e($p['client']) ?></p>
          <p class="mt-2 text-sm text-steel-200"><?= e(substr((string)$p['excerpt'], 0, 140)) ?></p>
          <span class="mt-3 inline-flex items-center gap-1 text-sm font-bold text-white group-hover:text-accent-light">View project →</span>
        </div>
      </a>
      <?php endforeach; else: ?>
      <div class="col-span-full border border-dashed border-steel-300 p-10 text-center text-sm text-charcoal-700">
        No projects match this filter. <a href="/projects" class="font-bold text-accent">View the full portfolio</a> or <a href="/quote" class="font-bold text-accent">discuss a similar scope</a>.
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
