<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$page_title = 'Ventron Mechanical Systems Ltd | Your Vision, Our Engineering';
$page_desc = 'Engineering, procurement, project management, fire protection, oil & gas and industrial solutions across Kenya and East Africa.';

$services = []; $industries = []; $projects = []; $stats = [];
$heroTitle = 'Oil & Gas, LPG and Industrial Engineering Across East Africa';
$heroSub = 'Ventron Mechanical Systems Ltd delivers engineering and procurement for oil & gas terminals, LPG facilities, pipelines, firewater systems and industrial plants across Kenya and East Africa.';
try {
  $services = db()->query("SELECT * FROM services WHERE published=1 ORDER BY `order` ASC LIMIT 6")->fetchAll();
  $industries = db()->query("SELECT * FROM industries ORDER BY `order` ASC LIMIT 8")->fetchAll();
  $projects = db()->query("SELECT p.*, i.name AS industry_name FROM projects p LEFT JOIN industries i ON i.id=p.industry_id WHERE p.published=1 ORDER BY p.featured DESC, p.year DESC LIMIT 4")->fetchAll();
  $stats = db()->query("SELECT * FROM statistics ORDER BY `order` ASC")->fetchAll();
  $heroTitle = setting('hero_title', $heroTitle);
  $heroSub = setting('hero_subtitle', $heroSub);
} catch (Throwable $e) { /* fall back to static */ }

if (!$services) $services = [
  ['name'=>'Mechanical Engineering','slug'=>'mechanical-engineering','tagline'=>'Design, sizing & documentation for reliable mechanical systems.','description'=>'Mechanical design, equipment layouts, piping, sizing, CAD and calculations.','image'=>null,'order'=>1],
  ['name'=>'Oil & Gas Engineering','slug'=>'oil-gas-engineering','tagline'=>'Petroleum, LPG & storage terminal engineering.','description'=>'Petroleum facilities, LPG, tank farms, loading, process piping.','image'=>null,'order'=>2],
  ['name'=>'Fire Protection Engineering','slug'=>'fire-protection-engineering','tagline'=>'Firewater networks, pumps & hydraulic analysis.','description'=>'Firewater systems, pumps, hydrants, monitors, foam, deluge, hydraulics.','image'=>null,'order'=>3],
  ['name'=>'Process & Piping Engineering','slug'=>'process-piping-engineering','tagline'=>'P&IDs, layouts, hydraulics & pipe sizing.','description'=>'Layouts, P&IDs, sizing, pressure loss, pump selection.','image'=>null,'order'=>4],
  ['name'=>'Engineering Consultancy','slug'=>'engineering-consultancy','tagline'=>'Feasibility, audits & technical advisory.','description'=>'Studies, surveys, audits, reports, optimisation.','image'=>null,'order'=>5],
  ['name'=>'Procurement','slug'=>'procurement','tagline'=>'Verified pumps, valves & fire equipment sourcing.','description'=>'Pumps, valves, fire equipment, package systems.','image'=>null,'order'=>6],
];
if (!$industries) $industries = [
  ['name'=>'Oil & Gas','slug'=>'oil-gas','description'=>'Terminals, piping, utilities.','image'=>null],
  ['name'=>'LPG','slug'=>'lpg','description'=>'Storage, filling, piping, safety.','image'=>null],
  ['name'=>'Energy','slug'=>'energy','description'=>'Generation & infrastructure support.','image'=>null],
  ['name'=>'Manufacturing','slug'=>'manufacturing','description'=>'Process utilities & equipment.','image'=>null],
  ['name'=>'Petroleum Storage','slug'=>'petroleum-storage','description'=>'Tank farms, loading, fire protection.','image'=>null],
  ['name'=>'Commercial Infrastructure','slug'=>'commercial-infrastructure','description'=>'Fire protection & pumping systems.','image'=>null],
  ['name'=>'Utilities','slug'=>'utilities','description'=>'Water, booster & transfer systems.','image'=>null],
  ['name'=>'Industrial Processing','slug'=>'industrial-processing','description'=>'Process piping & plant utilities.','image'=>null],
];
$articles = [];
try { $articles = db()->query("SELECT a.*, c.name AS cat FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id WHERE a.published=1 ORDER BY a.published_at DESC LIMIT 3")->fetchAll(); } catch (Throwable $e) {}

