<?php
// Shared admin form kit — mirrors components/admin/ui.tsx + RichText.tsx + ImageUpload.tsx.
// Requires: _head.php (loads _icons.php + helpers). Call f_form_js() once per page.
require_once __DIR__ . '/_icons.php';

function f_card(string $inner, string $cls = ''): string {
    return '<div class="bg-white border border-steel-200 rounded-lg shadow-sm p-6 space-y-5 ' . $cls . '">' . $inner . '</div>';
}
function f_card_title(string $t): string {
    return '<h3 class="font-condensed text-sm font-semibold uppercase tracking-widest text-navy-950">' . e($t) . '</h3>';
}
function f_field(string $label, string $inner, string $hint = ''): string {
    return '<label class="block"><span class="block text-[11px] font-bold uppercase tracking-widest text-steel-500 mb-1.5">' . e($label) . '</span>'
        . $inner
        . ($hint ? '<span class="block text-xs text-steel-400 mt-1">' . e($hint) . '</span>' : '')
        . '</label>';
}
function f_input(string $name, $val = '', string $extra = ''): string {
    return '<input name="' . e($name) . '" value="' . e($val) . '" ' . $extra . ' class="w-full border border-steel-300 rounded-md px-3.5 py-2.5 text-sm outline-none focus:border-navy-800 focus:ring-2 focus:ring-navy-800/10 bg-white">';
}
function f_area(string $name, $val = '', int $rows = 5, string $extra = ''): string {
    return '<textarea name="' . e($name) . '" rows="' . $rows . '" ' . $extra . ' class="w-full border border-steel-300 rounded-md px-3.5 py-2.5 text-sm outline-none focus:border-navy-800 focus:ring-2 focus:ring-navy-800/10 bg-white min-h-[120px]">' . e($val) . '</textarea>';
}
function f_select(string $name, array $opts, $sel = ''): string {
    $h = '<select name="' . e($name) . '" class="w-full border border-steel-300 rounded-md px-3.5 py-2.5 text-sm outline-none focus:border-navy-800 bg-white">';
    foreach ($opts as $v => $l) {
        $h .= '<option value="' . e((string)$v) . '"' . (((string)$v === (string)$sel) ? ' selected' : '') . '>' . e($l) . '</option>';
    }
    return $h . '</select>';
}
function f_check(string $name, bool $checked, string $label): string {
    return '<label class="flex items-center gap-2.5 text-sm font-semibold text-charcoal-800 cursor-pointer">'
        . '<input type="checkbox" name="' . e($name) . '"' . ($checked ? ' checked' : '') . ' class="h-4 w-4" style="accent-color:#0C2B60"> ' . e($label) . '</label>';
}
function f_submit(string $label): string {
    return '<button class="px-6 py-2.5 text-sm font-bold uppercase tracking-widest rounded-md text-white bg-navy-900 hover:bg-navy-800">' . e($label) . '</button>';
}
function f_btn_link(string $href, string $label): string {
    return '<a href="' . e($href) . '" class="inline-flex items-center px-4 py-2 text-xs font-bold uppercase tracking-widest rounded-md border border-steel-300 text-navy-900 hover:border-navy-900">' . e($label) . '</a>';
}
function f_btn_primary(string $href, string $label): string {
    return '<a href="' . e($href) . '" class="inline-flex items-center px-5 py-2.5 text-xs font-bold uppercase tracking-widest rounded-md bg-accent text-white hover:bg-accent-dark shadow-sm">' . $label . '</a>';
}
function f_delete(string $label = 'Delete'): string {
    return '<button onclick="return confirm(\'Delete this item? This cannot be undone.\')" class="inline-flex items-center px-4 py-2 text-xs font-bold uppercase tracking-widest rounded-md border border-red-300 text-red-700 hover:bg-red-50">' . e($label) . '</button>';
}
function f_empty(string $title, string $sub = '', string $action = ''): string {
    return '<div class="border border-dashed border-steel-300 rounded-lg p-10 text-center">'
        . '<p class="font-condensed font-semibold uppercase text-navy-900">' . e($title) . '</p>'
        . ($sub ? '<p class="text-sm text-steel-500 mt-1">' . e($sub) . '</p>' : '')
        . ($action ? '<div class="mt-4">' . $action . '</div>' : '') . '</div>';
}
function f_page_header(string $title, string $sub = '', string $action = ''): string {
    return '<div class="flex flex-wrap items-start justify-between gap-4"><div>'
        . '<h1 class="font-condensed text-3xl font-semibold uppercase tracking-wide text-navy-950">' . e($title) . '</h1>'
        . ($sub ? '<p class="text-sm text-steel-500 mt-1">' . e($sub) . '</p>' : '')
        . '</div>' . ($action ? '<div>' . $action . '</div>' : '') . '</div>';
}

