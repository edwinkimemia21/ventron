<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'Contact | Ventron Mechanical Systems Ltd';
$page_desc = 'Contact Ventron Mechanical Systems Ltd in Nairobi, Kenya — engineering enquiries, procurement and project support.';
$page_path = '/contact';
$inCls = 'w-full border border-steel-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-navy-900 focus:ring-1 focus:ring-navy-900';
include __DIR__ . '/includes/header.php';
?>
<?= page_hero('Contact Engineering', 'Tell us about your plant, system or project — we respond with scoped next steps within 2 business days.', [['Home','/'],['Contact',null]], '/commercial.jpg') ?>

<!-- CHANNELS -->
<section class="bg-white border-b border-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="flex gap-3 border border-steel-200 p-5">
      <span class="text-accent shrink-0 mt-0.5">◈</span>
      <div><h2 class="font-condensed font-semibold uppercase text-navy-900 text-sm tracking-wide">Visit / Site</h2>
      <p class="text-sm text-charcoal-700 mt-0.5">Nairobi, Kenya</p><p class="text-sm text-charcoal-700 mt-0.5">Project sites across East Africa</p></div>
    </div>
    <div class="flex gap-3 border border-steel-200 p-5">
      <span class="text-accent shrink-0 mt-0.5">✉</span>
      <div><h2 class="font-condensed font-semibold uppercase text-navy-900 text-sm tracking-wide">Email</h2>
      <p class="text-sm text-charcoal-700 mt-0.5"><?= e(SITE_EMAIL) ?></p><p class="text-sm text-charcoal-700 mt-0.5">Enquiries &amp; proposals</p></div>
    </div>
    <div class="flex gap-3 border border-steel-200 p-5">
      <span class="text-accent shrink-0 mt-0.5">☎</span>
      <div><h2 class="font-condensed font-semibold uppercase text-navy-900 text-sm tracking-wide">Phone</h2>
      <p class="text-sm text-charcoal-700 mt-0.5"><?= e(SITE_PHONE) ?></p><p class="text-sm text-charcoal-700 mt-0.5">Mon–Fri, 8:00–17:00 EAT</p></div>
    </div>
    <a href="<?= e(wa_default()) ?>" target="_blank" rel="noopener" class="flex gap-3 bg-[#25D366] p-5 hover:brightness-95 transition">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="text-white shrink-0 mt-0.5" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
      <div><h2 class="font-condensed font-semibold uppercase text-white text-sm tracking-wide">WhatsApp</h2>
      <p class="text-sm text-white/90 mt-0.5">Fastest for site photos &amp; drawings</p></div>
    </a>
  </div>
</section>

<!-- FORM + RAIL -->
<section class="bg-steel-100/60">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid lg:grid-cols-3 gap-8 items-start">
    <div class="lg:col-span-2">
      <?= section_heading('Send an enquiry', 'Tell us about your project', 'The more scope detail you share — drawings, BOQs, photos — the faster and more accurately we respond.') ?>
      <form data-endpoint="/api/contact.php" class="mt-6 grid gap-4 bg-white border border-steel-200 p-6">
        <div class="grid md:grid-cols-2 gap-4">
          <input name="name" required placeholder="Full name *" class="<?= $inCls ?>">
          <input name="company" placeholder="Company" class="<?= $inCls ?>">
        </div>
        <div class="grid md:grid-cols-2 gap-4">
          <input name="email" type="email" required placeholder="Email *" class="<?= $inCls ?>">
          <input name="phone" placeholder="Phone" class="<?= $inCls ?>">
        </div>
        <div class="grid md:grid-cols-3 gap-4">
          <select name="service" class="<?= $inCls ?>"><option value="" disabled selected>Service</option><option>Mechanical Engineering</option><option>Oil &amp; Gas Engineering</option><option>Fire Protection Engineering</option><option>Procurement</option><option>Project Management</option></select>
          <select name="industry" class="<?= $inCls ?>"><option value="" disabled selected>Industry</option><option>Oil &amp; Gas</option><option>LPG</option><option>Energy</option><option>Manufacturing</option><option>Petroleum Storage</option></select>
          <input name="projectLocation" placeholder="Project location" class="<?= $inCls ?>">
        </div>
        <textarea name="message" required rows="5" placeholder="Project details *" class="<?= $inCls ?>"></textarea>
        <input name="website" class="hidden" tabindex="-1" autocomplete="off">
        <p data-msg class="text-sm"></p>
        <button class="bg-navy-900 text-white font-bold px-7 py-3 hover:bg-navy-800 text-sm uppercase tracking-widest w-fit">Send Enquiry</button>
      </form>
    </div>
    <aside class="space-y-4 lg:sticky lg:top-28">
      <img src="/industrial.jpg" alt="Industrial facility served by Ventron" class="h-44 w-full object-cover" loading="lazy">
      <div class="bg-navy-950 p-6">
        <h3 class="font-condensed uppercase text-white font-semibold tracking-wide">◷ Response promise</h3>
        <p class="mt-2 text-sm text-steel-200 leading-relaxed">Scoped enquiries with drawings or BOQs get a proposal with deliverables, timeline and fee <strong class="text-white">within 2 business days</strong>.</p>
      </div>
      <div class="bg-white border border-steel-200 p-6">
        <h3 class="font-condensed uppercase text-navy-900 font-semibold tracking-wide">▤ Include for fastest reply</h3>
        <ul class="mt-3 space-y-2 text-sm text-charcoal-700">
          <?php foreach (['Site location and facility type','Drawings, BOQ or equipment list','Photos of existing plant','Target timeline and budget range'] as $x): ?>
          <li class="flex gap-2"><span class="text-accent font-bold">▸</span> <?= e($x) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="bg-white border border-steel-200 p-6 text-sm text-charcoal-700 leading-relaxed">
        <strong class="text-navy-900 font-condensed uppercase tracking-wide">Service region</strong>
        <p class="mt-1">Nairobi HQ with delivery across Kenya and East Africa — Mombasa, Nakuru, Eldoret, Thika and regional industrial sites.</p>
      </div>
    </aside>
  </div>
</section>

<?= cta_section('Prefer to talk it through?', 'Call us directly or start a WhatsApp chat — an engineer will pick it up.') ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
