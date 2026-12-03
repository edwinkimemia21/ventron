<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/services-rich.php';
$slug = trim($_GET['slug'] ?? '');
$rich = $SERVICES_RICH[$slug] ?? null;
if (!$rich) { http_response_code(404); $page_title='Service not found | Ventron'; include __DIR__.'/includes/header.php'; echo '<div class="mx-auto max-w-3xl px-4 py-20 text-center"><h1 class="font-condensed text-3xl uppercase text-navy-900">Service not found</h1><a class="text-accent font-bold" href="/services">All services</a></div>'; include __DIR__.'/includes/footer.php'; exit; }
$db = null;
try { $st = db()->prepare("SELECT * FROM services WHERE slug=? AND published=1 LIMIT 1"); $st->execute([$slug]); $db = $st->fetch() ?: null; } catch (Throwable $e) {}
$heroImg = ($db['image'] ?? null) ?: svc_image($slug);
$page_title = $rich['name'] . ' | Ventron Mechanical Systems Ltd';
$page_desc = $rich['description'];
$page_path = '/services/' . $slug;
$page_image = $heroImg;
$page_keywords = $rich['name'] . ' Kenya, ' . $rich['tagline'] . ', ' . default_keywords();
$insights = [];
try {
  foreach ($rich['insights'] as $is) {
    $st = db()->prepare("SELECT a.*, c.name AS cat FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id WHERE a.slug=? AND a.published=1 LIMIT 1");
    $st->execute([$is]); $row = $st->fetch();
    if ($row) $insights[] = $row;
  }
} catch (Throwable $e) {}
$others = array_filter(array_keys($SERVICES_RICH), fn($k) => $k !== $slug);
$others = array_slice(array_values($others), 0, 5);
function svc_heading($kicker, $title, $text = '') {
  return '<p class="text-xs font-bold uppercase tracking-widest text-accent">' . htmlspecialchars($kicker) . '</p>'
    . '<h2 class="font-condensed text-3xl font-semibold uppercase text-navy-900 mt-2">' . htmlspecialchars($title) . '</h2>'
    . ($text ? '<p class="mt-3 text-charcoal-700 max-w-3xl">' . htmlspecialchars($text) . '</p>' : '');
}
include __DIR__ . '/includes/header.php';
?>
<!-- HERO -->
<section class="relative bg-navy-950 overflow-hidden">
  <img src="<?= e($heroImg) ?>" alt="<?= e($rich['name']) ?>" class="absolute inset-0 h-full w-full object-cover opacity-55">
  <div class="absolute inset-0 bg-gradient-to-r from-navy-950/90 via-navy-950/55 to-transparent"></div>
  <div class="relative mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= breadcrumb([['Home','/'],['Services','/services'],[$rich['name'],null]]) ?>
    <h1 class="font-condensed mt-4 text-4xl md:text-5xl font-semibold uppercase text-white"><?= e($rich['name']) ?></h1>
    <p class="mt-3 max-w-2xl text-steel-200"><?= e($rich['tagline']) ?> <?= e($rich['description']) ?></p>
    <div class="mt-6 flex flex-wrap gap-3">
      <a href="/quote" class="bg-accent px-6 py-3 text-sm font-bold uppercase tracking-widest text-white hover:bg-accent-dark">Discuss This Project →</a>
      <a href="/contact" class="border border-white/40 px-6 py-3 text-sm font-bold uppercase tracking-widest text-white hover:bg-white hover:text-navy-900">Talk to engineering</a>
    </div>
    <p class="mt-4 flex items-center gap-2 text-xs uppercase tracking-widest text-steel-300">◷ Scoped proposal within 2 business days of receiving drawings or BOQ</p>
  </div>
</section>

<!-- OUTCOME STRIP -->
<section class="bg-navy-900 border-y border-white/10">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-6 flex flex-col md:flex-row md:items-center gap-3">
    <span class="bg-accent text-white text-[11px] font-bold uppercase tracking-widest px-3 py-1.5 shrink-0">The outcome</span>
    <p class="text-white font-semibold"><?= e($rich['outcome']) ?></p>
  </div>
</section>