// Image upload widget — uploads to /admin/uploads.php, stores URL in hidden input.
function f_image_upload(string $name, string $url = ''): string {
    $id = 'iu_' . substr(md5($name . $url), 0, 8);
    $has = $url !== '';
    return '<div data-img-upload="' . $id . '">'
        . '<input type="hidden" name="' . e($name) . '" value="' . e($url) . '" data-img-url>'
        . '<div data-img-prev' . ($has ? '' : ' class="hidden"') . ' style="' . ($has ? '' : 'display:none') . '">'
        . '<span style="position:relative;display:inline-block">'
        . '<img src="' . e($url ?: '/ventron-logo.png') . '" alt="Uploaded preview" data-img-tag style="height:9rem;width:auto;border-radius:.375rem;border:1px solid #CBD2D9;object-fit:cover"' . ($has ? '' : ' hidden') . '>'
        . '<button type="button" data-img-clear aria-label="Remove image" style="position:absolute;top:-8px;right:-8px;display:grid;place-items:center;height:1.75rem;width:1.75rem;border-radius:9999px;background:#071A3E;color:#fff;box-shadow:0 2px 6px rgba(0,0,0,.3)">✕</button>'
        . '</span><p class="mt-1.5 text-xs text-steel-400 break-all" data-img-path>' . e($url) . '</p></div>'
        . '<label data-img-drop style="display:' . ($has ? 'none' : 'flex') . ';cursor:pointer;align-items:center;gap:.75rem;border-radius:.375rem;border:1px dashed #CBD2D9;background:rgba(232,235,238,.5);padding:1.25rem 1rem;font-size:.875rem;color:#2F343D">'
        . '<span data-img-spin style="color:#2563EB">🖼</span><span data-img-label>Click to upload image (PNG/JPG/WebP, max 10MB)</span>'
        . '<input type="file" accept=".png,.jpg,.jpeg,.webp" data-img-file class="hidden" style="display:none"></label>'
        . '<p class="mt-1.5 text-xs font-semibold text-red-700" data-img-err style="display:none"></p>'
        . '</div>';
}

// Markdown-lite editor — mirrors RichText.tsx (## - ** * > [links] + Write/Preview).
function f_richtext(string $name, string $val = '', string $hint = ''): string {
    $id = 'rt_' . substr(md5($name), 0, 8);
    return '<div class="border border-steel-300 rounded-md overflow-hidden bg-white" data-richtext="' . $id . '">'
        . '<div class="flex items-center gap-1 border-b border-steel-200 bg-steel-100/60 px-2 py-1.5">'
        . '<button type="button" data-rt="bold" title="Bold" class="p-2 rounded hover:bg-white font-bold text-sm w-8">B</button>'
        . '<button type="button" data-rt="italic" title="Italic" class="p-2 rounded hover:bg-white italic text-sm w-8">I</button>'
        . '<button type="button" data-rt="h2" title="Heading" class="p-2 rounded hover:bg-white text-sm font-bold w-8">H2</button>'
        . '<button type="button" data-rt="ul" title="Bullets" class="p-2 rounded hover:bg-white text-sm w-8">•≡</button>'
        . '<button type="button" data-rt="ol" title="Numbered" class="p-2 rounded hover:bg-white text-sm w-8">1.</button>'
        . '<button type="button" data-rt="quote" title="Quote" class="p-2 rounded hover:bg-white text-sm w-8">❝</button>'
        . '<button type="button" data-rt="link" title="Link" class="p-2 rounded hover:bg-white text-sm w-8">🔗</button>'
        . '<span class="ml-auto flex gap-1">'
        . '<button type="button" data-rt-tab="write" class="px-2.5 py-1.5 text-[11px] font-bold uppercase tracking-wider rounded bg-navy-900 text-white">Write</button>'
        . '<button type="button" data-rt-tab="preview" class="px-2.5 py-1.5 text-[11px] font-bold uppercase tracking-wider rounded text-steel-500">Preview</button>'
        . '</span></div>'
        . '<textarea name="' . e($name) . '" rows="12" data-rt-area class="w-full p-4 text-sm leading-relaxed outline-none" style="font-family:monospace" placeholder="Write… ## Headings, - bullets, [label](/link)">' . e($val) . '</textarea>'
        . '<div data-rt-prev class="p-4 max-w-none" style="display:none;min-height:160px"></div>'
        . ($hint ? '<p class="px-3 py-2 text-xs text-steel-400 border-t border-steel-100 bg-steel-100/40">' . e($hint) . '</p>' : '')
        . '</div>';
}

