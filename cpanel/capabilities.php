<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'Engineering Capabilities | Ventron Mechanical Systems Ltd';
$page_desc = '2D/3D CAD, P&IDs, hydraulic modelling, pump sizing, NPSH, system curves, equipment specification and technical documentation.';
$page_path = '/capabilities';
$groups = [
  ['Design', ['Mechanical design','Piping design','Equipment layout','General arrangement drawings','Plant layout']],
  ['CAD', ['2D CAD drafting','3D modelling','Equipment modelling','Isometric support','As-built updates']],
  ['Documentation', ['P&IDs','Datasheets','Specifications','Technical reports','O&M input documentation']],
  ['Analysis', ['Hydraulic calculations','Pump sizing & selection','Pressure loss & velocity','Flow analysis','NPSH analysis','System curve analysis','Maximum water demand']],
];
include __DIR__ . '/includes/header.php';
?>
<?= page_hero('Engineering Capabilities', 'The calculations, models and documents behind safe, operable plants.', [['Home','/'],['Capabilities',null]], '/utilities.jpg') ?>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= section_heading('Evidence', 'Calculation-led delivery', 'Every system we design is backed by models, checks and documents your team can operate from.') ?>
    <div class="mt-8 grid sm:grid-cols-3 gap-4">
      <?php foreach ([['/mechanical.jpg','Design review','Engineers verifying layouts and calculations'],['/petrol-storage.jpg','Piping analysis','Routing, sizing and support verification'],['/fire.jpg','Fire systems','Hydraulics, demand and pump verification']] as [$src,$t,$d]): ?>
      <figure class="relative h-56 overflow-hidden bg-navy-900 group">
        <img src="<?= e($src) ?>" alt="<?= e($d) ?>" loading="lazy" class="absolute inset-0 h-full w-full object-cover opacity-80 group-hover:scale-105 transition duration-500">
        <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-transparent to-transparent"></div>
        <figcaption class="absolute bottom-0 p-4"><div class="font-condensed uppercase font-semibold text-white"><?= e($t) ?></div><div class="text-xs text-steel-200"><?= e($d) ?></div></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <div class="mt-8 grid md:grid-cols-2 gap-5">
      <?php foreach ($groups as [$gt,$items]): ?>
      <div class="border border-steel-200 bg-white">
        <div class="bg-navy-900 px-5 py-3 font-condensed uppercase tracking-widest text-white text-sm"><?= e($gt) ?></div>
        <ul class="p-5 space-y-2 text-sm text-charcoal-700"><?php foreach ($items as $i): ?><li class="flex gap-2 border-b border-steel-100 pb-2"><span class="text-accent font-bold">▸</span> <?= e($i) ?></li><?php endforeach; ?></ul>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="bg-navy-900">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-12">
    <?= section_heading('Calculation sample', 'Pump duty verification workflow', 'Demand → network model → system curve → pump selection → NPSH check → velocity & pressure verification → datasheet.', true) ?>
    <div class="mt-6 overflow-x-auto"><table class="w-full text-sm text-left spec-table bg-white"><thead><tr class="bg-navy-950 text-white"><th>Step</th><th>Input</th><th>Output</th></tr></thead><tbody>
      <?php foreach ([['1. Demand','Hazard / process flow cases','Design flow (m³/h)'],['2. Network model','Pipe routing, lengths, fittings','System curve'],['3. Pump match','Candidate curves','Duty point & efficiency'],['4. NPSH','Suction layout, vapour pressure','NPSHa > NPSHr margin'],['5. Verification','Velocities, pressures','Sized pipes, datasheet']] as $r): ?>
      <tr><?php foreach ($r as $c): ?><td><?= e($c) ?></td><?php endforeach; ?></tr>
      <?php endforeach; ?>
    </tbody></table></div>
  </div>
</section>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