$equipCats = [];
try { $equipCats = db()->query('SELECT * FROM equipment_categories ORDER BY `order` ASC LIMIT 4')->fetchAll(); } catch (Throwable $e) {}
if (!$equipCats) $equipCats = [
  ['name'=>'Pumps','slug'=>'pumps','description'=>'Firewater, process, transfer and booster pumps with sizing support.'],
  ['name'=>'Fire Protection Equipment','slug'=>'fire-protection-equipment','description'=>'Hydrants, monitors, foam equipment, valves, hose systems.'],
  ['name'=>'Mechanical Equipment','slug'=>'mechanical-equipment','description'=>'Valves, piping components, tanks, accessories.'],
  ['name'=>'LPG Equipment','slug'=>'lpg-equipment','description'=>'Vessels, vaporisers, piping, safety devices.'],
];
$eqImgs = ['pumps'=>'/industrial.jpg','fire-protection-equipment'=>'/fire.jpg','mechanical-equipment'=>'/petrol-storage.jpg','lpg-equipment'=>'/lpg.jpg'];

if (!$stats) $stats = [
  ['label'=>'Engineering Disciplines','value'=>'8','suffix'=>''],
  ['label'=>'Industries Served','value'=>'8','suffix'=>''],
  ['label'=>'Core Services','value'=>'8','suffix'=>''],
  ['label'=>'Regional Coverage','value'=>'EA','suffix'=>''],
];

// Small inline SVG icon set (stroke style, no external dependencies).
function ico(string $name, string $cls = 'h-7 w-7'): string {
  $p = [
    'compass'   => '<circle cx="12" cy="12" r="9"/><path d="M15.6 8.4l-2.2 5.2-5.2 2.2 2.2-5.2z"/>',
    'factory'   => '<path d="M3 20h18"/><path d="M5 20V10l4.5 2.8V10L14 12.8V10l4.5 2.8V20"/><path d="M16.5 10V6h2v4"/>',
    'briefcase' => '<rect x="3" y="7.5" width="18" height="12" rx="1.5"/><path d="M9 7.5V6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1.5"/><path d="M3 12.5h18"/>',
    'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/>',
    'cube'      => '<path d="M12 21l-8-4V7l8-4 8 4v10l-8 4z"/><path d="M4 7l8 4 8-4M12 11v10"/>',
    'check'     => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.3l2.4 2.4 4.8-5"/>',
    'building'  => '<path d="M4 20V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v15"/><path d="M15 9h4a1 1 0 0 1 1 1v10"/><path d="M2.5 20h19"/><path d="M7 8h3M7 12h3M7 16h3M11 8h1M11 12h1M11 16h1"/>',
    'shield'    => '<path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6z"/><path d="M9 11.5l2 2 4-4"/>',
    'pin'       => '<path d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
  ];
  return '<svg class="' . e($cls) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}

