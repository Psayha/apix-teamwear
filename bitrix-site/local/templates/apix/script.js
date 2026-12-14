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
  const gallery = document.querySelector('dialog:not(#order-modal)');
  const tiles = document.querySelectorAll('.hero .tile');
  tiles.forEach(tile => tile.onclick = () => {
    gallery.querySelector('h2').textContent = tile.querySelector('.tag').textContent;
    gallery.querySelector('img').src = tile.querySelector('img').src;
    gallery.showModal();
  });
  gallery.querySelector('button').onclick = () => gallery.close();
  const tile = document.querySelector('.tile[data-next-photo]');
  if (tile) {
    const photo = tile.querySelector('img'), label = tile.querySelector('.tag');
    const original = {src:photo.src, srcset:photo.srcset, label:label.textContent};
    let alternate = false;
    setInterval(() => {
      if (document.hidden || gallery.open || matchMedia('(prefers-reduced-motion:reduce)').matches || tile.matches(':hover,:focus')) return;
      alternate = !alternate;
      photo.srcset = alternate ? tile.dataset.nextSet || '' : original.srcset;
      photo.src = alternate ? tile.dataset.nextPhoto : original.src;
      label.textContent = alternate ? tile.dataset.nextLabel : original.label;
      photo.animate([{opacity:.3},{opacity:1}],400);
    },4000);
  }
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
let opener;
function trackQuote(stage, reason = '') {
  form?.dispatchEvent(new CustomEvent('quote:stage', {detail:{stage, reason}}));
}
modal.addEventListener('close', () => {
  started = false;
  // The floating action may only become visible again after the close event.
  const trigger = opener;
  queueMicrotask(() => {
    if (!modal.open && document.activeElement === document.body) trigger?.focus({preventScroll:true});
  });
});
modal.addEventListener('keydown', event => {
  if (event.key !== 'Tab' || event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey) return;
  const stops = [...modal.querySelectorAll('a[href],button,input,select,textarea,summary,[tabindex]')]
    .filter(el => el.tabIndex >= 0 && !el.matches(':disabled') && !el.closest('[hidden],[inert]') &&
      el.getClientRects().length && getComputedStyle(el).visibility === 'visible');
  const first = stops[0], last = stops.at(-1);
  if (first && (document.activeElement === modal || document.activeElement === (event.shiftKey ? first : last))) {
    event.preventDefault();
    (event.shiftKey ? last : first).focus();
  }
});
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
  opener = link;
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
          modal.querySelector('.order-close').focus({preventScroll:true});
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
if (location.hash === '#contact') queueMicrotask(() => {
  const trigger = one('header a[href="/#contact"]');
  if (trigger) trigger.click();
});
});
