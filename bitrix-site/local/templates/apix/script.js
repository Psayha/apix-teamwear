document.addEventListener('DOMContentLoaded', () => {
const menuToggle = document.querySelector('.menu-toggle');
if (menuToggle) {
  const menu = document.querySelector('#home-nav');
  function setMenu(open) {
    menu.classList.toggle('open', open);
    menuToggle.setAttribute('aria-expanded', String(open));
  }
  menuToggle.onclick = () => setMenu(!menu.classList.contains('open'));
  menu.onclick = () => setMenu(false);
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && menu.classList.contains('open')) {
      setMenu(false);
      menuToggle.focus();
    }
  });
}



if (document.querySelector('.hero .wall')) {
const extra="/local/templates/apix/assets/team-wall/tunnel.webp";const d=document.querySelector('dialog:not(#order-modal)');document.querySelectorAll('.tile').forEach(b=>b.onclick=()=>{d.querySelector('h2').textContent=b.querySelector('b,.tag').textContent;d.querySelector('img').src=b.querySelector('img').src;d.showModal()});d.querySelector('button').onclick=()=>d.close();const last=document.querySelector('.tile:last-child img'),original=last.src;setInterval(()=>{if(!document.hidden&&!d.open&&!matchMedia('(prefers-reduced-motion:reduce)').matches&&!last.parentElement.matches(':hover,:focus')){last.src=last.src===original?extra:original;last.nextElementSibling.textContent=last.src===original?'Волейбол':'Выход команды';last.animate([{opacity:.3},{opacity:1}],400)}},4000)
}
const all = selector => [...document.querySelectorAll(selector)];
const one = selector => document.querySelector(selector);
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
all('#catalog button.filter').forEach(button => button.onclick = () => {
  all('#catalog button.filter').forEach(other => other.setAttribute('aria-pressed',String(other === button)));
  const page = button.dataset.page;
  all('#catalog .product').forEach(product => {
    product.hidden = Boolean(page) && !product.dataset.pages.split(' ').includes(page);
  });
});
all('.swap').forEach(button => button.onclick = () => {
  const active = button.closest('.product').classList.toggle('changed');
  button.setAttribute('aria-pressed', String(active));
  button.textContent = button.closest('#catalog') ? (active ? 'Исходный вид' : 'Другой вид') : (active ? '2 / 2' : '1 / 2');
});
all('#cases .ctrl button').forEach(button => button.onclick = () => {
  const rail = one('#cases .rail');
  rail.scrollBy({left:Number(button.dataset.dir) * (rail.firstElementChild.offsetWidth + 16),behavior:reducedMotion.matches ? 'instant' : 'smooth'});
});
const reviews = all('#reviews .review');
let reviewIndex = 0;
all('#reviews .ctrl button').forEach(button => button.onclick = () => {
  reviews[reviewIndex].hidden = true;
  reviewIndex = (reviewIndex + Number(button.dataset.dir) + reviews.length) % reviews.length;
  reviews[reviewIndex].hidden = false;
});
const steps = one('.steps');
if (steps) {
  const update = () => {
    const rect = steps.getBoundingClientRect();
    const progress = (innerHeight * .85 - rect.top) / (rect.height + innerHeight * .3);
    steps.style.setProperty('--progress', Math.min(1,Math.max(0,progress))*100+'%');
  };
  addEventListener('scroll',update,{passive:true});
  update();
}
const form = one('#contact form');
all('.thumbs button').forEach(button => button.onclick = () => one('.large img').src = button.querySelector('img').src);
all('.sizes,.zoom').forEach(button => button.onclick = () => {
  const dialog = one('dialog');
  dialog.showModal();
  dialog.querySelector('button').onclick = () => dialog.close();
});
if ('IntersectionObserver' in window) {
  const observer = new IntersectionObserver(entries => entries.forEach(entry => {
    if(entry.isIntersecting) all('nav a').forEach(link => link.classList.toggle('active',link.hash === '#'+entry.target.id));
  }),{rootMargin:'-10% 0px -65%'});
  all('.block,#gallery').forEach(el => observer.observe(el));
}

// Let a mouse wheel traverse the case gallery, releasing page scroll at either end.
const caseRail = one('#cases .rail');
caseRail?.addEventListener('wheel', event => {
  if (event.ctrlKey || event.shiftKey || Math.abs(event.deltaX) >= Math.abs(event.deltaY)) return;
  const unit = event.deltaMode === 1 ? 16 : event.deltaMode === 2 ? caseRail.clientWidth : 1;
  const delta = event.deltaY * unit;
  const limit = caseRail.scrollWidth - caseRail.clientWidth;
  if (delta > 0 ? caseRail.scrollLeft >= limit - 1 : caseRail.scrollLeft <= 0) return;
  event.preventDefault();
  caseRail.scrollLeft += delta;
}, {passive:false});