function svc_img($slug, $custom) {
  if ($custom) return $custom;
  $map = ['mechanical-engineering'=>'/mechanical.jpg','oil-gas-engineering'=>'/oil.jpg','fire-protection-engineering'=>'/fire.jpg','process-piping-engineering'=>'/petrol-storage.jpg','engineering-consultancy'=>'/industrial.jpg','procurement'=>'/procurement.jpg','project-management'=>'/commercial.jpg','qa-qc'=>'/utilities.jpg'];
  return $map[$slug] ?? '/industrial.jpg';
}
include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="relative bg-navy-950 overflow-hidden">
  <div class="absolute inset-0">
    <img src="/heroimage.jpg" alt="Oil and gas storage terminal with tank farm and process piping" class="h-full w-full object-cover">
    <div class="absolute inset-0 bg-navy-950/60"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-navy-950/90 via-navy-950/40 to-navy-950/0"></div>
  </div>
  <div class="relative flex items-center min-h-[calc(100svh-12rem)]">
    <div class="w-full mx-auto max-w-7xl px-4 md:px-6 py-10 md:py-12">
      <div class="max-w-3xl">
        <div class="flex items-center gap-3">
          <span class="h-[3px] w-12 bg-accent"></span>
          <span class="text-xs font-bold uppercase tracking-[0.25em] text-steel-200">Ventron Mechanical Systems Ltd — Kenya • East Africa</span>
        </div>
        <h1 class="font-condensed mt-4 text-4xl md:text-5xl font-semibold uppercase leading-[1.05] text-white tracking-wide"><?= e($heroTitle) ?></h1>
        <p class="mt-4 text-base md:text-lg text-steel-200 leading-relaxed max-w-2xl"><?= e($heroSub) ?></p>
        <div class="mt-7 flex flex-wrap gap-3">
          <a href="/quote" class="bg-accent hover:bg-accent-dark text-white font-bold px-7 py-3.5 text-sm uppercase tracking-widest">Discuss Your Project →</a>
          <a href="/projects" class="border border-white/40 text-white font-bold px-7 py-3.5 hover:bg-white hover:text-navy-900 text-sm uppercase tracking-widest">View Projects</a>
        </div>
        <p class="mt-3 text-xs uppercase tracking-widest text-steel-300">✓ Scoped proposal in 2 business days &nbsp; ✓ Confidentiality on request &nbsp; ✓ Nairobi HQ, regional delivery</p>
        <div class="mt-5 flex flex-wrap gap-2">
          <?php foreach (['Mechanical Engineering','Oil & Gas','Fire Protection','LPG Systems','Industrial Projects'] as $c): ?>
          <span class="border border-white/25 bg-white/5 px-3 py-1.5 text-[11px] font-bold uppercase tracking-widest text-steel-100"><?= e($c) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="relative border-t border-white/10 bg-navy-950/80 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 md:px-6 py-3 flex gap-6 text-[11px] font-bold uppercase tracking-widest text-steel-300 overflow-x-auto whitespace-nowrap">
      <span>★ Safety-first engineering</span><span>★ Multidisciplinary delivery</span><span>★ QA/QC &amp; commissioning</span><span>★ Regional experience</span>
    </div>
  </div>
</section>

<!-- COMPANY STATISTICS STRIP -->
<section class="bg-white border-b border-steel-200" aria-label="Company statistics">
  <?php $statIcons = ['compass','factory','briefcase','globe']; ?>
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-8 md:py-10 grid grid-cols-2 md:grid-cols-4 gap-y-8 gap-x-6 md:divide-x divide-steel-200">
    <?php foreach (array_values($stats) as $i => $st): ?>
    <div class="flex items-center justify-center gap-3.5 md:px-6" data-reveal>
      <span class="text-accent shrink-0"><?= ico($statIcons[$i % 4], 'h-9 w-9') ?></span>
      <div>
        <div class="font-condensed text-2xl md:text-3xl font-bold text-navy-900 leading-none"><?= e($st['value']) ?><?= e($st['suffix'] ?? '') ?></div>
        <div class="text-[11px] font-bold uppercase tracking-widest text-steel-500 mt-1.5"><?= e($st['label']) ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="bg-white border-b border-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-5 flex flex-col md:flex-row md:items-center gap-3">
    <span class="text-xs font-bold uppercase tracking-widest text-steel-500 shrink-0">Trusted by teams at:</span>
    <div class="flex flex-wrap gap-x-6 gap-y-1.5 text-sm font-bold uppercase tracking-wide text-navy-900">
      <span>Petroleum terminals</span><span>LPG marketers</span><span>Manufacturers</span><span>Property developers</span><span>EPC contractors</span><span>Facility managers</span>
    </div>
  </div>
</section>

