// Ventron public JS — vanilla replacements for React interactivity
document.addEventListener('DOMContentLoaded', () => {
  // Reveal on scroll
  const io = new IntersectionObserver((es) => es.forEach((x) => {
    if (x.isIntersecting) { x.target.classList.add('opacity-100','translate-y-0'); io.unobserve(x.target); }
  }), { threshold: 0.12 });
  document.querySelectorAll('[data-reveal]').forEach((el) => {
    el.classList.add('opacity-0','translate-y-4','transition','duration-700');
    io.observe(el);
  });

  // AJAX forms: data-endpoint
  document.querySelectorAll('form[data-endpoint]').forEach((f) => {
    f.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const msg = f.querySelector('[data-msg]');
      const btn = f.querySelector('button[type=submit]');
      if (f.website && f.website.value) return; // honeypot
      if (btn) { btn.disabled = true; btn.dataset.label = btn.textContent; btn.textContent = 'Sending…'; }
      if (msg) { msg.textContent = ''; msg.className = 'text-sm'; }
      try {
        const fd = new FormData(f);
        const isFile = f.hasAttribute('enctype');
        let res;
        if (isFile) res = await fetch(f.dataset.endpoint, { method: 'POST', body: fd });
        else {
          const data = Object.fromEntries(fd.entries());
          res = await fetch(f.dataset.endpoint, { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(data) });
        }
        const j = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error(j.error || 'Submission failed');
        // Quote flow: upload files second (like Next.js)
        if (f.dataset.quoteId === undefined && j.id && f.querySelector('input[type=file]')?.files?.length) {
          const files = f.querySelector('input[type=file]').files;
          const up = new FormData(); for (const fl of files) up.append('files[]', fl);
          up.append('quote_id', j.id);
          const ur = await fetch('/api/quote-upload.php', { method: 'POST', body: up });
          const uj = await ur.json().catch(() => ({}));
          if (!ur.ok) throw new Error('Enquiry saved, but upload failed: ' + (uj.error || 'try email instead'));
        }
        if (msg) { msg.textContent = 'Received. Our engineering team will respond shortly.'; msg.classList.add('text-green-700','font-semibold'); }
        f.reset();
      } catch (err) { if (msg) { msg.textContent = err.message; msg.classList.add('text-red-700','font-semibold'); } }
      finally { if (btn) { btn.disabled = false; btn.textContent = btn.dataset.label; } }
    });
  });
});
