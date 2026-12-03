<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
$slug = trim($_GET['slug'] ?? '');
$a = null;
try { $st = db()->prepare("SELECT a.*, c.name AS cat, c.slug AS catslug FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id WHERE a.slug=? AND a.published=1 LIMIT 1"); $st->execute([$slug]); $a = $st->fetch(); } catch (Throwable $e) {}
if (!$a) { http_response_code(404); $page_title='Insight not found | Ventron'; include 'includes/header.php'; echo '<div class="mx-auto max-w-3xl px-4 py-20 text-center"><h1 class="font-condensed text-3xl uppercase text-navy-900">Insight not found</h1><a class="text-accent font-bold" href="/insights">All insights</a></div>'; include 'includes/footer.php'; exit; }
$page_title = ($a['meta_title'] ?: $a['title']) . ' | Ventron Insights';
$page_desc = $a['meta_description'] ?: $a['excerpt'];
$page_path = '/insights/' . $a['slug'];
$page_image = $a['featured_image'] ?: null;
$page_keywords = trim(($a['tags'] ? $a['tags'] . ', ' : '') . default_keywords(), ', ');
$shareUrl = SITE_URL . '/insights/' . $a['slug'];
$related = [];
try {
  $st = db()->prepare("SELECT a.*, c.name AS cat FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id WHERE a.published=1 AND a.slug<>? ORDER BY (c.slug<=>?) DESC, a.published_at DESC LIMIT 3");
  $st->execute([$a['slug'], $a['catslug']]);
  $related = $st->fetchAll();
  if (!$related) $related = db()->query("SELECT a.*, c.name AS cat FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id WHERE a.published=1 AND a.slug<>" . db()->quote($a['slug']) . " ORDER BY a.published_at DESC LIMIT 3")->fetchAll();
} catch (Throwable $e) {}
$svcLinks = [
  ['Mechanical Engineering','/services/mechanical-engineering'],
  ['Oil & Gas Engineering','/services/oil-gas-engineering'],
  ['Fire Protection Engineering','/services/fire-protection-engineering'],
  ['Process & Piping Engineering','/services/process-piping-engineering'],
  ['Engineering Consultancy','/services/engineering-consultancy'],
  ['Procurement','/services/procurement'],
  ['Project Management','/services/project-management'],
  ['QA/QC','/services/qa-qc'],
];
include __DIR__ . '/includes/header.php';
?>
<section class="relative bg-navy-950 overflow-hidden">
  <?php if ($a['featured_image']): ?><img src="<?= e($a['featured_image']) ?>" alt="" aria-hidden class="absolute inset-0 h-full w-full object-cover opacity-50"><?php endif; ?>
  <div class="absolute inset-0 bg-gradient-to-r from-navy-950/90 via-navy-950/55 to-transparent"></div>
  <div class="relative mx-auto max-w-3xl px-4 md:px-6 py-12">
    <?= breadcrumb([['Home','/'],['Insights','/insights'],[$a['cat'] ?? 'Article',null]]) ?>
    <span class="text-[11px] font-bold uppercase tracking-widest text-accent-light"><?= e($a['cat'] ?? '') ?></span>
    <h1 class="font-condensed mt-2 text-3xl md:text-4xl font-semibold uppercase text-white leading-tight"><?= e($a['title']) ?></h1>
    <p class="text-steel-300 text-sm mt-3">By <?= e($a['author_name']) ?><?= $a['published_at'] ? ' • ' . e(date('F j, Y', strtotime($a['published_at']))) : '' ?> • <?= read_minutes($a['content']) ?> min read</p>
  </div>
