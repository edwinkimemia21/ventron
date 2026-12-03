<?php
// Admin shared shell — mirrors app/admin/layout.tsx + components/admin/ui.tsx
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_icons.php';
bootstrap_admin();
require_login();
$user = current_user();
$section = $section ?? '';
$groups = [
  ['Overview', [['/admin/index.php', 'Dashboard', 'dash', 'layout-dashboard']]],
  ['Content', [
    ['/admin/projects', 'Projects', 'projects', 'folder-kanban'],
    ['/admin/articles.php', 'Insights', 'articles', 'newspaper'],
    ['/admin/services', 'Services', 'services', 'layers'],
    ['/admin/industries', 'Industries', 'industries', 'globe'],
    ['/admin/equipment', 'Equipment', 'equipment', 'wrench'],
    ['/admin/jobs.php', 'Jobs', 'jobs', 'briefcase'],
  ]],
  ['Inbox', [
    ['/admin/inquiries.php', 'Enquiries', 'inq', 'mail'],
    ['/admin/quotes.php', 'Quotes', 'quotes', 'file-text'],
  ]],
  ['System', [['/admin/settings.php', 'Site & Stats', 'settings', 'settings']]],
];
function admin_nav_link($href, $label, $section, $key, $ic = '') {
  $on = $section === $key;
  $cls = $on ? 'bg-accent text-white shadow' : 'text-steel-200 hover:bg-white/10 hover:text-white';
  return '<a href="' . $href . '" class="flex items-center gap-2.5 px-3 py-2.5 rounded-md text-sm font-semibold transition ' . $cls . '">' . ($ic ? icon($ic, 16) : '') . ' ' . htmlspecialchars($label) . '</a>';
}
?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($admin_title ?? 'Admin') ?> | Ventron Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{navy:{950:'#071A3E',900:'#0C2B60',800:'#123A7D'},steel:{100:'#E8EBEE',200:'#CBD2D9',300:'#9AA5B1',400:'#6B7785',500:'#4A5560'},accent:{DEFAULT:'#2563EB',dark:'#1E40AF',light:'#93C5FD'}},fontFamily:{condensed:['Archivo','Arial Narrow','sans-serif']}}}}</script>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>body{font-family:Inter,system-ui,sans-serif}.font-condensed{font-family:Archivo,'Arial Narrow',sans-serif}</style>
</head><body class="bg-steel-100/70 min-h-screen">
<div class="min-h-screen flex">
<aside class="w-64 shrink-0 bg-navy-950 text-steel-200 hidden md:flex flex-col sticky top-0 h-screen">
  <a href="/admin/index.php" class="block px-4 pt-5 pb-4 border-b border-white/10">
    <span class="inline-block bg-white rounded px-2 py-1"><img src="/ventron-logo.png" alt="Ventron" class="h-9 w-auto"></span>
    <span class="block mt-2 text-[10px] font-bold uppercase tracking-[0.25em] text-steel-400">Admin Console</span>
  </a>
  <nav class="flex-1 overflow-y-auto pb-4">
    <?php foreach ($groups as [$glabel, $links]): ?>
    <div class="px-3 pt-4 pb-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-steel-500"><?= e($glabel) ?></div>
    <div class="space-y-0.5 px-2">
      <?php foreach ($links as [$href, $label, $key, $ic]): ?><?= admin_nav_link($href, $label, $section, $key, $ic) ?><?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </nav>
  <div class="p-3 border-t border-white/10 text-sm space-y-1">
    <div class="px-3 py-1 text-xs text-steel-400 truncate"><?= e($user['email']) ?> • <?= e($user['role']) ?></div>
    <a href="/" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-white/10 hover:text-white"><?= icon('globe', 15) ?> View site</a>
    <a href="/admin/logout.php" class="flex items-center gap-2 px-3 py-2 rounded-md hover:bg-white/10 hover:text-white"><?= icon('log-out', 15) ?> Sign out</a>
  </div>
</aside>
<div class="flex-1 min-w-0">
  <div class="md:hidden bg-navy-950 text-white px-3 py-2.5 flex gap-2 overflow-x-auto items-center sticky top-0 z-30 text-sm font-semibold">
    <span class="text-[10px] font-bold uppercase tracking-widest text-steel-400 shrink-0">Ventron<br>Admin</span>
    <?php foreach ($groups as [$glabel, $links]): foreach ($links as [$href, $label, $key, $ic]): ?>
    <a href="<?= $href ?>" class="shrink-0 px-3 py-1.5 rounded-md <?= $section === $key ? 'bg-accent text-white' : 'text-steel-200' ?>"><?= e($label) ?></a>
    <?php endforeach; endforeach; ?>
    <a href="/admin/logout.php" class="shrink-0 px-3 py-1.5 text-red-300">Logout</a>
  </div>
  <div class="p-4 md:p-8 max-w-6xl mx-auto">
<?php if ($m = flash('ok')): ?><div class="bg-green-50 border border-green-300 text-green-800 text-sm rounded-lg px-4 py-3 mb-4"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('err')): ?><div class="bg-red-50 border border-red-300 text-red-800 text-sm rounded-lg px-4 py-3 mb-4"><?= e($m) ?></div><?php endif; ?>