<!-- INTRO + ASIDE -->
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid lg:grid-cols-3 gap-10 items-start">
    <div class="lg:col-span-2" data-reveal>
      <?= svc_heading('Why Ventron for this', 'What ' . strtolower($rich['name']) . ' delivers') ?>
      <?php foreach ($rich['intro'] as $t): ?><p class="mt-4 text-charcoal-700 leading-relaxed"><?= e($t) ?></p><?php endforeach; ?>
      <?php if (!empty($db['content'])): ?><p class="mt-4 text-charcoal-700 leading-relaxed"><?= nl2br_e($db['content']) ?></p><?php endif; ?>
    </div>
    <aside class="bg-navy-950 p-6 lg:sticky lg:top-28">
      <h3 class="font-condensed uppercase text-white font-semibold tracking-wide">Start with a scope review — free</h3>
      <p class="mt-2 text-sm text-steel-200">Send drawings, BOQs or site photos. We respond with scope, deliverables, timeline and fee — no obligation.</p>
      <a href="/quote" class="mt-4 inline-flex bg-accent px-5 py-2.5 font-bold text-white text-sm uppercase tracking-widest hover:bg-accent-dark">Discuss Your Project →</a>
    </aside>
  </div>
</section>

<!-- SUB-SERVICES -->
<section class="bg-steel-100/60 border-y border-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= svc_heading('Full scope', 'Sub-services included', 'Every engagement is scoped from these building blocks — you pay for what your project needs, nothing more.') ?>
    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ($rich['subServices'] as $i => [$t,$d]): ?>
      <div class="bg-white border border-steel-200 border-t-4 border-t-navy-900 p-5 hover:border-t-accent hover:shadow-md transition" data-reveal>
        <span class="font-condensed text-xs font-bold text-accent"><?= str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) ?></span>
        <h3 class="font-condensed mt-1 font-semibold uppercase text-navy-900 leading-snug"><?= e($t) ?></h3>
        <p class="mt-1.5 text-sm text-charcoal-700"><?= e($d) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PROCESS + ENGAGEMENTS -->
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid lg:grid-cols-2 gap-10">
    <div>
      <?= svc_heading('Delivery', 'How we deliver') ?>
      <ol class="mt-6 space-y-4">
        <?php foreach ($rich['process'] as $i => [$t,$d]): ?>
        <li class="flex gap-4 border border-steel-200 p-5">
          <span class="font-condensed text-3xl font-bold text-accent shrink-0"><?= str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) ?></span>
          <div><h3 class="font-condensed font-semibold uppercase text-navy-900"><?= e($t) ?></h3><p class="mt-1 text-sm text-charcoal-700"><?= e($d) ?></p></div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
    <div>
      <?= svc_heading('Typical work', 'Engagements we take on') ?>
      <ul class="mt-6 space-y-2.5">
        <?php foreach ($rich['engagements'] as $eg): ?>
        <li class="flex gap-2.5 bg-navy-950 text-steel-100 text-sm font-semibold px-4 py-3.5"><span class="text-accent-light shrink-0 mt-0.5">✓</span> <?= e($eg) ?></li>
        <?php endforeach; ?>
      </ul>
      <div class="mt-6 border border-steel-200 border-l-4 border-l-accent p-5">
        <h3 class="font-condensed uppercase font-semibold text-navy-900">▤ Standard deliverables</h3>
        <p class="mt-2 text-sm text-charcoal-700"><?= e(implode(' • ', $rich['deliverables'])) ?></p>
      </div>
    </div>
  </div>
</section>

<!-- RELATED INSIGHTS -->
<?php if ($insights): ?>
<section class="bg-steel-100/60 border-t border-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-12">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <?= svc_heading('Learn more', 'Related technical guides') ?>
      <a href="/insights" class="text-sm font-bold text-accent">All insights →</a>
    </div>
    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($insights as $art): ?>
      <a href="/insights/<?= e($art['slug']) ?>" class="border border-steel-200 bg-white hover:border-navy-900 hover:shadow-md group">
        <img src="<?= e($art['featured_image'] ?: '/industrial.jpg') ?>" alt="<?= e($art['title']) ?>" class="h-36 w-full object-cover" loading="lazy">
        <div class="p-4"><span class="text-[11px] font-bold uppercase tracking-widest text-accent"><?= e($art['cat'] ?? '') ?></span>
        <h3 class="font-condensed mt-1 font-semibold uppercase text-sm text-navy-900 group-hover:text-accent leading-snug"><?= e($art['title']) ?></h3></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- RELATED SERVICES -->
<section class="bg-white border-t border-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-10 flex flex-wrap items-center gap-2.5">
    <span class="text-xs font-bold uppercase tracking-widest text-steel-500 mr-2">Often combined with:</span>
    <?php foreach ($others as $k): ?>
    <a href="/services/<?= e($k) ?>" class="border border-steel-300 px-4 py-2 text-sm font-semibold text-navy-900 hover:border-accent hover:text-accent"><?= e($SERVICES_RICH[$k]['name']) ?></a>
    <?php endforeach; ?>
  </div>
</section>

<?= cta_section('Get this engineered right, first time', 'Send drawings, BOQs or site photos — receive a scoped proposal with deliverables, timeline and fee within 2 business days.') ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
