<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'Equipment & Procurement | Ventron Mechanical Systems Ltd';
$page_desc = 'Firewater pumps, process pumps, fire protection equipment, valves, piping components and LPG equipment — sourced and verified.';
$page_path = '/equipment';
$cats = []; $items = [];
try {
  $cats = db()->query('SELECT * FROM equipment_categories ORDER BY `order` ASC')->fetchAll();
  $items = db()->query('SELECT * FROM equipment WHERE published=1 ORDER BY name')->fetchAll();
} catch (Throwable $e) {}
if (!$cats) $cats = [
  ['id'=>'x','name'=>'Pumps','slug'=>'pumps','description'=>'Firewater, process, transfer and booster pumps with sizing support.'],
  ['id'=>'x','name'=>'Fire Protection Equipment','slug'=>'fire-protection-equipment','description'=>'Hydrants, monitors, foam equipment, valves, hose systems.'],
  ['id'=>'x','name'=>'Mechanical Equipment','slug'=>'mechanical-equipment','description'=>'Valves, piping components, tanks, accessories.'],
  ['id'=>'x','name'=>'LPG Equipment','slug'=>'lpg-equipment','description'=>'Vessels, vaporisers, piping, safety devices.'],
];
$catImgs = ['pumps'=>'/mechanical.jpg','fire-protection-equipment'=>'/fire.jpg','mechanical-equipment'=>'/industrial.jpg','lpg-equipment'=>'/lpg.jpg'];
include __DIR__ . '/includes/header.php';
?>
<?= page_hero('Equipment & Procurement', 'Specified to duty, verified on delivery. No prices listed — request a quote for project pricing.', [['Home','/'],['Equipment',null]], '/procurement.jpg') ?>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 space-y-8">
    <?php foreach ($cats as $c): $list = array_values(array_filter($items, fn($i) => ($i['category_id'] ?? null) === $c['id'])); ?>
    <div class="border border-steel-200 overflow-hidden">
      <div class="flex flex-wrap justify-between items-center gap-3 bg-navy-900 pl-0 pr-5 py-0">
        <div class="flex items-center gap-4">
          <img src="<?= e($c['image'] ?? $catImgs[$c['slug']] ?? $catImgs['pumps']) ?>" alt="<?= e($c['name']) ?>" loading="lazy" class="h-[76px] w-32 object-cover hidden sm:block">
          <div class="py-4 pl-4 sm:pl-0"><h2 class="font-condensed uppercase text-white font-semibold"><?= e($c['name']) ?></h2><p class="text-xs text-steel-300"><?= e($c['description'] ?? '') ?></p></div>
        </div>
        <a href="/quote" class="bg-accent text-white text-xs font-bold uppercase tracking-widest px-4 py-2.5 hover:bg-accent-dark my-3">Request a Quote</a>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-px bg-steel-200">
        <?php if ($list): foreach ($list as $it): ?>
        <div class="bg-white p-5"><h3 class="font-semibold text-navy-900"><?= e($it['name']) ?></h3><p class="text-sm text-charcoal-700 mt-1"><?= e($it['description']) ?></p></div>
        <?php endforeach; else: ?>
        <div class="bg-white p-5 text-sm text-charcoal-700 col-span-full">Full range available on enquiry — send your BOQ or datasheet for sourcing and verification.</div>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?= section_heading('Process', 'How procurement works', 'Enquiry → datasheet & duty confirmation → sourcing & technical comparison → client approval → supply, inspection and documentation.') ?>
  </div>
</section>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
