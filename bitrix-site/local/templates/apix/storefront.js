document.addEventListener('DOMContentLoaded', () => {
  const panel = document.getElementById('catalog-panel');
  const opener = document.querySelector('.catalog-open');
  const search = document.querySelector('#apix-search');
  const menu = document.getElementById('home-nav');
  const burger = document.querySelector('.menu-toggle');
  const header = document.querySelector('.apix-header');
  const clean = text => text.toLowerCase().replace(/ё/g, 'е').trim();
  const links = [...panel.querySelectorAll('.panel-links a')];
  let matches = links;
  function filter() {
    const words = clean(search.value).split(/\s+/);
    matches = links.filter(link => words.every(word => clean(link.textContent).includes(word)));
    for (const link of links) link.hidden = !matches.includes(link);
    for (const group of panel.querySelectorAll('.panel-links>div')) {
      group.hidden = !group.querySelector('a:not([hidden])');
      const heading = group.querySelector('strong a');
      if (heading && !group.hidden) heading.hidden = false;
    }
    panel.querySelector('p').hidden = matches.length > 0;
  }
  function toggle(open) {
    panel.hidden = !open;
    opener.setAttribute('aria-expanded', String(open));
    if (open) {
      if (menu.classList.contains('open')) burger.click();
      filter();
    }
  }
  opener.onclick = () => {
    search.value = '';
    toggle(panel.hidden);
  };
  panel.querySelector('button').onclick = () => { toggle(false); opener.focus(); };
  search.oninput = search.onclick = () => toggle(true);
  search.form.onsubmit = event => {
    event.preventDefault();
    toggle(true);
    if (search.value.trim()) search.form.dispatchEvent(new CustomEvent('catalog:search',{detail:matches.length}));
    if (matches.length===1) matches[0].click();
    else if (matches.length) matches[0].focus();
  };
  header.addEventListener('keydown', event => {
    if (event.key==='Escape' && !panel.hidden) {
      event.preventDefault();
      toggle(false);
      opener.focus();
    }
    if (event.key==='ArrowDown' && [opener,search].includes(event.target)) {
      event.preventDefault();
      toggle(true);
      matches[0]?.focus();
    }
  });
  document.addEventListener('click', event => {
    if (!event.target.closest('.catalog-panel,.catalog-open,.catalog-search')) toggle(false);
    if (!header.contains(event.target) && menu.classList.contains('open')) burger.click();
  });
  header.addEventListener('focusout', event => {
    if (event.relatedTarget && !header.contains(event.relatedTarget)) toggle(false);
  });
  const tel = document.querySelector('#order-modal [name=tel]');
  const email = document.querySelector('#order-modal [name=email]');
  const digits = text => text.replace(/\D/g,'');
  function formatPhone(raw) {
    let n=digits(raw);
    if (!n) return raw.startsWith('+')?'+':'';
    if (raw.startsWith('+') && n[0]!=='7') return '+'+n.slice(0,15);
    if (/^[78]/.test(n)) n=n.slice(1);
    n=n.slice(0,10);
    return '+7'+(n?' ('+n.slice(0,3):'')+(n.length>3?') '+n.slice(3,6):'')+
      (n.length>6?'-'+n.slice(6,8):'')+(n.length>8?'-'+n.slice(8):'');
  }
  tel.addEventListener('beforeinput', event => {
    if (event.inputType==='insertText' && /[^+0-9 ()-]/.test(event.data || '')) event.preventDefault();
    if (event.inputType==='deleteContentBackward' && tel.selectionStart===tel.selectionEnd) {
      let i=tel.selectionStart;
      while (i>0 && /[ ()-]/.test(tel.value[i-1])) i--;
      if (i!==tel.selectionStart) tel.setSelectionRange(Math.max(0,i-1),tel.selectionStart);
    }
  });
  tel.addEventListener('input', () => {
    const raw=tel.value;
    const tail=digits(raw.slice(tel.selectionStart)).length;
    tel.value=formatPhone(raw);
    let cursor=tel.value.length;
    for (let i=0; cursor && i<tail;) if (/\d/.test(tel.value[--cursor])) i++;
    tel.setSelectionRange(cursor,cursor);
  });
  email.addEventListener('beforeinput', event => {
    if (event.inputType==='insertText' && /\s/.test(event.data || '')) event.preventDefault();
  });
  email.addEventListener('input', () => {
    const parts=email.value.split('@');
    if (parts.length===2) email.value=parts[0]+'@'+parts[1].toLowerCase();
  });
  // Validate before the shared request handler, including pastes and autofill.
  tel.form.addEventListener('submit', event => {
    const invalid=tel.value.startsWith('+7') && digits(tel.value).length!==11 ? tel :
      email.value && !/^[^\s@]+@[^\s@.]+(?:\.[^\s@.]+)+$/.test(email.value) ? email : null;
    if (!invalid) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    invalid.setCustomValidity(invalid===tel?'Введите телефон полностью.':'Укажите адрес с доменом, например name@company.ru.');
    invalid.reportValidity();
  },true);

  const note=document.querySelector('.cookie-note');
  const widget=document.querySelector('.map-area');
  const key='apix:map:v1';
  const lifetime=180*86400000;
  function showMap(allowed) {
    if (!widget) return;
    widget.querySelector('div').hidden=allowed;
    if (!allowed) {
      widget.querySelector('iframe')?.remove();
    } else if (!widget.querySelector('iframe')) {
      const frame=document.createElement('iframe');
      frame.title='Производство APIX на Яндекс Картах';
      frame.loading='lazy';
      frame.referrerPolicy='no-referrer';
      frame.src=widget.dataset.widget;
      widget.append(frame);
    }
  }
  function restore() {
    let saved;
    try { saved=JSON.parse(localStorage.getItem(key)); } catch {}
    const known=saved?.expires>Date.now() && ['yes','no'].includes(saved.value);
    note.hidden=known;
    showMap(known && saved.value==='yes');
  }
  document.querySelectorAll('[data-choice-map]').forEach(button=>button.onclick=()=>{
    const value=button.dataset.choiceMap;
    try { localStorage.setItem(key,JSON.stringify({value,expires:Date.now()+lifetime})); } catch {}
    note.hidden=true;
    showMap(value==='yes');
  });
  document.querySelectorAll('[data-privacy-settings]').forEach(button=>button.onclick=()=>{
    note.hidden=false;
    note.querySelector('button').focus({preventScroll:true});
  });
  window.addEventListener('storage',event=>{if(event.key===key)restore()});
  restore();
});
