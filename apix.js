const $ = selector => document.querySelector(selector);
const parts = {jersey:'Майка', shorts:'Шорты', socks:'Гетры'};
const colors = {blue:['Синий','#1845c9'], navy:['Тёмно-синий','#233952'], red:['Красный','#b52235'], white:['Белый','#eff2f5']};
const kit = {jersey:'blue',shorts:'blue',socks:'blue'};
let active = 'jersey', attached = false, crestURL = '', crestVersion = 0;
const form = $('#request');
const productId=new URLSearchParams(location.search).get('product');
const productName=document.getElementById('item-'+productId)?.querySelector('h3')?.textContent;
if(productName){
  $('#requested-product').textContent='К расчёту: '+productName;
  $('#requested-product').hidden=false;
}
const productURL = key => 'assets/'+key+(kit[key] === 'blue' ? '' : '-'+kit[key])+'.png';
function button(label,action){
  const element=document.createElement('button');
  element.type='button';element.textContent=label;element.onclick=action;return element;
}
function render(){
  for(const key of Object.keys(parts)){
    const selected = key===active;
    $('#parts [data-part="'+key+'"]').setAttribute('aria-pressed',selected);
    const garment=$('#outfit [data-part="'+key+'"]');
    garment.firstChild.src=productURL(key);
    garment.setAttribute('aria-pressed',selected);
  }
  for(const swatch of $('#colors').children) swatch.setAttribute('aria-pressed',swatch.dataset.color===kit[active]);
  $('#chosen').textContent=parts[active]+' · '+colors[kit[active]][0];
  const count=$('#players').value;
  const valid=$('#players').validity.valid;
  $('#kit-count').textContent=valid?'Маек: '+count+' · Шорт: '+count+' · Пар гетр: '+count:'Введите количество от 1 до 999.';
  $('#use-kit').disabled=!valid;
  $('#selection').hidden=!attached;
  $('#selection-summary').textContent=Object.entries(parts).map(([k,n])=>n+' — '+colors[kit[k]][0].toLowerCase()).join(' · ')+'. '+$('#kit-count').textContent;
  for(const image of [$('.crest'),$('#selection-logo')]){
    image.hidden=!crestURL;
    if(crestURL)image.src=crestURL;else image.removeAttribute('src');
  }
  $('#remove-crest').hidden=!crestURL;
  $('#draft').textContent='';
}
function selectPart(key){active=key;render()}
for(const [key,name] of Object.entries(parts)){
  const tab=button(name,()=>selectPart(key));tab.className='part';tab.dataset.part=key;$('#parts').append(tab);
  const piece=button('',()=>selectPart(key));piece.className='garment';piece.dataset.part=key;piece.setAttribute('aria-label','Выбрать: '+name);
  const img=new Image();img.alt=name;piece.append(img);
  if(key==='jersey'){const crest=new Image();crest.alt='Эмблема';crest.className='crest';crest.hidden=true;piece.append(crest)}
  $('#outfit').append(piece);
}
for(const [key,[name,color]] of Object.entries(colors)){
  const swatch=button('',()=>{kit[active]=key;render()});swatch.className='swatch';swatch.dataset.color=key;swatch.title=name;swatch.setAttribute('aria-label',name);swatch.style.setProperty('--swatch',color);$('#colors').append(swatch);
}
function openStudio(){ $('#studio').hidden=false;$('#football').setAttribute('aria-expanded','true') }
$('#football').onclick=()=>{if($('#studio').hidden)openStudio();else{$('#studio').hidden=true;$('#football').setAttribute('aria-expanded','false')}};
$('#players').oninput=()=>{if(attached)form.elements.count.value=$('#players').value;render()};
form.elements.count.oninput=()=>{if(attached){$('#players').value=form.elements.count.value;render()}};
$('#use-kit').onclick=()=>{attached=true;form.elements.count.value=$('#players').value;render();location.hash='price'};
$('#selection a').onclick=openStudio;
function setCrest(url){
  if(crestURL)URL.revokeObjectURL(crestURL);
  crestURL=url;render();
}
$('#crestfile').onchange=async event=>{
  const file=event.target.files[0];if(!file)return;
  const version=++crestVersion;
  const url=URL.createObjectURL(file);
  try{
    if(!['image/png','image/jpeg','image/webp'].includes(file.type))throw Error();
    const test=new Image();test.src=url;await test.decode();
    if(version!==crestVersion){URL.revokeObjectURL(url);return}
    setCrest(url);$('#crest-status').textContent=file.name;
  }catch{URL.revokeObjectURL(url);if(version===crestVersion)$('#crest-status').textContent='Выберите изображение PNG, JPEG или WebP.'}
};
$('#remove-crest').onclick=()=>{crestVersion++;setCrest('');$('#crestfile').value='';$('#crest-status').textContent=''};
function search(){let found=false;for(const item of $('#catalog').children){item.hidden=!item.dataset.term.includes($('#findkit').value.trim().toLowerCase());found ||= !item.hidden}$('#empty').hidden=found}
$('#findkit').oninput=search;$('#findkit').onkeydown=e=>{if(e.key==='Enter')location.hash='cols'};
function clearSearch(){ $('#findkit').value=''; search(); }
$('#clear-search').onclick=$('.catbtn').onclick=clearSearch;
document.querySelectorAll('.foot-nav a[href^="#item-"]').forEach(link=>link.addEventListener('click',clearSearch));
form.oninput=()=>$('#draft').textContent='';
form.onsubmit=e=>{e.preventDefault();const f=form.elements;$('#draft').textContent=['Демонстрационный черновик. Отправка менеджеру пока не подключена.',productName?'Экипировка: '+productName:'',f.team.value+' · '+f.contact.value,'Игроков: '+f.count.value,attached?$('#selection-summary').textContent:'',attached&&crestURL?'С эмблемой команды':'',f.match.value?'К дате: '+f.match.value:'',f.layout.files[0]?'Макет: '+f.layout.files[0].name:''].filter(Boolean).join('\n')};
let frame=0;
const reducedMotion=matchMedia('(prefers-reduced-motion: reduce)');
function next(){frame=1-frame;$('#campaign-photo').src=frame?'assets/huddle.jpg':'assets/match.jpg';$('#campaign-photo').alt=frame?'Командный круг на футбольном поле':'Футболист в синей форме ведёт мяч на мокром поле';$('#frame').textContent=frame?'02 / 02':'01 / 02'}
$('#rotate').onclick=next;
setInterval(()=>{if(!reducedMotion.matches&&!document.hidden&&$('.hero').getBoundingClientRect().bottom>100)next()},6000);
render();