const modal = document.querySelector('#order-modal');
let started = false;
function trackQuote(stage, reason = '') {
  form?.dispatchEvent(new CustomEvent('quote:stage', {detail:{stage, reason}}));
  if (document.body.classList.contains('collection-preview')) return;
  // A tag manager can subscribe without reading form fields or page parameters.
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({event:'apix_quote_' + stage, device_group:matchMedia('(max-width:767px)').matches ? 'mobile' : 'desktop'});
}
modal.addEventListener('close', () => { started = false; });
modal.querySelector('.order-close').onclick = () => modal.close();
document.addEventListener('click', event => {
  const link = event.target.closest('a[href="/#contact"]');
  if (!link || !form) return;
  event.preventDefault();
  if (form.querySelector('[type=submit]').disabled) return;
  const gallery = link.closest('dialog');
  if (gallery) gallery.close();
  const detail = one('.detail [data-reference]');
  const galleryLabel = gallery?.querySelector('h2')?.textContent.trim();
  const context = link.dataset.reference ? link : detail;
  const sport = link.dataset.sportRequest || context?.dataset.sportRequest ||
    one('.apix-page')?.dataset.pageSport || galleryLabel || '';
  const fields = form.elements;
  fields.sport.value = [...fields.sport.options].some(option => option.value === sport) ? sport : '';
  fields.subject.value = link.dataset.plan || link.dataset.request || galleryLabel || context?.dataset.request || '';
  fields.reference.value = link.dataset.plan ? 'plan:' + link.dataset.plan : context?.dataset.reference || '';
  fields.source.value = gallery ? 'Коллаж' : link.closest('header') ? 'Шапка' : link.textContent.trim();
  fields.page.value = location.pathname;
  form.querySelector('output').textContent = '';
  if (link.closest('.match-banner')) form.querySelector('details').open = true;
  if (!form.dispatchEvent(new CustomEvent('quote:prepare', {detail:link, cancelable:true}))) return;
  modal.showModal();
  trackQuote('open');
});
if (form) {
  form.addEventListener('input', event => {
    event.target.setCustomValidity?.('');
    if (!started) { started = true; trackQuote('start'); }
  });
  form.addEventListener('invalid', event => {
    if (event.target.closest('details')) event.target.closest('details').open = true;
    if (!form.dataset.reporting) {
      trackQuote('error','validation');
      form.dataset.reporting = '1';
      queueMicrotask(() => delete form.dataset.reporting);
    }
  }, true);
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const phone = form.elements.tel;
    if (!/^\+?[0-9 ()-]+$/.test(phone.value.trim()) || !/^\d{10,15}$/.test(phone.value.replace(/\D/g,''))) {
      phone.setCustomValidity('Введите номер телефона из 10–15 цифр.');
      phone.reportValidity();
      return;
    }
    const logo = form.elements.logo;
    if (logo.files[0]?.size > 5 * 1024 * 1024) {
      form.querySelector('details').open = true;
      logo.setCustomValidity('Выберите файл размером до 5 МБ.');
      logo.reportValidity();
      return;
    }
    const button = form.querySelector('[type=submit]');
    if (button.disabled) return;
    button.disabled = true;
    const output = form.querySelector('output');
    try {
      const response = await fetch(form.action, {method:'POST', body:new FormData(form), headers:{Accept:'application/json'}});
      const result = await response.json();
      output.textContent = result.message;
      if (result.field && form.elements.namedItem(result.field)) {
        const input = form.elements.namedItem(result.field);
        if (input.closest('details')) input.closest('details').open = true;
        input.setCustomValidity(result.message);
        input.reportValidity();
      } else {
        trackQuote(result.ok ? 'success' : 'error',result.ok ? '' : 'server');
      }
      if (result.ok) {
        form.reset();
        form.elements.token.value = result.nextToken;
        if (modal.open && modal.querySelector('.quote-brief')) {
          form.hidden = true;
          modal.querySelector('.quote-brief').hidden = true;
          const confirmed = document.createElement('p');
          confirmed.setAttribute('role','status');
          confirmed.textContent = 'Заявка принята. Менеджер свяжется с вами по указанному телефону.';
          form.after(confirmed);
          modal.addEventListener('close', () => {
            confirmed.remove();
            form.hidden = false;
            modal.querySelector('.quote-brief').hidden = false;
          }, {once:true});
        }
      }
    } catch {
      trackQuote('error','network');
      output.textContent = 'Нет ответа от сервера. Данные остались в форме. Повторите отправку или позвоните нам.';
    } finally {
      button.disabled = false;
    }
  });
}
const heroAction = one('.hero .actions a[href="/#contact"]');
if (heroAction && !document.body.classList.contains('collection-preview') && 'IntersectionObserver' in window) {
  const sticky = heroAction.cloneNode(true);
  sticky.classList.add('mobile-quote');
  sticky.hidden = true;
  document.body.append(sticky);
  new IntersectionObserver(([entry]) => {
    sticky.hidden = entry.boundingClientRect.bottom > 0;
  }).observe(heroAction);
}
if (location.hash === '#contact') queueMicrotask(() => {
  const trigger = one('header a[href="/#contact"]');
  if (trigger) trigger.click();
});
});
