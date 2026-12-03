</main>
<footer class="bg-navy-950 text-steel-200">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 grid gap-10 md:grid-cols-4">
    <div>
      <div class="inline-block bg-white px-3 py-2"><img src="/ventron-logo.png" alt="Ventron" class="h-14 w-auto"></div>
      <p class="mt-4 text-sm leading-relaxed">Engineering, procurement and project solutions for industrial, oil &amp; gas, LPG, fire protection and infrastructure projects across Kenya and East Africa.</p>
      <p class="mt-3 text-xs uppercase tracking-widest"><?= e(APP_TAGLINE) ?></p>
    </div>
    <div>
      <h4 class="font-condensed text-sm font-semibold uppercase tracking-widest text-white">Company</h4>
      <ul class="mt-4 space-y-2 text-sm">
        <li><a href="/about" class="hover:text-white">About</a></li>
        <li><a href="/industries" class="hover:text-white">Industries</a></li>
        <li><a href="/projects" class="hover:text-white">Projects</a></li>
        <li><a href="/insights" class="hover:text-white">Insights</a></li>
        <li><a href="/contact" class="hover:text-white">Contact</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-condensed text-sm font-semibold uppercase tracking-widest text-white">Services</h4>
      <ul class="mt-4 space-y-2 text-sm">
        <li><a href="/services/mechanical-engineering" class="hover:text-white">Mechanical Engineering</a></li>
        <li><a href="/services/oil-gas-engineering" class="hover:text-white">Oil &amp; Gas Engineering</a></li>
        <li><a href="/services/fire-protection-engineering" class="hover:text-white">Fire Protection Engineering</a></li>
        <li><a href="/services/process-piping-engineering" class="hover:text-white">Process &amp; Piping</a></li>
        <li><a href="/services/engineering-consultancy" class="hover:text-white">Consultancy</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-condensed text-sm font-semibold uppercase tracking-widest text-white">Contact</h4>
      <ul class="mt-4 space-y-3 text-sm">
        <li><?= e(SITE_ADDRESS) ?></li>
        <li><a href="mailto:<?= e(SITE_EMAIL) ?>" class="hover:text-white"><?= e(SITE_EMAIL) ?></a></li>
        <li><a href="<?= e(SITE_PHONE_HREF) ?>" class="hover:text-white"><?= e(SITE_PHONE) ?></a></li>
        <li><a href="https://linkedin.com/company/ventron-mechanical-systems" target="_blank" rel="noopener" class="hover:text-white">LinkedIn</a></li>
      </ul>
      <a href="/quote" class="mt-5 inline-block bg-accent hover:bg-accent-dark text-white text-xs font-bold uppercase tracking-widest px-5 py-3">Discuss Your Project</a>
    </div>
  </div>
  <div class="border-t border-white/10">
    <div class="mx-auto max-w-7xl px-4 md:px-6 py-5 flex flex-col md:flex-row justify-between gap-3 text-xs">
      <span>© <?= date('Y') ?> Ventron Mechanical Systems Ltd. All rights reserved.</span>
      <span class="flex gap-4"><a href="/privacy" class="hover:text-white">Privacy</a><a href="/terms" class="hover:text-white">Terms</a><a href="/sitemap.xml" class="hover:text-white">Sitemap</a></span>
    </div>
  </div>
</footer>
<div class="fixed bottom-5 right-5 z-40 flex flex-col gap-2.5 items-end">
  <a href="/quote" class="hidden sm:flex items-center gap-2 bg-navy-950 text-white text-xs font-bold uppercase tracking-widest px-5 py-3 shadow-xl hover:bg-navy-800 border border-white/10">Discuss Your Project →</a>
  <?php $wa = whatsapp_for(current_virtual_path()); ?>
  <a href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="Chat to Ventron on WhatsApp" class="sm:hidden grid place-items-center p-3.5 rounded-full bg-[#25D366] text-white shadow-xl hover:brightness-95">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
  </a>
  <a href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="Chat to Ventron on WhatsApp" class="hidden sm:flex items-center gap-2 bg-[#25D366] text-white text-xs font-bold uppercase tracking-widest px-5 py-3 shadow-xl hover:brightness-95">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
    WhatsApp
  </a>
</div>
<script src="/assets/js/main.js"></script>
</body>
</html>
