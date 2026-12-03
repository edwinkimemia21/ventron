<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'Industries | Ventron Mechanical Systems Ltd';
$page_desc = 'Oil & gas, LPG, energy, manufacturing, petroleum storage, commercial infrastructure and utilities — industry-specific engineering.';
$page_path = '/industries';
$rows = [];
try { $rows = db()->query('SELECT * FROM industries ORDER BY `order` ASC')->fetchAll(); } catch (Throwable $e) {}
if (!$rows) $rows = [
  ['name'=>'Oil & Gas','slug'=>'oil-gas','description'=>'Terminals, piping, utilities.','challenges'=>'Safe containment, reliable transfer, fire protection.','systems'=>'Tank farms, loading racks, process piping, pumps.','image'=>null],
  ['name'=>'LPG','slug'=>'lpg','description'=>'Storage, filling, piping and safety systems.','challenges'=>'Leak prevention, pressure control, emergency response.','systems'=>'Vessel layout, filling manifolds, piping, fire interface.','image'=>null],
  ['name'=>'Energy','slug'=>'energy','description'=>'Generation support, renewables integration, utility networks.','challenges'=>'Plant availability, utility reliability.','systems'=>'Cooling, fuel handling, fire protection, pumping.','image'=>null],
  ['name'=>'Manufacturing','slug'=>'manufacturing','description'=>'Steam, compressed air, process water, equipment integration.','challenges'=>'Uptime, utility cost, expansion tie-ins.','systems'=>'Boiler/steam, air, water, process piping.','image'=>null],
  ['name'=>'Petroleum Storage','slug'=>'petroleum-storage','description'=>'Depots and terminals: transfer piping, loading racks, firewater.','challenges'=>'Throughput, loss control, audit compliance.','systems'=>'Transfer piping, loading, tank gauging interfaces, firewater.','image'=>null],
  ['name'=>'Commercial Infrastructure','slug'=>'commercial-infrastructure','description'=>'Fire protection, booster and transfer pumping for developments.','challenges'=>'Code compliance, commissioning evidence.','systems'=>'Hydrants, hose reels, booster sets, detection interfaces.','image'=>null],
  ['name'=>'Utilities','slug'=>'utilities','description'=>'Water, booster, firewater networks for campuses and utilities.','challenges'=>'Pressure management, continuity of supply.','systems'=>'Booster stations, storage, distribution, firewater.','image'=>null],
  ['name'=>'Industrial Processing','slug'=>'industrial-processing','description'=>'Process piping, equipment integration, plant utilities.','challenges'=>'Process stability, hygiene/safety zoning.','systems'=>'Process piping, skids, utilities, drains and vents.','image'=>null],
];
$imgs = ['oil-gas'=>'/oil.jpg','lpg'=>'/lpg.jpg','energy'=>'/hero.png','manufacturing'=>'/industrial.jpg','petroleum-storage'=>'/petrol-storage.jpg','commercial-infrastructure'=>'/commercial.jpg','utilities'=>'/utilities.jpg','industrial-processing'=>'/mechanical.jpg'];
$def = '/industrial.jpg';
include __DIR__ . '/includes/header.php';
?>
<?= page_hero('Industries We Serve', 'Each industry: challenges, relevant services, typical systems and Ventron capabilities.', [['Home','/'],['Industries',null]], '/oil.jpg') ?>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid md:grid-cols-2 gap-5">
    <?php foreach ($rows as $r): ?>
    <article class="border border-steel-200 border-t-4 border-t-accent bg-white hover:shadow-lg transition overflow-hidden">
      <img src="<?= e($r['image'] ?? $imgs[$r['slug']] ?? $def) ?>" alt="<?= e($r['name']) ?> industrial plant" class="h-48 w-full object-cover" loading="lazy">
      <div class="p-6">
        <h2 class="font-condensed text-xl font-semibold uppercase text-navy-900"><?= e($r['name']) ?></h2>
        <p class="mt-2 text-sm text-charcoal-700 leading-relaxed"><?= e($r['description']) ?></p>
        <?php if (!empty($r['challenges'])): ?><p class="mt-2 text-sm text-charcoal-700"><strong class="text-navy-900">Challenges:</strong> <?= e($r['challenges']) ?></p><?php endif; ?>
        <?php if (!empty($r['systems'])): ?><p class="mt-1 text-sm text-charcoal-700"><strong class="text-navy-900">Typical systems:</strong> <?= e($r['systems']) ?></p><?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
