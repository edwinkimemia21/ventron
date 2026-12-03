<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'Insights | Ventron Mechanical Systems Ltd';
$page_desc = 'Technical guides on firewater pump sizing, LPG facility design, tank farm piping, fire pumps and engineering documentation for Kenya and East Africa.';
$page_path = '/insights';
$rows = [];
try { $rows = db()->query('SELECT a.*, c.name AS cat FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id WHERE a.published=1 ORDER BY a.published_at DESC')->fetchAll(); } catch (Throwable $e) {}
$cats = ['All'];
foreach ($rows as $r) { $c = $r['cat'] ?? 'Engineering'; if (!in_array($c, $cats, true)) $cats[] = $c; }
include __DIR__ . '/includes/header.php';
?>
<section class="bg-navy-950 relative overflow-hidden">
  <img src="/lpg.jpg" alt="" aria-hidden class="absolute inset-0 h-full w-full object-cover opacity-25">
  <div class="absolute inset-0 bg-gradient-to-r from-navy-950 via-navy-950/85 to-navy-950/40"></div>
  <div class="relative mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= breadcrumb([['Home','/'],['Insights',null]]) ?>
    <h1 class="font-condensed mt-4 text-4xl md:text-5xl font-semibold uppercase text-white">Technical Insights</h1>
    <p class="mt-3 max-w-2xl text-steel-200">Practical engineering guides for plant owners, facility managers and contractors — fire protection, LPG, oil &amp; gas and documentation.</p>
    <div class="mt-6 flex flex-wrap gap-2">
      <?php foreach ($cats as $c): ?><span class="border border-white/25 bg-white/5 px-3 py-1.5 text-[11px] font-bold uppercase tracking-widest text-steel-100"><?= e($c) ?></span><?php endforeach; ?>
    </div>
  </div>
</section>
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14">
    <?= section_heading('Knowledge', 'Latest articles', 'In-depth, SEO-indexed guides — each with calculation workflow, checklists and related service links.') ?>
    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($rows as $a): ?>
      <a href="/insights/<?= e($a['slug']) ?>" class="border border-steel-200 hover:border-navy-900 hover:shadow-lg group flex flex-col bg-white">
        <img src="<?= e($a['featured_image'] ?: '/industrial.jpg') ?>" alt="<?= e($a['title']) ?>" class="h-44 w-full object-cover" loading="lazy">
        <div class="p-5 flex flex-col flex-1">
          <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-widest text-accent"><?= e($a['cat'] ?? 'Engineering') ?></span>
            <span class="text-[11px] text-steel-500"><?= read_minutes($a['content']) ?> min read</span>
          </div>
          <h2 class="font-condensed mt-1.5 font-semibold uppercase leading-snug text-navy-900 group-hover:text-accent"><?= e($a['title']) ?></h2>
          <p class="text-sm text-charcoal-700 mt-1.5 flex-1"><?= e($a['excerpt']) ?></p>
          <span class="mt-3 text-xs font-bold uppercase tracking-widest text-steel-500"><?= $a['published_at'] ? e(date('M j, Y', strtotime($a['published_at']))) . ' • ' : '' ?>Read article →</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
