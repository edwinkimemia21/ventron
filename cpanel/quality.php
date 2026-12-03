<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'Quality Assurance | Ventron Mechanical Systems Ltd';
$page_desc = 'Design review, documentation control, inspection, testing, material verification and commissioning checks.';
$page_path = '/quality';
$stages = [
  ['Design checking','Independent review of calculations, layouts and datasheets before issue — errors are cheapest on screen.'],
  ['Document control','Revision discipline on P&IDs, isometrics and specs so construction always builds from the current issue.'],
  ['Material verification','Mill certs, ratings and specification compliance checked on delivery, before installation.'],
  ['Installation inspection','Line walks, support checks, flange and weld verification against isometrics.'],
  ['Testing & witnessing','Hydrotest, flushing, flow tests and loop checks with recorded, traceable results.'],
  ['Commissioning checks','Pre-startup punch lists, cause-and-effect verification and handover documentation.'],
];
include __DIR__ . '/includes/header.php';
?>
<?= page_hero('Quality Assurance', 'Checked designs, traceable documents, verified installations.', [['Home','/'],['Quality',null]], '/mechanical.jpg') ?>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid lg:grid-cols-5 gap-10 items-start">
    <div class="lg:col-span-3">
      <?= section_heading('QA/QC', 'What quality means at Ventron', 'Six control stages from calculation to commissioning — each with records your auditors can follow.') ?>
      <div class="mt-6 grid sm:grid-cols-2 gap-3">
        <?php foreach ($stages as $i => [$t,$d]): ?>
        <div class="border border-steel-200 p-4">
          <div class="flex gap-3 items-baseline"><span class="font-condensed font-bold text-accent"><?= str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) ?></span><span class="text-sm font-bold text-navy-900 uppercase font-condensed tracking-wide"><?= e($t) ?></span></div>
          <p class="mt-1.5 text-sm text-charcoal-700"><?= e($d) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="lg:col-span-2 space-y-4 lg:sticky lg:top-28">
      <img src="/petrol-storage.jpg" alt="Inspection of industrial piping installation" class="h-72 w-full object-cover">
      <div class="border border-steel-200 border-l-4 border-l-accent p-5 text-sm text-charcoal-700 leading-relaxed">
        <strong class="text-navy-900">Technical compliance, evidenced.</strong> Inspection records, test certificates and punch-list close-outs form the handover dossier — the package insurers, auditors and your operations team rely on.
      </div>
    </div>
  </div>
</section>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
