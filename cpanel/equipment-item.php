<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
$slug = trim($_GET['slug'] ?? '');
$it = null;
try { $st = db()->prepare("SELECT e.*, c.name AS cname FROM equipment e LEFT JOIN equipment_categories c ON c.id=e.category_id WHERE e.slug=? LIMIT 1"); $st->execute([$slug]); $it = $st->fetch(); } catch (Throwable $e) {}
if (!$it) { http_response_code(404); $page_title='Not found | Ventron'; $page_path='/equipment'; include 'includes/header.php'; echo '<div class="mx-auto max-w-3xl px-4 py-20 text-center"><h1 class="font-condensed text-3xl uppercase text-navy-900">Not found</h1><a class="text-accent font-bold" href="/equipment">All equipment</a></div>'; include 'includes/footer.php'; exit; }
$page_title = $it['name'] . ' | Ventron Equipment';
$page_desc = substr((string)$it['description'], 0, 160);
$page_path = '/equipment/' . $slug;
$page_image = $it['image'] ?: null;
include __DIR__ . '/includes/header.php';
?>
<section class="relative bg-navy-950 overflow-hidden">
  <img src="<?= e($it['image'] ?: '/hero.png') ?>" alt="" aria-hidden class="absolute inset-0 h-full w-full object-cover opacity-25">
  <div class="absolute inset-0 bg-gradient-to-r from-navy-950 via-navy-950/85 to-navy-950/40"></div>
  <div class="relative mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= breadcrumb([['Home','/'],['Equipment','/equipment'],[$it['name'],null]]) ?>
    <p class="mt-4 text-[11px] font-bold uppercase tracking-widest text-accent-light"><?= e($it['cname'] ?? 'Equipment') ?></p>
    <h1 class="font-condensed mt-2 text-4xl md:text-5xl font-semibold uppercase text-white"><?= e($it['name']) ?></h1>
  </div>
</section>
<section class="bg-white"><div class="mx-auto max-w-3xl px-4 md:px-6 py-12 text-charcoal-700 leading-relaxed">
<p><?= nl2br_e($it['description']) ?></p>
<div class="mt-10 p-6 bg-navy-950 text-white flex flex-col md:flex-row justify-between gap-4 items-start"><div><h3 class="font-condensed uppercase font-semibold">Need this item sourced &amp; verified?</h3><p class="text-sm text-steel-200">Send your BOQ or datasheet for project pricing.</p></div><a href="/quote" class="bg-accent px-6 py-3 text-sm font-bold uppercase shrink-0">Enquire about this item</a></div>
</div></section>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