<section class="bg-white"><div class="mx-auto max-w-7xl px-4 md:px-6 py-16">
  <div data-reveal><p class="text-xs font-bold uppercase tracking-widest text-accent">Concept to commissioning</p>
  <h2 class="font-condensed text-3xl font-semibold uppercase text-navy-900 mt-2">Engineering Solutions From Concept to Commissioning</h2>
  <p class="mt-3 text-charcoal-700 max-w-3xl">Ventron supports clients through the full project lifecycle — from feasibility and design to procurement, construction support, inspection, testing and commissioning.</p></div>
  <div class="mt-8" data-reveal>
    <?php $steps = ['Concept','Feasibility','Engineering','Design','Procurement','Construction Support','Inspection','Testing','Commissioning']; ?>
    <!-- Desktop horizontal chain -->
    <div class="hidden md:flex items-stretch gap-0 overflow-x-auto">
      <?php foreach ($steps as $i => $s): ?>
      <div class="flex items-stretch flex-1" style="min-width:110px">
        <div class="flex-1 border-y-2 border-l-2 px-3 py-5 text-center <?= $i === 0 ? 'bg-navy-900 text-white border-navy-900' : ($i === count($steps)-1 ? 'bg-accent text-white border-accent' : 'bg-white border-steel-200') ?>" style="<?= $i === count($steps)-1 ? 'border-right-width:2px' : '' ?>">
          <div class="font-condensed text-xs font-bold <?= ($i === 0 || $i === count($steps)-1) ? 'text-white/70' : 'text-accent' ?>"><?= str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) ?></div>
          <div class="font-condensed text-[13px] font-semibold uppercase tracking-wide mt-1"><?= e($s) ?></div>
        </div>
        <?php if ($i < count($steps)-1): ?><div class="self-center px-0.5 text-accent font-bold">→</div><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <!-- Mobile two-column grid -->
    <ol class="md:hidden grid grid-cols-2 gap-3">
      <?php foreach ($steps as $i => $s): ?>
      <li class="bg-white border border-steel-200 border-t-4 p-4 <?= $i === 0 ? 'border-t-navy-900' : ($i === count($steps)-1 ? 'border-t-accent col-span-2' : 'border-t-steel-300') ?>">
        <span class="text-xs font-bold text-accent"><?= str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) ?></span>
        <div class="font-condensed font-semibold uppercase text-navy-900 leading-snug"><?= e($s) ?></div>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</div></section>

