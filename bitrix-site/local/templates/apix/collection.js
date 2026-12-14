document.addEventListener('DOMContentLoaded', () => {
  const page = document.querySelector('.collection');
  const dialog = document.querySelector('#order-modal');
  const form = dialog?.querySelector('form');
  if (!form) return;
  const fields = form.elements;
  const product = page?.dataset.kind === 'product' ? page.querySelector('[data-model-id]') : null;
  const quick = product?.querySelector('.model-intro .btn');
  const preview = document.querySelector('#try');
  const size = document.querySelector('#team-size');
  const number = document.querySelector('#sample-number');
  const swatches = [...document.querySelectorAll('[data-color]')];
  const storageKey = 'apix:design:' + product?.dataset.modelId;
  let color = '';
  let source = '';
  let selectedModel = '';
  let deadlineRequested = false;
  let previousContext = '';
  let previewTracked = false;
  // Only an explicit opt-in allows internal measurement in this tab. Never
  // replay interactions from before the choice or use the map permission.
  const consentKey = 'apix:measure:v1';
  const visitKey = 'apix:visit:v1';
  const choices = document.querySelectorAll('[data-apix-measure]');
  const noMap = document.querySelector('.cookie-note [data-choice-map="no"]');
  const necessaryOnly = noMap?.textContent;
  const canonical = document.querySelector('link[rel="canonical"]');
  const path = location.pathname.replace(/\/index\.php$/, '/');
  const currentPage = (canonical && new URL(canonical.href).pathname === path) ||
    /^\/(?:cookies|privacy|consent|details)\/$/.test(path) ? path : '';
  function permission() {
    try { return sessionStorage.getItem(consentKey) === 'yes'; }
    catch { return false; }
  }
  function channel() {
    const medium = new URLSearchParams(location.search).get('utm_medium')?.toLowerCase();
    if (['cpc','ppc','paid','cpm','paid_social'].includes(medium)) return 'paid';
    if (['social','email','organic'].includes(medium)) return medium;
    if (document.referrer) {
      const ref = new URL(document.referrer);
      if (ref.origin === location.origin) return 'unknown';
      if (/(^|\.)(yandex\.ru|ya\.ru|google\.com|google\.ru|bing\.com)$/.test(ref.hostname)) return 'organic';
      if (/(^|\.)(vk\.com|vk\.ru|t\.me|ok\.ru)$/.test(ref.hostname)) return 'social';
      return 'referral';
    }
    return 'unknown';
  }
  function visit() {
    try {
      if (!permission()) return null;
      const saved = JSON.parse(sessionStorage.getItem(visitKey));
      if (saved) return saved;
      if (!currentPage || !canonical) return null;
      const first = {landing:currentPage, channel:channel()};
      sessionStorage.setItem(visitKey, JSON.stringify(first));
      return first;
    } catch { return null; }
  }
  function syncChoice() {
    const enabled = permission();
    choices.forEach(input => input.checked = enabled);
    if (noMap) noMap.textContent = enabled ? 'Без карты' : necessaryOnly;
  }
  choices.forEach(choice => choice.addEventListener('change', () => {
    try {
      if (choice.checked) {
        sessionStorage.setItem(consentKey, 'yes');
        visit();
      } else {
        sessionStorage.removeItem(consentKey);
        sessionStorage.removeItem(visitKey);
      }
    } catch {}
    syncChoice();
  }));
  window.addEventListener('pageshow', syncChoice);
  syncChoice();
  visit();
  form.addEventListener('formdata', event => {
    const first = visit();
    if (!first) return;
    event.formData.set('landing', first.landing);
    event.formData.set('channel', first.channel);
  });
  function sourceBlock(link) {
    const explicit = link.dataset.origin;
    if (['Плитка','Кейс','Примерка','Итог','Первый экран','Стоимость','Категория','Клуб',
      'Вопросы','Плавающая кнопка','Блог','Работы','Контакты'].includes(explicit)) return explicit;
    if (link.dataset.plan) return 'Комплект';
    if (link.closest('header,.utility-bar')) return 'Шапка';
    if (link.closest('footer')) return 'Подвал';
    if (link.closest('#faq')) return 'Вопросы';
    if (link.closest('.hero')) return 'Первый экран';
    if (link.closest('dialog')) return 'Коллаж';
    if (link.closest('.collection-total')) return 'Итог';
    if (link.closest('.price-list')) return 'Список цен';
    if (link.closest('.match-banner')) return 'Срок пошива';
    if (link.closest('.workshop-location')) return 'Адрес';
    if (link.closest('#factory')) return 'Производство';
    return 'Страница';
  }
  const modelId = link => link?.dataset.reference?.match(/^product:([1-9]\d*)$/)?.[1];
  const track = (event, data = {}) => {
    if (!permission()) return;
    window.dataLayer ||= [];
    window.dataLayer.push({
      event, device_group: matchMedia('(max-width:767px)').matches ? 'mobile' : 'desktop',
      ...(product ? {product_id: product.dataset.modelId} : {}), ...data
    });
  };
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link) return;
    const contact = link.protocol === 'tel:' ? 'phone' :
      /^(?:www\.)?vk\.(?:com|ru)$/.test(link.hostname) ? 'vk' : '';
    if (contact) track('contact_click', {channel:contact, placement:sourceBlock(link)});
  });
  document.querySelector('.catalog-search')?.addEventListener('catalog:search', event => {
    const count = event.detail;
    track('catalog_search', {result_group:count === 0 ? 'zero' : count === 1 ? 'one' : 'many'});
  });

  document.querySelectorAll('[data-gallery]').forEach(gallery => {
    const button = gallery.querySelector('.view-toggle');
    if (!button) return;
    button.addEventListener('click', () => {
      const second = gallery.classList.toggle('alternate');
      button.textContent = second ? 'Детали' : button.dataset.alternate;
      const controls = gallery.parentElement.querySelector('.point-tabs');
      if (controls) {
        controls.hidden = second;
        controls.nextElementSibling.hidden = second;
      }
      const id = modelId(gallery.closest('.model-card')?.querySelector('[data-reference]'));
      track('detail_select',{action:'photo', ...(id ? {product_id:id} : {})});
    });
    let x,y;
    gallery.addEventListener('touchstart', event => {
      x = event.touches[0].clientX;
      y = event.touches[0].clientY;
    },{passive:true});
    gallery.addEventListener('touchend', event => {
      const dx = Math.abs(event.changedTouches[0].clientX - x);
      const dy = Math.abs(event.changedTouches[0].clientY - y);
      if (dx > 50 && dx > 1.6 * dy) {
        if (event.cancelable) event.preventDefault();
        button.click();
      }
    },{passive:false});
  });

  const tabs = [...document.querySelectorAll('.point-tabs button')];
  const frame = product?.querySelector('.model-frame');
  const photo = frame?.querySelector('img');
  function addSpots() {
    if (!photo?.naturalWidth || !tabs.length) return;
    const points = [];
    tabs.forEach(tab => {
      const x = Number(tab.dataset.x), y = Number(tab.dataset.y);
      if (!(x>=0 && x<=100 && y>=0 && y<=100)) return;
      const spot = document.createElement('button');
      spot.type = 'button';
      spot.className = 'jersey-point';
      spot.dataset.point = tab.dataset.point;
      spot.setAttribute('aria-label',tab.textContent);
      spot.setAttribute('aria-pressed',tab.getAttribute('aria-pressed'));
      spot.onclick = () => tab.click();
      frame.append(spot);
      points.push({spot,x,y});
    });
    function position() {
      const scale = Math.max(frame.clientWidth/photo.naturalWidth, frame.clientHeight/photo.naturalHeight);
      const width = photo.naturalWidth*scale, height = photo.naturalHeight*scale;
      const crop = parseFloat(frame.style.getPropertyValue('--crop'))/100;
      const zoom = parseFloat(getComputedStyle(frame).getPropertyValue('--photo-scale')) || 1;
      points.forEach(({spot,x,y}) => {
        const left = ((frame.clientWidth-width)/2 + width*x/100)*zoom + frame.clientWidth*.32*(1-zoom);
        const top = ((frame.clientHeight-height)*crop + height*y/100)*zoom + frame.clientHeight*.5*(1-zoom);
        spot.hidden = left<22 || top<22 || left>frame.clientWidth-22 || top>frame.clientHeight-22;
        spot.style.left = left+'px';
        spot.style.top = top+'px';
      });
    }
    position();
    new ResizeObserver(position).observe(frame);
  }
  if (photo?.complete) addSpots();
  else photo?.addEventListener('load',addSpots,{once:true});
  tabs.forEach(tab => tab.onclick = () => {
    document.querySelectorAll('[data-point]').forEach(el => el.setAttribute('aria-pressed',String(el.dataset.point===tab.dataset.point)));
    document.querySelector('.point-text').textContent = tab.dataset.hint;
    track('detail_select',{action:['shoulder','number','crest'][tab.dataset.point]});
  });

  const brief = document.createElement('section');
  brief.className = 'quote-brief';
  brief.innerHTML = '<strong aria-live="polite"></strong><button type="button" class="text-action">Изменить</button>';
  form.before(brief);
  const change = brief.querySelector('button');
  const extra = {};
  for (const name of ['sample_number','color','category_id']) {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    form.append(input);
    extra[name] = input;
  }
  const summary = page?.querySelector('[data-selection]');
  const players = new Intl.PluralRules('ru');
  function countText(value) {
    if (!value || !validSize(value)) return '';
    return value+' '+({one:'игрок',few:'игрока',many:'игроков'}[players.select(+value)] || 'игроков');
  }
  function showBrief() {
    const ref = fields.reference.value;
    const label = fields.subject.value;
    const title = ref.startsWith('cases:') ? 'По примеру работы «'+label+'»' :
      ref.startsWith('plan:') ? 'Комплект «'+label+'»' : label || 'Расчёт командной формы';
    const options = [extra.color.value,extra.sample_number.value && '№ '+extra.sample_number.value].filter(Boolean);
    if (!options.length && ref.startsWith('product:')) options.push(fields.sport.value);
    const line = brief.querySelector('strong');
    const details = [options.join(' · '),countText(fields.quantity.value)].filter(Boolean).join(' · ');
    line.textContent = title;
    if (details) {
      const row = document.createElement('span');
      row.textContent = details;
      line.append(row);
    }
    brief.hidden = !label && !details;
  }
  function renderDesign() {
    const selected = swatches.find(s => s.dataset.color===color);
    swatches.forEach(s => s.setAttribute('aria-pressed',String(s===selected)));
    preview.querySelector('[data-color-label]').textContent = color || 'Цвет не выбран';
    preview.querySelector('#shirt-color')?.setAttribute('fill',selected?.style.getPropertyValue('--swatch') || '#115644');
    const digit = preview.querySelector('#shirt-number');
    if (digit) digit.textContent = number.value || '17';
    const hints = [!color && 'зелёный цвет',!number.value && '№ 17'].filter(Boolean);
    preview.querySelector('[data-example]').textContent = hints.length ? 'Пример — '+hints.join(' и ')+'.' : 'Номер на эскизе показан для одного игрока.';
    const quantity = validSize(size.value) ? size.value : '';
    const options = [color,number.value && '№ '+number.value,countText(quantity)].filter(Boolean);
    summary.textContent = [quick.dataset.request,...(options.length ? options : ['Цвет и номер можно выбрать позже'])].join(' · ');
    try { sessionStorage.setItem(storageKey,JSON.stringify([color,number.value,quantity])); } catch {}
  }
  const sizePattern = '[1-9][0-9]{0,5}';
  const sizeRegex = new RegExp('^'+sizePattern+'$');
  function validSize(value) { return !value || sizeRegex.test(value); }
  function recordChange(action) {
    if (!permission()) return;
    if (!previewTracked) track('preview_change',{action});
    previewTracked = true;
  }
  if (preview) {
    try {
      const [savedColor,savedNumber,savedSize] = JSON.parse(sessionStorage.getItem(storageKey) || '[]');
      if (swatches.some(s => s.dataset.color===savedColor)) color = savedColor;
      if (/^[0-9]{1,2}$/.test(savedNumber)) number.value = savedNumber;
      if (savedSize && validSize(savedSize)) size.value = savedSize;
    } catch {}
    const error = preview.querySelector('.jersey-error');
    swatches.forEach(s => s.onclick = () => {
      color = color===s.dataset.color ? '' : s.dataset.color;
      recordChange('color');
      renderDesign();
    });
    let lastValidNumber = number.value;
    number.oninput = () => {
      const invalid = !/^[0-9]{0,2}$/.test(number.value);
      if (invalid) number.value = lastValidNumber;
      else lastValidNumber = number.value;
      error.textContent = invalid ? 'Введите одну или две цифры. Другой формат укажите в комментарии.' : '';
      if (number.value) recordChange('number');
      renderDesign();
    };
    size.oninput = () => {
      const valid = validSize(size.value);
      error.textContent = valid ? '' : 'Укажите целое количество игроков от 1 до 999999 или очистите поле.';
      size.setAttribute('aria-invalid',String(!valid));
      renderDesign();
    };
    preview.querySelector('[data-clear]').onclick = () => {
      color = lastValidNumber = number.value = size.value = error.textContent = '';
      size.removeAttribute('aria-invalid');
      renderDesign();
    };
    renderDesign();
  }
  const mismatch = document.createElement('div');
  mismatch.className = 'quote-conflict';
  mismatch.hidden = true;
  mismatch.innerHTML = '<p>Модель относится к другому виду спорта.</p><button type="button" class="text-action">Вернуть спорт</button><button type="button" class="text-action">Убрать изделие</button>';
  fields.sport.closest('label').after(mismatch);
  let originalSport = '';
  const updateSport = () => {
    const conflict = fields.reference.value.startsWith('product:') && originalSport && fields.sport.value!==originalSport;
    mismatch.hidden = !conflict;
    fields.sport.setCustomValidity(conflict ? 'Верните исходный вид спорта или уберите изделие.' : '');
    showBrief();
  };
  mismatch.firstElementChild.nextElementSibling.onclick = () => {
    fields.sport.value = originalSport;
    updateSport();
  };
  mismatch.lastElementChild.onclick = () => {
    fields.subject.value = fields.reference.value = extra.color.value = extra.sample_number.value = '';
    updateSport();
  };
  fields.sport.addEventListener('change',updateSport);
  // Keep the original value visible for correction, including pasted decimals.
  const quantity = fields.quantity;
  quantity.type = 'text';
  quantity.inputMode = 'numeric';
  quantity.pattern = sizePattern;
  const label = quantity.closest('label');
  const position = document.createComment('quantity');
  label.before(position);
  const recovery = document.createElement('div');
  recovery.className = 'quote-quantity';
  recovery.hidden = true;
  recovery.innerHTML = '<p id="quantity-error" role="alert">Введите целое число от 1 до 999 999.</p><button type="button" class="text-action">Продолжить без количества</button>';
  label.after(recovery);
  function updateQuantity() {
    const invalid = !validSize(quantity.value);
    recovery.hidden = !invalid;
    quantity.setAttribute('aria-invalid',String(invalid));
    if (invalid) quantity.setAttribute('aria-describedby','quantity-error');
    else quantity.removeAttribute('aria-describedby');
  }
  quantity.addEventListener('input', () => {
    updateQuantity();
    if (preview && fields.reference.value===quick.dataset.reference && validSize(quantity.value)) {
      size.value = quantity.value;
      size.dispatchEvent(new Event('input'));
    }
    showBrief();
  });
  recovery.querySelector('button').onclick = () => {
    quantity.value = '';
    quantity.dispatchEvent(new Event('input',{bubbles:true}));
    position.after(label,recovery);
    fields.tel.focus();
  };
  change.onclick = () => {
    if (preview && fields.reference.value===quick.dataset.reference) {
      dialog.close();
      preview.scrollIntoView({block:'start'});
      swatches[0].focus({preventScroll:true});
    } else {
      form.querySelector('details').open = true;
      fields.quantity.focus();
    }
  };
  form.addEventListener('quote:prepare', event => {
    const link = event.detail;
    source = sourceBlock(link);
    deadlineRequested = link.dataset.origin === 'Вопросы';
    selectedModel = modelId(link);
    fields.source.value = source;
    fields.page.value = currentPage;
    if (product && fields.reference.value===quick.dataset.reference) fields.subject.value = quick.dataset.request;
    if (!fields.subject.value && page?.dataset.direction) fields.subject.value = page.dataset.direction;
    extra.category_id.value = page?.dataset.category || '';
    const key = fields.reference.value || fields.subject.value;
    if (previousContext!==key) {
      fields.quantity.value = '';
      form.querySelector('details').open = !!link.closest('.match-banner');
    }
    previousContext = key;
    extra.color.value = extra.sample_number.value = '';
    if (preview && fields.reference.value===quick.dataset.reference) {
      fields.quantity.value = size.value;
      extra.color.value = color;
      extra.sample_number.value = number.value;
    }
    originalSport = fields.sport.value;
    updateSport();
    updateQuantity();
    if (recovery.hidden) position.after(label,recovery);
    else form.prepend(label,recovery);
  });
  form.addEventListener('quote:stage',event => {
    const {stage,reason} = event.detail;
    if (stage==='open') {
      if (source==='Клуб') form.querySelector('details').open = true;
      dialog.scrollTop = 0;
      if (deadlineRequested) {
        form.querySelector('details').open = true;
        fields.deadline.focus();
        fields.deadline.scrollIntoView({block:'center'});
      }
    }
    track('lead_'+stage,{source_block:source,...(selectedModel ? {product_id:selectedModel} : {}),...(reason ? {error_code:reason} : {})});
  });
  form.addEventListener('reset', () => {
    previousContext = '';
    mismatch.hidden = true;
    fields.sport.setCustomValidity('');
    form.querySelector('details').open = false;
    queueMicrotask(() => { if (dialog.open) dialog.scrollTop = 0; });
  });
  if (!product) return;
  const sticky = quick.cloneNode(true);
  sticky.classList.add('mobile-quote');
  sticky.dataset.origin = 'Плавающая кнопка';
  sticky.hidden = true;
  document.body.append(sticky);
  const actions = [...page.querySelectorAll('a[href="/#contact"]')];
  const header = document.querySelector('header');
  const controls = [...page.querySelectorAll('button, input, a, summary, .jersey-controls, .model-frame')];
  const footer = document.querySelector('footer');
  const mobile = matchMedia('(max-width:767px)');
  function updateSticky() {
    if (!mobile.matches || dialog.open) {
      sticky.hidden = true;
      return;
    }
    const top = Math.max(0, header?.getBoundingClientRect().bottom || 0);
    const hasAction = quick.getBoundingClientRect().bottom>top || actions.some(action => {
      const rect=action.getBoundingClientRect();
      return rect.top<innerHeight && rect.bottom>top;
    });
    // Reserve the bottom band for in-page controls while they pass under the action.
    const bottomBand = innerHeight - 80 - (parseFloat(getComputedStyle(sticky).bottom) || 12);
    sticky.hidden = hasAction || controls.some(control => {
      const rect = control.getBoundingClientRect();
      return rect.bottom>bottomBand && rect.top<innerHeight && rect.width>0;
    }) || footer?.getBoundingClientRect().top<innerHeight;
  }
  addEventListener('scroll',updateSticky,{passive:true});
  addEventListener('resize',updateSticky);
  dialog.addEventListener('close',updateSticky);
  page.addEventListener('toggle',updateSticky,true);
  new ResizeObserver(updateSticky).observe(page);
  updateSticky();

  const faq = page.querySelector('#faq');
  if (faq) faq.dataset.stage='faq';
  const watched = new Map();
  const observer = new IntersectionObserver(entries => {
    for (const entry of entries) {
      const heading = entry.target;
      clearTimeout(watched.get(heading));
      if (!entry.isIntersecting || document.hidden || !permission()) continue;
      watched.set(heading,setTimeout(() => {
        if (document.hidden || !permission()) return;
        track('section_view',{section:heading.closest('[data-stage]').dataset.stage});
        observer.unobserve(heading);
        watched.delete(heading);
      },1000));
    }
  });
  let viewed = false;
  function watchView() {
    const active = !document.hidden && permission();
    if (active && !viewed) { track('product_view'); viewed=true; }
    for (const [heading,timer] of watched) {
      clearTimeout(timer);
      observer.unobserve(heading);
      if (active) observer.observe(heading);
    }
  }
  page.querySelectorAll('[data-stage] h2').forEach(heading => watched.set(heading,null));
  document.addEventListener('visibilitychange',watchView);
  choices.forEach(choice => choice.addEventListener('change',watchView));
  watchView();
});