function f_form_js(): string {
    return <<<'JS'
<script>
(function(){
  // ---- image uploads ----
  document.querySelectorAll('[data-img-upload]').forEach(function(box){
    var file = box.querySelector('[data-img-file]');
    var urlIn = box.querySelector('[data-img-url]');
    var prev = box.querySelector('[data-img-prev]');
    var tag = box.querySelector('[data-img-tag]');
    var path = box.querySelector('[data-img-path]');
    var drop = box.querySelector('[data-img-drop]');
    var err = box.querySelector('[data-img-err]');
    var label = box.querySelector('[data-img-label]');
    file.addEventListener('change', function(){
      var f = file.files[0]; if(!f) return;
      err.style.display='none'; label.textContent='Uploading…';
      var fd = new FormData(); fd.append('file', f);
      fetch('/admin/uploads.php',{method:'POST',body:fd}).then(function(r){return r.json()}).then(function(j){
        if(!j.ok) throw new Error(j.error||'Upload failed');
        urlIn.value=j.url; tag.src=j.url; tag.hidden=false;
        path.textContent=j.url; prev.style.display=''; prev.classList.remove('hidden');
        drop.style.display='none'; label.textContent='Click to upload image (PNG/JPG/WebP, max 10MB)';
      }).catch(function(e){ err.textContent=e.message; err.style.display=''; label.textContent='Click to upload image (PNG/JPG/WebP, max 10MB)'; })
      .finally(function(){ file.value=''; });
    });
    box.querySelector('[data-img-clear]').addEventListener('click', function(){
      urlIn.value=''; tag.hidden=true; path.textContent='';
      prev.style.display='none'; drop.style.display='flex';
    });
  });
  // ---- rich text ----
  function inlineFmt(t){
    t = t.replace(/&/g,'&amp;').replace(/</g,'&lt;');
    t = t.replace(/\[([^\]]+)\]\(([^)]+)\)/g,'<a class="text-accent font-semibold underline">$1</a>');
    t = t.replace(/\*\*([^*]+)\*\*/g,'<strong>$1</strong>').replace(/\*([^*]+)\*/g,'<em>$1</em>');
    return t;
  }
  function renderPrev(text, el){
    var blocks = text.split(/\n{2,}/).map(function(b){return b.trim()}).filter(Boolean);
    if(!blocks.length){ el.innerHTML='<p style="color:#9AA5B1;font-size:.875rem">Nothing to preview yet.</p>'; return; }
    var html='';
    blocks.forEach(function(b){
      if(b.indexOf('## ')===0){ html+='<h2 style="font-weight:600;text-transform:uppercase;margin:.5rem 0">'+inlineFmt(b.replace(/^##\s*/,''))+'</h2>'; return; }
      var lines=b.split('\n').map(function(l){return l.trim()}).filter(Boolean);
      if(lines.length && lines.every(function(l){return l.indexOf('- ')===0})){
        html+='<ul style="list-style:disc;padding-left:1.5rem;margin:.5rem 0">'+lines.map(function(l){return '<li>'+inlineFmt(l.replace(/^-+\s*/,''))+'</li>'}).join('')+'</ul>'; return;
      }
      if(b.indexOf('> ')===0){ html+='<blockquote style="border-left:4px solid #2563EB;padding-left:1rem;font-style:italic">'+inlineFmt(b.replace(/^>+\s*/,''))+'</blockquote>'; return; }
      html+='<p style="margin:.75rem 0;line-height:1.7">'+inlineFmt(b)+'</p>';
    });
    el.innerHTML=html;
  }
  document.querySelectorAll('[data-richtext]').forEach(function(box){
    var area=box.querySelector('[data-rt-area]'), prev=box.querySelector('[data-rt-prev]');
    var tabs=box.querySelectorAll('[data-rt-tab]');
    function wrap(before,after,ph){
      var s=area.selectionStart,e=area.selectionEnd,v=area.value;
      var sel=v.slice(s,e)||ph;
      area.value=v.slice(0,s)+before+sel+after+v.slice(e);
      area.focus(); area.setSelectionRange(s+before.length,s+before.length+sel.length);
    }
    function linePrefix(pfx){
      var s=area.selectionStart,v=area.value;
      var ls=v.lastIndexOf('\n',s-1)+1;
      area.value=v.slice(0,ls)+pfx+v.slice(ls); area.focus();
    }
    box.querySelectorAll('[data-rt]').forEach(function(b){
      b.addEventListener('click',function(){
        var k=b.getAttribute('data-rt');
        if(k==='bold')wrap('**','**','text');else if(k==='italic')wrap('*','*','text');
        else if(k==='h2')linePrefix('## ');else if(k==='ul')linePrefix('- ');
        else if(k==='ol')linePrefix('1. ');else if(k==='quote')linePrefix('> ');
        else if(k==='link')wrap('[','](/url)','label');
      });
    });
    tabs.forEach(function(t){t.addEventListener('click',function(){
      var mode=t.getAttribute('data-rt-tab');
      tabs.forEach(function(o){o.className='px-2.5 py-1.5 text-[11px] font-bold uppercase tracking-wider rounded '+(o===t?'bg-navy-900 text-white':'text-steel-500')});
      if(mode==='preview'){renderPrev(area.value,prev);area.style.display='none';prev.style.display='';}
      else{area.style.display='';prev.style.display='none';}
    });});
  });
})();
</script>
JS;
}
