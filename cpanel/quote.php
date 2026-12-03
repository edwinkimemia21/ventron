<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
$page_title = 'Request a Quote | Ventron Mechanical Systems Ltd';
$page_desc = 'Request engineering, procurement or project services — scope, drawings, BOQ and timeline.';
$page_path = '/quote';
$inCls = 'w-full border border-steel-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-navy-900 focus:ring-1 focus:ring-navy-900';
include __DIR__ . '/includes/header.php';
?>
<?= page_hero('Request a Quote', 'Professional engineering enquiry — the more scope detail you share, the faster we respond accurately.', [['Home','/'],['Request a Quote',null]]) ?>
<section class="bg-steel-100/60">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid lg:grid-cols-3 gap-8 items-start">
    <div class="lg:col-span-2">
      <?= section_heading('Enquiry', 'Project enquiry form', 'Fields: name, company, contacts, location, industry, service, description, timeline, budget (optional), attachments & notes.') ?>
      <form data-endpoint="/api/quote.php" enctype="multipart/form-data" class="mt-6 grid gap-4 bg-white border border-steel-200 p-6 md:p-8">
        <div class="grid md:grid-cols-2 gap-4">
          <input name="name" required placeholder="Full name *" class="<?= $inCls ?>">
          <input name="company" placeholder="Company" class="<?= $inCls ?>">
        </div>
        <div class="grid md:grid-cols-2 gap-4">
          <input name="email" type="email" required placeholder="Email *" class="<?= $inCls ?>">
          <input name="phone" required placeholder="Phone *" class="<?= $inCls ?>">
        </div>
        <div class="grid md:grid-cols-3 gap-4">
          <input name="location" placeholder="Project location" class="<?= $inCls ?>">
          <input name="industry" placeholder="Industry" class="<?= $inCls ?>">
          <input name="service" required placeholder="Service *" class="<?= $inCls ?>">
        </div>
        <textarea name="description" required rows="5" placeholder="Scope description * (min 20 chars)" class="<?= $inCls ?>"></textarea>
        <div class="grid md:grid-cols-2 gap-4">
          <input name="timeline" placeholder="Timeline" class="<?= $inCls ?>">
          <input name="budget" placeholder="Budget range" class="<?= $inCls ?>">
        </div>
        <textarea name="notes" rows="3" placeholder="Notes" class="<?= $inCls ?>"></textarea>
        <div><label class="text-sm font-semibold">Attachments <span class="font-normal text-steel-500">(PDF, DOCX, XLSX, DWG, DXF, images — 10MB each, max 8)</span></label>
        <input type="file" name="files[]" multiple accept=".pdf,.docx,.xlsx,.xls,.dwg,.dxf,.png,.jpg,.jpeg,.webp" class="mt-1 w-full border border-steel-300 p-2 text-sm bg-white"></div>
        <input name="website" class="hidden" tabindex="-1" autocomplete="off">
        <p data-msg class="text-sm"></p>
        <button class="bg-accent hover:bg-accent-dark text-white font-bold px-7 py-3 text-sm uppercase tracking-widest w-fit">Submit Request</button>
      </form>
    </div>
    <aside class="space-y-4 lg:sticky lg:top-28">
      <img src="/oil.jpg" alt="Oil and gas terminal at night" class="h-52 w-full object-cover" loading="lazy">
      <div class="bg-white border border-steel-200 p-6">
        <h2 class="font-condensed font-semibold uppercase text-navy-900 tracking-wide">What happens next</h2>
        <div class="mt-4 space-y-4">
          <?php foreach ([['1. Send scope','Drawings, BOQs, photos or a plain description — whatever you have.'],['2. Scoped response','Our engineers reply with scope, deliverables, timeline and fee.'],['3. Kick-off','Site survey or data review, then design and delivery begin.']] as [$t,$d]): ?>
          <div class="border-l-[3px] border-l-accent pl-4"><div class="text-sm font-bold text-navy-900"><?= e($t) ?></div><p class="text-sm text-charcoal-700 mt-0.5"><?= e($d) ?></p></div>
          <?php endforeach; ?>
        </div>
        <p class="mt-4 text-xs text-steel-500">Typical first response: 1–2 business days for scoped enquiries with drawings or BOQs.</p>
      </div>
    </aside>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
