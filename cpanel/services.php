<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'Services | Ventron Mechanical Systems Ltd';
$page_desc = 'Mechanical, oil & gas, LPG, fire protection, process & piping, consultancy, procurement, project management and QA/QC services.';
$page_path = '/services';
$services = [];
try { $services = db()->query('SELECT * FROM services WHERE published=1 ORDER BY `order` ASC')->fetchAll(); } catch (Throwable $e) {}
include __DIR__ . '/includes/header.php';
?>
<?= page_hero('Engineering Services', 'Design, analysis, procurement and delivery — scoped clearly, documented thoroughly, built for operation.', [['Home','/'],['Services',null]], '/mechanical.jpg') ?>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= section_heading('Capabilities', 'Eight service lines, one accountable partner') ?>
    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php if ($services): foreach ($services as $s): ?>
      <a href="/services/<?= e($s['slug']) ?>" class="group bg-white border border-steel-200 hover:border-navy-900 hover:shadow-xl transition flex flex-col">
        <div class="relative h-44 overflow-hidden bg-navy-900">
          <img src="<?= e($s['image'] ?: svc_image($s['slug'])) ?>" alt="<?= e($s['name']) ?>" loading="lazy" class="h-full w-full object-cover opacity-90 group-hover:scale-105 transition duration-500">
          <div class="absolute inset-0 bg-gradient-to-t from-navy-950/80 to-transparent"></div>
          <div class="absolute bottom-3 left-4 flex items-center gap-2 text-white"><span class="text-[11px] font-bold uppercase tracking-widest">Ventron / <?= e(str_pad((string)($s['order'] ?? 1), 2, '0', STR_PAD_LEFT)) ?></span></div>
        </div>
        <div class="p-5 flex flex-col flex-1">
          <h3 class="font-condensed text-lg font-semibold uppercase tracking-wide text-navy-900"><?= e($s['name']) ?></h3>
          <p class="mt-2 text-sm text-charcoal-700 leading-relaxed flex-1"><?= e($s['tagline'] ?: substr((string)$s['description'], 0, 120)) ?></p>
          <span class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-accent">View capability ↗</span>
        </div>
      </a>
      <?php endforeach; else: ?>
      <p class="text-charcoal-700">Services are being updated. Contact us for scope details.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
<section class="bg-navy-900 border-y border-white/10">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <p class="text-white font-semibold max-w-2xl">One accountable partner from concept to commissioning — design, procurement, supervision and QA/QC under one roof. No finger-pointing between designer, supplier and installer.</p>
    <a href="/quote" class="bg-accent hover:bg-accent-dark text-white text-sm font-bold uppercase tracking-widest px-6 py-3 shrink-0 text-center">Discuss Your Project</a>
  </div>
</section>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
