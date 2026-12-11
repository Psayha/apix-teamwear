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
function filterCatalog(name, key) {
  all('.filter').forEach(button => button.setAttribute('aria-pressed', String(button.textContent === name)));
  all('#catalog .product').forEach(product => {
    product.hidden = key ? product.dataset.key !== key : name !== 'Все' && !product.dataset.sport.split(' · ').includes(name);
  });
}
all('.filter').forEach(button => button.onclick = () => filterCatalog(button.textContent));
all('.cat').forEach(button => button.onclick = () => {
  const name = button.querySelector('b').textContent;
  filterCatalog(name === 'Вратарская' ? 'Футбол' : name, name === 'Вратарская' ? 'keeper' : null);
  location.hash = 'catalog';
  one('#catalog').scrollIntoView();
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
let reviewIndex = 0;
all('#reviews .ctrl button').forEach(button => button.onclick = () => {
  reviewIndex = 1 - reviewIndex;
  const image = one('.review img');
  image.src = image.src.replace(/(court|club)\.webp$/,reviewIndex ? 'club.webp' : 'court.webp');
  image.alt = reviewIndex ? 'Футболка с клубным орнаментом' : 'Игрок в баскетбольной форме';
  one('#rtitle').textContent = reviewIndex ? 'Командная футболка' : 'Баскетбольная форма';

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
if (form) {
  const sport = new URLSearchParams(location.search).get('sport') || form.dataset.sport;
  if ([...form.elements.sport.options].some(option => option.value === sport)) form.elements.sport.value = sport;
  all('[data-plan]').forEach(link => link.onclick = () => form.elements.comment.value = 'Комплект «'+link.dataset.plan+'»');
  const item = new URLSearchParams(location.search).get('item');
  if (item) form.elements.comment.value = item;

}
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
modal.querySelector('.order-close').onclick = () => modal.close();
document.addEventListener('click', event => {
  const link = event.target.closest('a[href="/#contact"]');
  if (!link || !form) return;
  event.preventDefault();
  const gallery = link.closest('dialog');
  if (gallery) gallery.close();
  const subject = link.dataset.request || link.dataset.plan || gallery?.querySelector('h2')?.textContent;
  if (subject && !form.elements.comment.value.includes(subject)) {
    form.elements.comment.value = [form.elements.comment.value, subject].filter(Boolean).join(' — ');
  }
  if (link.dataset.sportRequest) form.elements.sport.value = link.dataset.sportRequest;
  modal.showModal();
});
if (location.hash === '#contact' || modal.querySelector('output')?.textContent.trim()) modal.showModal();
});
