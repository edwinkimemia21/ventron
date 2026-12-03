<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'HSE — Health, Safety & Environment | Ventron Mechanical Systems Ltd';
$page_desc = 'Safety-first engineering: safe design, risk reduction, site safety, environmental care and regulatory compliance.';
$page_path = '/hse';
$principles = [
  ['Design out risk early','Hazard identification during concept and FEED — when changes cost lines on paper, not shutdowns. Separation distances, relief philosophy, drainage and access are fixed before steel is ordered.'],
  ['Safe construction','Method statements, lifting plans, hot-work control and contractor coordination for brownfield tie-ins in live depots and plants.'],
  ['Safe operation & maintenance','Valve reachability, isolation philosophy, vents and drains, access platforms and maintainable layouts — because the plant must be operable by your team for decades.'],
  ['Environmental care','Oily-water segregation, spill containment, bund drainage discipline and waste management planned into the design, not bolted on.'],
];
$topics = ['Safety-first engineering','Risk reduction by design','Site safety practices','Environmental considerations','Safe design reviews','Regulatory compliance support','Contractor safety coordination','Engineering risk assessments'];
include __DIR__ . '/includes/header.php';
?>
<?= page_hero('Health, Safety & Environment', 'Safety is engineered in — not inspected in. We design for safe construction, operation and maintenance.', [['Home','/'],['HSE',null]], '/fire.jpg') ?>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid lg:grid-cols-2 gap-10 items-start">
    <div>
      <?= section_heading('Approach', 'Safe design, safe delivery', 'Four principles govern every Ventron engagement, from a pump replacement to a full terminal development.') ?>
      <div class="mt-6 space-y-4">
        <?php foreach ($principles as $i => [$t,$d]): ?>
        <div class="flex gap-4 border border-steel-200 p-5">
          <span class="font-condensed text-2xl font-bold text-accent shrink-0"><?= str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) ?></span>
          <div><h2 class="font-condensed font-semibold uppercase text-navy-900"><?= e($t) ?></h2><p class="mt-1 text-sm text-charcoal-700 leading-relaxed"><?= e($d) ?></p></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="space-y-4 lg:sticky lg:top-28">
      <img src="/industrial.jpg" alt="Engineers conducting a safety review on site" class="h-80 w-full object-cover">
      <div class="bg-navy-900 p-6">
        <h3 class="font-condensed uppercase text-white font-semibold tracking-wide">Site safety coordination</h3>
        <p class="mt-2 text-sm text-steel-200 leading-relaxed">Permit-to-work interfaces, toolbox-talk inputs, shutdown sequencing and supervision support for works inside operating petroleum, LPG and manufacturing facilities.</p>
      </div>
    </div>
  </div>
</section>
<section class="bg-steel-100/60 border-y border-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-12">
    <?= section_heading('Coverage', 'HSE topics we address') ?>
    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ($topics as $t): ?><div class="bg-white border border-steel-200 p-5 flex gap-2.5 text-sm font-semibold text-navy-900"><span class="text-accent shrink-0">✓</span><?= e($t) ?></div><?php endforeach; ?>
    </div>
    <p class="mt-6 text-sm text-charcoal-700 max-w-3xl leading-relaxed">Note: Ventron does not claim third-party HSE certifications on this site. Project-specific safety plans, method statements and compliance documentation are provided per engagement.</p>
  </div>
</section>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