</section>
<article class="bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-12 grid lg:grid-cols-3 gap-10 items-start">
    <div class="lg:col-span-2">
      <?php if ($a['featured_image']): ?><img src="<?= e($a['featured_image']) ?>" alt="<?= e($a['title']) ?>" class="w-full h-72 object-cover mb-8 border border-steel-200"><?php endif; ?>
      <p class="text-lg text-charcoal-700 leading-relaxed"><?= e($a['excerpt']) ?></p>
      <?= render_article_body($a['content']) ?>
      <?php if ($a['tags']): ?><p class="mt-8 text-xs uppercase tracking-widest text-steel-500">Tagged: <?= e($a['tags']) ?></p><?php endif; ?>
    </div>
    <aside class="space-y-4 lg:sticky lg:top-28">
      <div class="border border-steel-200 p-5">
        <h2 class="font-condensed text-sm font-semibold uppercase tracking-widest text-navy-900">Share this article</h2>
        <div class="mt-3 flex items-center gap-2">
          <a href="https://twitter.com/intent/tweet?url=<?= urlencode($shareUrl) ?>&text=<?= urlencode($a['title'] . ' — Ventron Mechanical Systems Ltd') ?>" target="_blank" rel="noopener" aria-label="Share on X" title="Share on X" class="grid place-items-center h-10 w-10 border border-steel-300 text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/></svg></a>
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($shareUrl) ?>" target="_blank" rel="noopener" aria-label="Share on Facebook" title="Share on Facebook" class="grid place-items-center h-10 w-10 border border-steel-300 text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($shareUrl) ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn" title="Share on LinkedIn" class="grid place-items-center h-10 w-10 border border-steel-300 text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
          <a href="https://wa.me/?text=<?= urlencode($a['title'] . ' — Ventron Mechanical Systems Ltd ' . $shareUrl) ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp" title="Share on WhatsApp" class="grid place-items-center h-10 w-10 border border-steel-300 text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg></a>
          <button onclick="navigator.clipboard.writeText('<?= e($shareUrl) ?>').then(()=>{this.textContent='✓';setTimeout(()=>this.textContent='⧉',2000)})" aria-label="Copy article link" title="Copy link" class="grid place-items-center h-10 w-10 border border-steel-300 text-navy-900 hover:bg-navy-900 hover:text-white hover:border-navy-900 transition text-sm font-bold">⧉</button>
        </div>
      </div>
      <div class="bg-navy-950 p-6">
        <h2 class="font-condensed text-sm font-semibold uppercase tracking-widest text-white">Our engineering services</h2>
        <ul class="mt-3">
          <?php foreach ($svcLinks as [$n,$h]): ?><li><a href="<?= e($h) ?>" class="block py-1.5 text-sm font-semibold text-steel-200 hover:text-white border-b border-white/10">→ <?= e($n) ?></a></li><?php endforeach; ?>
        </ul>
        <a href="/quote" class="mt-4 inline-block bg-accent hover:bg-accent-dark text-white text-xs font-bold uppercase tracking-widest px-5 py-2.5">Discuss Your Project</a>
      </div>
    </aside>
  </div>
  <div class="mx-auto max-w-7xl px-4 md:px-6 pb-12">
    <div class="border border-steel-200 bg-steel-100/60 p-6 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
      <div><h2 class="font-condensed font-semibold uppercase text-navy-900">Need this engineered for your site?</h2>
      <p class="text-sm text-charcoal-700 mt-1">Send drawings, layouts or a scope note — we respond with a scoped proposal.</p></div>
      <a href="/quote" class="bg-accent hover:bg-accent-dark text-white text-sm font-bold uppercase tracking-widest px-6 py-3 shrink-0">Request a Quote</a>
    </div>
  </div>
</article>
<?php if ($related): ?>
<section class="bg-steel-100/60 border-t border-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-12">
    <h2 class="font-condensed text-2xl font-semibold uppercase text-navy-900">Related insights</h2>
    <div class="mt-6 grid sm:grid-cols-3 gap-5">
      <?php foreach ($related as $r): ?>
      <a href="/insights/<?= e($r['slug']) ?>" class="border border-steel-200 bg-white hover:border-navy-900 hover:shadow-md group">
        <img src="<?= e($r['featured_image'] ?: '/industrial.jpg') ?>" alt="<?= e($r['title']) ?>" class="h-36 w-full object-cover" loading="lazy">
        <div class="p-4"><span class="text-[11px] font-bold uppercase tracking-widest text-accent"><?= e($r['cat'] ?? '') ?></span>
        <h3 class="font-condensed mt-1 font-semibold uppercase text-sm text-navy-900 group-hover:text-accent leading-snug"><?= e($r['title']) ?></h3></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?= cta_section() ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
