'use strict';
const csrf = document.querySelector('meta[name="csrf"]').content;

document.addEventListener('error', event => {
  const image = event.target;
  if (!(image instanceof HTMLImageElement) || image.dataset.fallbackApplied) return;
  image.dataset.fallbackApplied = 'true';
  if (image.dataset.fallbackInitials) {
    const avatar = document.createElement('span');
    avatar.className = 'avatar-fallback';
    avatar.textContent = image.dataset.fallbackInitials;
    avatar.setAttribute('aria-label', image.alt);
    image.replaceWith(avatar);
  } else if (image.dataset.fallback) {
    image.src = image.dataset.fallback;
  }
}, true);

// Confirm before delete
document.addEventListener('submit', e => {
  const m = e.target.dataset && e.target.dataset.confirm;
  if (m && !confirm(m)) e.preventDefault();
});

// Client-side validation (server still re-validates)
document.querySelectorAll('form[data-validate]').forEach(f => {
  f.addEventListener('submit', e => {
    let ok = true;
    f.querySelectorAll('input,select,textarea').forEach(el => {
      if (el.type === 'hidden') return;
      const bad = !el.checkValidity();
      el.classList.toggle('bad', bad);
      if (bad) ok = false;
    });
    const p = f.querySelector('[name=password]'), p2 = f.querySelector('[name=password2]');
    if (p && p2 && p.value !== p2.value) { p2.classList.add('bad'); ok = false; }
    if (!ok) e.preventDefault();
  });
});

const ratingWidget = document.querySelector('[data-rating-widget]');
if (ratingWidget) {
  const choices = [...ratingWidget.querySelectorAll('input[type="radio"]')];
  const feedback = document.querySelector('[data-rating-feedback]');

  choices.forEach((choice, index) => {
    choice.addEventListener('change', () => {
      choices.forEach((star, starIndex) => {
        star.nextElementSibling.classList.toggle('is-filled', starIndex <= index);
      });
      feedback.textContent = `Thank you for your feedback. You selected ${choice.value} out of 5 stars. Your selection isn't saved.`;
    });
  });
}

// Live search using the JSON API (Fetch)
const box = document.getElementById('search');
if (box) {
  const key = box.dataset.key, cols = JSON.parse(box.dataset.cols), imgCols = JSON.parse(box.dataset.img || '[]');
  const tbody = document.querySelector('#tbl tbody');
  let timer, seq = 0;

  const msg = text => {
    tbody.innerHTML = '';
    const td = tbody.insertRow().insertCell();
    td.colSpan = cols.length + 1; td.textContent = text;
  };

  box.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(async () => {
      const my = ++seq;
      try {
        const res = await fetch(`index.php?r=api/${encodeURIComponent(key)}&q=${encodeURIComponent(box.value)}`,
                                { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const json = await res.json();
        if (my === seq) render(json);
      } catch (err) { msg('Search failed. Please try again.'); }
    }, 250);
  });

  function render(json) {
    if (!json.data.length) { msg('No records found.'); return; }
    tbody.innerHTML = '';
    json.data.forEach(row => {
      const tr = tbody.insertRow();
      cols.forEach(c => {
        const td = tr.insertCell();
        if (imgCols.includes(c)) {
          if (row[c]) {
            const im = document.createElement('img');
            im.className = key === 'orders' ? 'garment-thumb' : 'thumb avatar';
            im.alt = key === 'orders' ? 'Garment photo' : 'Profile photo';
            if (key === 'orders') { im.dataset.fallback = 'assets/garment-placeholder.svg'; }
            else {
              const name = row.full_name || row.username || '?';
              const parts = name.trim().split(/\s+/);
              im.dataset.fallbackInitials = ((parts[0][0] || '?') + (parts.length > 1 ? parts[parts.length - 1][0] : '')).toUpperCase();
            }
            im.src = 'uploads/' + encodeURIComponent(row[c]);
            td.append(im);
          } else if (key === 'orders') {
            const im = document.createElement('img');
            im.className = 'garment-thumb'; im.alt = 'No garment photo';
            im.src = 'assets/garment-placeholder.svg';
            td.append(im);
          } else {
            const name = row.full_name || row.username || '?';
            const parts = name.trim().split(/\s+/);
            const avatar = document.createElement('span');
            avatar.className = 'avatar-fallback';
            avatar.setAttribute('aria-label', 'No photo for ' + name);
            avatar.textContent = ((parts[0][0] || '?') + (parts.length > 1 ? parts[parts.length - 1][0] : '')).toUpperCase();
            td.append(avatar);
          }
        } else if (c === 'status') {
          const badge = document.createElement('span');
          badge.className = 'badge status-' + String(row[c]).replace(/_/g, '');
          badge.textContent = String(row[c] ?? '').replace(/_/g, ' ');
          td.append(badge);
        } else { td.textContent = row[c] ?? ''; }   // textContent = XSS-safe
      });
      const act = tr.insertCell(); act.className = 'act';
      const a = document.createElement('a');
      a.href = `index.php?r=${key}/edit&id=${row.id}`; a.textContent = 'Edit'; act.append(a);
      if (json.is_admin) {
        const f = document.createElement('form');
        f.method = 'post'; f.action = `index.php?r=${key}/delete&id=${row.id}`;
        f.className = 'inline'; f.dataset.confirm = 'Delete this record?';
        const t = document.createElement('input'); t.type = 'hidden'; t.name = 'csrf'; t.value = csrf;
        const b = document.createElement('button'); b.className = 'link danger'; b.textContent = 'Delete';
        f.append(t, b); act.append(f);
      }
    });
  }
}
