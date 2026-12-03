<?php
// Shared public header. Set $page_title / $page_desc / $page_image / $page_path before including.
// Mirrors app/layout.tsx metadata + components/Navbar.tsx (topbar hides on scroll).
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
$title = $page_title ?? 'Ventron Mechanical Systems Ltd | Your Vision, Our Engineering';
$desc = $page_desc ?? 'Engineering, procurement, fire protection, oil & gas, LPG and industrial solutions across Kenya and East Africa.';
$img = abs_url($page_image ?? null);
$keywords = $page_keywords ?? default_keywords();
$path = $page_path ?? '/';
$canon = SITE_URL . $path;
$nav = [
  ['Industries','/industries'],['Projects','/projects'],['Capabilities','/capabilities'],
  ['Equipment','/equipment'],['Insights','/insights'],['Contact','/contact'],
];
$svcMenu = [
  ['Mechanical Engineering','/services/mechanical-engineering'],
  ['Oil & Gas Engineering','/services/oil-gas-engineering'],
  ['Fire Protection Engineering','/services/fire-protection-engineering'],
  ['Process & Piping Engineering','/services/process-piping-engineering'],
  ['Engineering Consultancy','/services/engineering-consultancy'],
  ['Procurement','/services/procurement'],
  ['Project Management','/services/project-management'],
  ['QA/QC','/services/qa-qc'],
];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="keywords" content="<?= e($keywords) ?>">
<meta name="author" content="Ventron Mechanical Systems Ltd">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?= e($canon) ?>">
<link rel="icon" href="/fav.jpg">
<link rel="apple-touch-icon" href="/fav.jpg">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:site_name" content="Ventron Mechanical Systems Ltd">
<meta property="og:type" content="website">
<meta property="og:image" content="<?= e($img) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($img) ?>">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"Organization","name":"Ventron Mechanical Systems Ltd","slogan":"Your Vision, Our Engineering.","url":"<?= e(SITE_URL) ?>","email":"info@ventronltd.com","telephone":"+254180707774","address":{"@type":"PostalAddress","addressLocality":"Nairobi","addressCountry":"KE"},"areaServed":["Kenya","East Africa"]}</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
  colors: { navy: {950:'#071A3E',900:'#0C2B60',800:'#123A7D',700:'#1A4A99',600:'#2B5CB8'},
    charcoal: {700:'#2F343D',800:'#24282F'}, steel: {100:'#E8EBEE',200:'#CBD2D9',300:'#9AA5B1',500:'#4A5560'},
    accent: {DEFAULT:'#2563EB',dark:'#1E40AF',light:'#93C5FD'} },
  fontFamily: { sans: ['Inter','system-ui','sans-serif'], condensed: ['Archivo','Arial Narrow','sans-serif'] }
}}};
</script>
<style>
body{font-family:Inter,system-ui,sans-serif}.font-condensed{font-family:Archivo,'Arial Narrow',sans-serif}
#topbar{overflow:hidden;transition:max-height .5s ease-in-out,opacity .5s ease-in-out}
#topbar.hide{max-height:0!important;opacity:0!important}
.spec-table th,.spec-table td{border:1px solid #CBD2D9;padding:.6rem .9rem}
.prose-eng h2{font-family:Archivo,'Arial Narrow',sans-serif;font-size:1.25rem;font-weight:600;text-transform:uppercase;color:#071A3E;margin:2rem 0 .75rem}
.prose-eng p{color:#2F343D;line-height:1.75;margin:1rem 0}
.prose-eng ul{list-style:disc;padding-left:1.5rem;margin:1rem 0;color:#2F343D}
.prose-eng li{margin:.35rem 0}
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:2px solid #2563EB;outline-offset:2px}
</style>
</head>
<body class="bg-white text-charcoal-800 antialiased">
<header class="sticky top-0 z-50">
  <div id="topbar" class="bg-navy-950 text-steel-200 text-xs hidden md:block" style="max-height:2rem;opacity:1">
    <div class="mx-auto max-w-7xl px-6 h-8 flex items-center justify-between">
      <span class="tracking-widest uppercase">Mechanical • Oil &amp; Gas • LPG • Fire Protection — Kenya &amp; East Africa</span>
      <span class="flex gap-4">
        <a href="mailto:<?= e(SITE_EMAIL) ?>" class="hover:text-white"><?= e(SITE_EMAIL) ?></a><span>|</span>
        <a href="<?= e(SITE_PHONE_HREF) ?>" class="hover:text-white font-semibold"><?= e(SITE_PHONE) ?></a>
      </span>
    </div>
  </div>
  <div class="bg-white/95 backdrop-blur border-b border-steel-200 shadow-sm">
    <div class="mx-auto max-w-7xl px-4 md:px-6 flex items-center justify-between h-20">
      <a href="/" class="flex items-center shrink-0" aria-label="Ventron Mechanical Systems Ltd — home">
        <img src="/ventron-logo.png" alt="Ventron Mechanical Systems Ltd" class="h-14 md:h-16 w-auto">
      </a>
      <nav class="hidden lg:flex items-center gap-3.5 xl:gap-5 text-[13px] xl:text-sm font-semibold text-navy-900">
        <a href="/about" class="hover:text-accent">About</a>
        <div class="relative group">
          <a href="/services" class="flex items-center gap-1 hover:text-accent">Services ▾</a>
          <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition absolute left-0 top-full pt-2">
            <div class="w-72 bg-white shadow-xl border border-steel-200 py-2">
              <?php foreach ($svcMenu as [$l,$h]): ?><a href="<?= e($h) ?>" class="block px-4 py-2.5 hover:bg-steel-100 text-[13px]"><?= e($l) ?></a><?php endforeach; ?>
            </div>
          </div>
        </div>
        <?php foreach ($nav as [$l,$h]): ?><a href="<?= e($h) ?>" class="hover:text-accent"><?= $h === '/equipment' ? 'Equipment<span class="hidden xl:inline"> &amp; Automation</span>' : e($l) ?></a><?php endforeach; ?>
      </nav>
      <div class="hidden lg:block"><a href="/quote" class="bg-accent hover:bg-accent-dark text-white text-sm font-bold px-5 py-2.5">Discuss Your Project →</a></div>
      <button class="lg:hidden text-navy-900 p-2" onclick="document.getElementById('mmenu').classList.toggle('hidden')" aria-label="Menu">☰</button>
    </div>
  </div>
  <div id="mmenu" class="hidden lg:hidden bg-white border-b shadow-lg">
    <div class="px-5 py-4 flex flex-col text-[15px] font-semibold text-navy-900">
      <a href="/about" class="py-2.5 border-b">About</a>
      <a href="/services" class="py-2.5 border-b">Services</a>
      <?php foreach ($nav as [$l,$h]): ?><a href="<?= e($h) ?>" class="py-2.5 border-b"><?= $h === '/equipment' ? 'Equipment &amp; Automation' : e($l) ?></a><?php endforeach; ?>
      <a href="/quote" class="mt-4 bg-accent text-white text-center font-bold px-5 py-3">Discuss Your Project</a>
      <a href="<?= e(SITE_PHONE_HREF) ?>" class="mt-2 text-center text-sm font-bold text-navy-900 border border-steel-300 px-5 py-3"><?= e(SITE_PHONE) ?></a>
    </div>
  </div>
</header>
<script>
(function(){var t=document.getElementById('topbar');function s(){if(window.scrollY>60){t.classList.add('hide')}else{t.classList.remove('hide')}}s();window.addEventListener('scroll',s,{passive:true});})();
</script>
<main class="min-h-[60vh]">