<!-- CORE SERVICES (three pillars) -->
<section class="bg-white"><div class="mx-auto max-w-7xl px-4 md:px-6 py-16">
  <div class="flex flex-wrap items-end justify-between gap-4" data-reveal>
    <div>
      <p class="text-xs font-bold uppercase tracking-widest text-accent">What we do</p>
      <h2 class="font-condensed text-3xl font-semibold uppercase text-navy-900 mt-2">Core Services</h2>
      <p class="mt-3 text-charcoal-700 max-w-3xl">Three integrated practices — engineering, procurement and project delivery — delivered by one multidisciplinary team.</p>
    </div>
  </div>
  <div class="mt-8 grid md:grid-cols-3 gap-5">
    <?php
    $pillars = [
      ['Engineering & Design','/services/mechanical-engineering','/mechanical.jpg','compass','Mechanical, process &amp; piping, oil &amp; gas and fire protection engineering — layouts, calculations, P&amp;IDs and specifications.'],
      ['Procurement & Equipment','/services/procurement','/procurement.jpg','cube','Firewater and process pumps, valves, piping materials and fire equipment — sourced, verified and documented.'],
      ['Project Delivery','/services/project-management','/commercial.jpg','check','Planning, site supervision, installation oversight, testing and commissioning support.'],
    ];
    foreach ($pillars as [$title, $href, $img, $ic, $txt]): ?>
    <a data-reveal href="<?= e($href) ?>" class="group bg-white border border-steel-200 hover:border-navy-900 hover:shadow-xl transition flex flex-col">
      <div class="relative h-52 overflow-hidden bg-navy-900">
        <img src="<?= e($img) ?>" alt="<?= e($title) ?>" loading="lazy" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
      </div>
      <div class="relative p-6 pt-9 flex flex-col flex-1">
        <div class="absolute -top-6 left-6 h-12 w-12 rounded-full bg-accent text-white grid place-items-center shadow-lg"><?= ico($ic, 'h-6 w-6') ?></div>
        <h3 class="font-condensed text-xl font-semibold uppercase text-navy-900 flex items-center justify-between gap-3"><?= e($title) ?> <span class="text-accent transition-transform group-hover:translate-x-1" aria-hidden="true">→</span></h3>
        <p class="mt-2 text-sm text-charcoal-700 flex-1"><?= $txt ?></p>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="bg-white border-y border-steel-200"><div class="mx-auto max-w-7xl px-4 md:px-6 py-16">
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-xs font-bold uppercase tracking-widest text-accent">Full service range</p><h2 class="font-condensed text-3xl font-semibold uppercase text-navy-900 mt-2">Core Engineering Services</h2></div>
    <a href="/services" class="text-sm font-bold text-accent">All services →</a>
  </div>
  <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php foreach ($services as $s): ?>
    <a data-reveal href="/services/<?= e($s['slug']) ?>" class="group bg-white border border-steel-200 hover:border-navy-900 hover:shadow-xl transition flex flex-col">
      <div class="relative h-44 overflow-hidden bg-navy-900">
        <img src="<?= e(svc_img($s['slug'], $s['image'] ?? null)) ?>" alt="<?= e($s['name']) ?>" loading="lazy" class="h-full w-full object-cover opacity-90 group-hover:scale-105 transition duration-500">
        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/80 to-transparent"></div>
        <div class="absolute bottom-3 left-4 text-white text-[11px] font-bold uppercase tracking-widest">Ventron / <?= e(str_pad((string)($s['order'] ?? 1), 2, '0', STR_PAD_LEFT)) ?></div>
      </div>
      <div class="p-5 flex flex-col flex-1">
        <h3 class="font-condensed text-lg font-semibold uppercase text-navy-900"><?= e($s['name']) ?></h3>
        <p class="mt-2 text-sm text-charcoal-700 flex-1"><?= e($s['tagline'] ?? substr((string)$s['description'], 0, 120)) ?></p>
        <span class="mt-4 text-sm font-bold text-accent">View capability ↗</span>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="bg-steel-100/60 border-y border-steel-200"><div class="mx-auto max-w-7xl px-4 md:px-6 py-16">
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-xs font-bold uppercase tracking-widest text-accent">Selected work</p><h2 class="font-condensed text-3xl font-semibold uppercase text-navy-900 mt-2">Featured Projects</h2></div>
    <a href="/projects" class="text-sm font-bold text-accent">All projects →</a>
  </div>
  <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <?php foreach ($projects as $p): ?>
    <a href="/projects/<?= e($p['slug']) ?>" class="group bg-navy-900 hover:border-accent border border-white/10 flex flex-col" data-reveal>
      <div class="relative h-52 overflow-hidden">
        <img src="<?= e($p['featured_image'] ?: '/petrol-storage.jpg') ?>" alt="<?= e($p['title']) ?>" loading="lazy" class="h-full w-full object-cover opacity-90 group-hover:scale-105 transition duration-500">
        <div class="absolute top-3 left-3 flex gap-2"><span class="bg-accent text-white text-[10px] font-bold uppercase px-2 py-1"><?= e($p['industry_name'] ?? 'Industrial') ?></span><span class="bg-navy-950/90 text-white text-[10px] font-bold px-2 py-1"><?= e($p['year']) ?></span></div>
      </div>
      <div class="p-5"><h3 class="font-condensed text-lg font-semibold uppercase text-white leading-snug"><?= e($p['title']) ?></h3>
      <p class="mt-1 text-xs uppercase tracking-widest text-steel-300"><?= e($p['location']) ?> • <?= e($p['client']) ?></p>
      <p class="mt-2 text-sm text-steel-200"><?= e(substr((string)$p['excerpt'], 0, 140)) ?></p>
      <span class="mt-3 inline-flex items-center gap-1 text-sm font-bold text-accent">View project <span aria-hidden="true">→</span></span></div>
    </a>
    <?php endforeach; ?>
    <?php if (!$projects): ?><p class="text-steel-500">Projects load from the database once imported — see Admin.</p><?php endif; ?>
  </div>
</div></section>

<section class="bg-navy-950"><div class="mx-auto max-w-7xl px-4 md:px-6 py-16">
  <p class="text-xs font-bold uppercase tracking-widest text-accent-light">Where we work</p>
  <h2 class="font-condensed text-3xl font-semibold uppercase text-white mt-2">Industries We Serve</h2>
  <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <?php foreach ($industries as $ind): ?>
    <a href="/industries" class="group relative h-64 overflow-hidden bg-navy-900 block" data-reveal>
      <img src="<?= e($ind['image'] ?? ind_image($ind['slug'] ?? '')) ?>" alt="<?= e($ind['name']) ?>" loading="lazy" class="absolute inset-0 h-full w-full object-cover opacity-70 group-hover:scale-105 transition duration-500">
      <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-950/30 to-transparent"></div>
      <div class="absolute bottom-0 p-5"><div class="h-[3px] w-8 bg-accent mb-2"></div>
        <h3 class="font-condensed text-xl font-semibold uppercase text-white"><?= e($ind['name']) ?></h3>
        <p class="mt-1 text-sm text-steel-200"><?= e(substr((string)$ind['description'], 0, 110)) ?></p>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div></section>

