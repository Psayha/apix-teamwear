const all = selector => [...document.querySelectorAll(selector)];
const one = selector => document.querySelector(selector);
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
function filterCatalog(name, key) {
  all('.filter').forEach(button => button.setAttribute('aria-pressed', String(button.textContent === name)));
  all('#catalog .product').forEach(product => {
    product.hidden = key ? product.dataset.key !== key : name !== 'Все' && product.dataset.sport !== name;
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
const form = one('form');
if (form) {
  const sport = new URLSearchParams(location.search).get('sport') || form.dataset.sport;
  if ([...form.elements.sport.options].some(option => option.value === sport)) form.elements.sport.value = sport;
  all('[data-plan]').forEach(link => link.onclick = () => form.elements.comment.value = 'Комплект «'+link.dataset.plan+'»');
  form.onsubmit = event => {
    event.preventDefault();
    form.querySelector('output').textContent = 'Заявка заполнена. Чтобы передать её в производство, напишите APIX во ВКонтакте.';
  };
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

const menuToggle = one('.menu-toggle');
if (menuToggle) {
  const menu = one('#home-nav');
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
