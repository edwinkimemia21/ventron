<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'About Us | Ventron Mechanical Systems Ltd';
$page_desc = 'Ventron Mechanical Systems Ltd — engineering, procurement and project-delivery partner for industrial, oil & gas, LPG and fire protection projects in Kenya and East Africa.';
$page_path = '/about';
include __DIR__ . '/includes/header.php';
$values = ['Safety','Integrity','Technical Excellence','Quality','Reliability','Innovation','Client Partnership'];
?>
<?= page_hero('About Ventron', 'An engineering, procurement, consultancy and project-delivery partner for industrial clients across Kenya and East Africa.', [['Home','/'],['About',null]], '/industrial.jpg') ?>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid lg:grid-cols-2 gap-10">
    <div data-reveal>
      <?= section_heading('Company overview', 'Who we are', 'Ventron Mechanical Systems Ltd is a Kenya-based engineering company serving oil & gas, LPG, energy, industrial, fire protection, mechanical systems and infrastructure projects. We combine design engineering, equipment sourcing, site supervision and QA/QC so clients get safe, maintainable, cost-effective plants — not just drawings.') ?>
      <div class="mt-6 grid sm:grid-cols-2 gap-4">
        <div class="border border-steel-200 p-5"><div class="text-accent font-bold">✓</div><h3 class="font-condensed mt-2 font-semibold uppercase text-navy-900">Mission</h3><p class="text-sm text-charcoal-700 mt-1">To deliver safe, reliable, technically sound, and cost-effective engineering solutions.</p></div>
        <div class="border border-steel-200 p-5"><div class="text-accent font-bold">◉</div><h3 class="font-condensed mt-2 font-semibold uppercase text-navy-900">Vision</h3><p class="text-sm text-charcoal-700 mt-1">To become a trusted engineering and project-delivery partner across East Africa.</p></div>
      </div>
    </div>
    <div data-reveal>
      <img src="/industrial.jpg" alt="Engineers reviewing mechanical installation" class="h-72 w-full object-cover">
      <div class="mt-4 bg-navy-900 text-steel-200 p-5 text-sm leading-relaxed"><strong class="text-white">Engineering philosophy:</strong> safety, compliance, lifecycle performance, maintainability, reliability and cost-effectiveness — engineered in from concept, verified through commissioning.</div>
    </div>
  </div>
</section>
<section class="bg-steel-100/60 border-y border-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= section_heading('Core values', 'What guides our engineering') ?>
    <div class="mt-6 flex flex-wrap gap-2"><?php foreach ($values as $v): ?><span class="bg-navy-900 text-white text-xs font-bold uppercase tracking-widest px-4 py-2.5"><?= e($v) ?></span><?php endforeach; ?></div>
  </div>
</section>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid lg:grid-cols-2 gap-10">
    <div>
      <?= section_heading('Geographic coverage', 'Kenya & East Africa', 'Headquartered in Nairobi, Kenya, delivering regional industrial projects — depots, terminals, manufacturing plants, commercial infrastructure and utility systems.') ?>
      <ul class="mt-5 grid grid-cols-2 gap-2 text-sm font-semibold text-navy-900"><?php foreach (['Kenya — HQ Nairobi','Uganda','Tanzania','Rwanda','Ethiopia','Regional industrial sites'] as $x): ?><li class="border border-steel-200 px-3 py-2.5 bg-steel-100/50"><?= e($x) ?></li><?php endforeach; ?></ul>
    </div>
    <div class="bg-navy-950 p-6 text-sm text-steel-200 leading-relaxed">
      <h3 class="font-condensed uppercase text-white font-semibold tracking-wide">Multidisciplinary scope</h3>
      <p class="mt-2">Mechanical engineering • Oil &amp; gas • LPG systems • Fire protection &amp; firewater • Process piping • Industrial equipment • Consultancy • Procurement • Construction management • QA/QC • Commissioning.</p>
      <p class="mt-3">We work with oil &amp; gas companies, LPG operators, manufacturers, energy developers, contractors, consultants and facility managers.</p>
    </div>
  </div>
</section>
<section class="bg-navy-950">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= section_heading('Why clients choose us', 'The Ventron difference', 'What changes when your engineering partner owns the outcome — not just the drawings.', true) ?>
    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ([['Calculation-first','Every recommendation backed by numbers you can audit — never rules of thumb.'],['Single accountability','Design, procurement, supervision and QA/QC from one team. One throat to choke.'],['Brownfield specialists','Live depots, operating plants, occupied buildings — we engineer around production.'],['Documentation obsession','P&IDs, datasheets, test records and as-builts your team inherits and auditors love.']] as [$t,$d]): ?>
      <div class="bg-white/5 border border-white/10 p-5 hover:border-accent transition">
        <h3 class="font-condensed font-semibold uppercase text-white"><?= e($t) ?></h3>
        <p class="mt-1.5 text-sm text-steel-200"><?= e($d) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?= cta_section('Work with engineers who own the outcome', 'Tell us about your plant or project — get a scoped proposal with deliverables, timeline and fee within 2 business days.') ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