<!-- WHY VENTRON -->
<section class="bg-steel-100/60 border-y border-steel-200"><div class="mx-auto max-w-7xl px-4 md:px-6 py-16 grid lg:grid-cols-2 gap-10 items-center">
  <div data-reveal>
    <p class="text-xs font-bold uppercase tracking-widest text-accent">Why Ventron</p>
    <h2 class="font-condensed text-3xl font-semibold uppercase text-navy-900 mt-2">Engineering judgements you can build on</h2>
    <p class="mt-3 text-charcoal-700 max-w-xl">Design decisions grounded in calculations, site reality and regional delivery experience.</p>
    <ul class="mt-6 space-y-4">
      <?php foreach ([
        ['compass','Calculation-led Design','Sizing, hydraulics and system curves verified before anything is specified.'],
        ['building','Brownfield Experience','Upgrades, retrofits and repairs around live terminals and operating plants.'],
        ['shield','Strong QA/QC','Material verification, inspection and documentation control through delivery.'],
        ['pin','Regional Delivery','Nairobi-based, delivering across Kenya and East Africa.'],
      ] as [$ic, $t, $d]): ?>
      <li class="flex gap-4">
        <span class="h-11 w-11 shrink-0 rounded-full bg-accent text-white grid place-items-center"><?= ico($ic, 'h-5 w-5') ?></span>
        <div><div class="font-condensed font-semibold uppercase text-navy-900"><?= e($t) ?></div><p class="text-sm text-charcoal-700 mt-0.5"><?= e($d) ?></p></div>
      </li>
      <?php endforeach; ?>
    </ul>
    <a href="/capabilities" class="mt-6 inline-block text-sm font-bold text-accent">Explore our capabilities →</a>
  </div>
  <div data-reveal>
    <img src="/whyus.png" alt="Piping and process engineering drawings — calculation-led design and documentation" loading="lazy" class="w-full h-72 lg:h-[430px] object-cover border border-steel-200 shadow-sm">
  </div>
</div></section>

<section class="bg-navy-900"><div class="relative mx-auto max-w-7xl px-4 md:px-6 py-16 grid lg:grid-cols-2 gap-10">
  <div>
    <p class="text-xs font-bold uppercase tracking-widest text-accent-light">Specialist practice</p>
    <h2 class="font-condensed text-3xl font-semibold uppercase text-white mt-2">Fire Protection Expertise</h2>
    <p class="mt-3 text-steel-200">Firewater storage, pump skids, ring mains, hydrants, monitors, foam and deluge — engineered with hydraulic rigour.</p>
    <ul class="mt-6 grid sm:grid-cols-2 gap-2.5 text-sm text-steel-100">
      <?php foreach (['Firewater storage & tanks','Diesel / electric / jockey pumps','Ring mains & sectional valves','Hydrants & monitors','Foam & deluge systems','Max. demand assessment','System curve & NPSH','Pipe sizing & velocity checks'] as $x): ?>
      <li class="flex gap-2 bg-white/5 border border-white/10 px-3 py-2.5">✓ <?= e($x) ?></li>
      <?php endforeach; ?>
    </ul>
    <a href="/services/fire-protection-engineering" class="mt-6 inline-block bg-accent px-6 py-3 text-sm font-bold uppercase tracking-widest text-white hover:bg-accent-dark">Fire protection capability →</a>
  </div>
  <div class="grid gap-4">
    <img src="/fire.jpg" alt="Firewater pumps" class="h-64 w-full object-cover border border-white/10">
    <div class="grid grid-cols-3 gap-4">
      <?php foreach ([['Flow','Demand & hydraulics'],['Pressure','System curves'],['Reliability','Duty / standby']] as [$a,$b]): ?>
      <div class="bg-navy-950 border border-white/10 p-4 text-center"><div class="font-condensed font-semibold text-white uppercase"><?= e($a) ?></div><div class="text-xs text-steel-300 mt-1"><?= e($b) ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</div></section>

<!-- EQUIPMENT & AUTOMATION -->
<section class="bg-steel-100/60 border-y border-steel-200"><div class="mx-auto max-w-7xl px-4 md:px-6 py-16">
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <p class="text-xs font-bold uppercase tracking-widest text-accent">Supply &amp; sourcing</p>
      <h2 class="font-condensed text-3xl font-semibold uppercase text-navy-900 mt-2">Equipment &amp; Automation</h2>
      <p class="mt-3 text-charcoal-700 max-w-3xl">Specified to duty, verified on delivery — pumps, fire protection equipment, mechanical components and LPG equipment.</p>
    </div>
    <a href="/equipment" class="text-sm font-bold text-accent">All equipment →</a>
  </div>
  <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <?php foreach ($equipCats as $c): ?>
    <a data-reveal href="/equipment" class="group bg-white border border-steel-200 hover:border-navy-900 hover:shadow-xl transition flex flex-col">
      <div class="relative h-44 overflow-hidden bg-navy-900">
        <img src="<?= e($eqImgs[$c['slug']] ?? '/industrial.jpg') ?>" alt="<?= e($c['name']) ?>" loading="lazy" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
      </div>
      <div class="px-5 py-4 flex items-center justify-between gap-3 bg-white">
        <h3 class="font-condensed text-[15px] font-semibold uppercase text-navy-900"><?= e($c['name']) ?></h3>
        <span class="text-accent font-bold transition-transform group-hover:translate-x-1" aria-hidden="true">→</span>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="bg-white"><div class="mx-auto max-w-7xl px-4 md:px-6 py-16">
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-xs font-bold uppercase tracking-widest text-accent">Knowledge</p><h2 class="font-condensed text-3xl font-semibold uppercase text-navy-900 mt-2">Latest Technical Insights</h2></div>
    <a href="/insights" class="text-sm font-bold text-accent">All insights →</a>
  </div>
  <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php foreach ($articles as $a): ?>
    <a href="/insights/<?= e($a['slug']) ?>" class="group border hover:border-navy-900 hover:shadow-lg flex flex-col bg-white" data-reveal>
      <img src="<?= e($a['featured_image'] ?: '/industrial.jpg') ?>" alt="<?= e($a['title']) ?>" loading="lazy" class="h-44 w-full object-cover">
      <div class="p-5 flex flex-col flex-1">
        <div class="flex items-center justify-between"><span class="text-[11px] font-bold uppercase tracking-widest text-accent"><?= e($a['cat'] ?? 'Engineering') ?></span><span class="text-[11px] text-steel-500"><?= read_minutes($a['content']) ?> min read</span></div>
        <h3 class="font-condensed mt-1.5 font-semibold uppercase text-navy-900 group-hover:text-accent"><?= e($a['title']) ?></h3>
        <p class="mt-1.5 text-sm text-charcoal-700 flex-1"><?= e(substr((string)$a['excerpt'], 0, 140)) ?></p>
        <span class="mt-3 inline-flex items-center gap-1 text-sm font-bold text-accent">Read article <span aria-hidden="true">→</span></span>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div></section>

<!-- PROJECT ENQUIRY CTA -->
<section class="relative bg-navy-950 overflow-hidden">
  <img src="/hero.png" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover">
  <div class="absolute inset-0 bg-navy-950/85"></div>
  <div class="relative mx-auto max-w-7xl px-4 md:px-6 py-16 md:py-20 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
    <div class="max-w-3xl">
      <h2 class="font-condensed text-3xl md:text-4xl font-semibold uppercase text-white tracking-wide leading-tight">Turn Your Project Requirements Into a Deliverable Engineering Solution</h2>
      <p class="mt-3 text-steel-200">Discuss your engineering, procurement and project delivery requirements with our team.</p>
    </div>
    <div class="flex flex-wrap gap-3 shrink-0">
      <a href="/quote" class="bg-accent hover:bg-accent-dark text-white font-bold px-7 py-3.5 text-sm uppercase tracking-widest">Request a Proposal →</a>
      <a href="<?= e(wa_default()) ?>" target="_blank" rel="noopener" class="bg-[#25D366] hover:brightness-95 text-white font-bold px-7 py-3.5 text-sm uppercase tracking-widest">Chat on WhatsApp →</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
