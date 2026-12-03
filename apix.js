const $ = selector => document.querySelector(selector);
const parts = {jersey:'Майка', shorts:'Шорты', socks:'Гетры', jacket:'Олимпийка'};
const colors = {navy:['Тёмно-синий','#1e3156'],blue:['Синий','#124bcc'],red:['Красный','#c12332'],wine:['Бордовый','#852a46'],green:['Зелёный','#197442'],black:['Чёрный','#171b20'],white:['Белый','#eef0f4']};
const kit = {jersey:'blue',shorts:'navy',socks:'blue',jacket:'navy'};
let active='jacket', jacketOn=true, attached=false, crestURL='', crestVersion=0;
const form = $('#request');
const productId=new URLSearchParams(location.search).get('product');
const productName=document.getElementById('item-'+productId)?.querySelector('h3')?.textContent;
if(productName){
  $('#requested-product').textContent='К расчёту: '+productName;
  $('#requested-product').hidden=false;
}
function button(label,action){
  const element=document.createElement('button');
  element.type='button';element.textContent=label;element.onclick=action;return element;
}
function render(){
  for(const key of Object.keys(parts)){
    const tab=$('#parts [data-part="'+key+'"]');
    tab.setAttribute('aria-pressed',String(key===active));
    tab.classList.toggle('omitted',key==='jacket'&&!jacketOn);
  }
  for(const layer of document.querySelectorAll('[data-layer]')){
    const name=layer.dataset.layer, key=name==='bare'?'jersey':name;
    const visible=name==='bare'?!jacketOn:(name==='jersey'||name==='jacket')?jacketOn:true;
    layer.style.display=visible?'':'none';
    layer.classList.toggle('selected',key===active);
    const img=layer.querySelector('.fabric');
    const url='assets/fitting/'+name+'-'+kit[key]+'.png';
    if(img.getAttribute('href')!==url)img.setAttribute('href',url);
  }
  $('#active-title').textContent=parts[active];
  for(const swatch of $('#colors').children)swatch.setAttribute('aria-pressed',String(swatch.dataset.color===kit[active]));
  $('#jacket-toggle').textContent=jacketOn?'Снять олимпийку':'Добавить олимпийку';
  $('#jacket-toggle').hidden=active!=='jacket';
  const pointer=$('.fit-pointer');
  const [x,y]=({jacket:[338,149],jersey:jacketOn?[172,214]:[230,205],shorts:[262,531],socks:[285,747]})[active];
  const endY=y-68;
  pointer.style.display=active==='jacket'&&!jacketOn?'none':'';
  pointer.querySelector('path').setAttribute('d','M'+x+' '+y+' L403 '+endY+' H532');
  pointer.querySelector('circle').setAttribute('cx',x);
  pointer.querySelector('circle').setAttribute('cy',y);
  const title=pointer.querySelector('text');
  title.setAttribute('x',530);title.setAttribute('y',endY-8);title.textContent=parts[active];
  const count=$('#players').value;
  const valid=$('#players').validity.valid;
  $('#use-kit').disabled=!valid;
  $('#fewer').disabled=Number(count)<=1;
  $('#more').disabled=Number(count)>=999;
  $('#selection').hidden=!attached;
  $('#selection-summary').textContent=Object.entries(parts).filter(([k])=>k!=='jacket'||jacketOn).map(([k,n])=>n+' — '+colors[kit[k]][0].toLowerCase()+' × '+count).join(' · ');
  const crest=$('.crest');crest.setAttribute('visibility',crestURL?'visible':'hidden');
  crest.setAttribute('x',jacketOn?'233':'251');crest.setAttribute('y',jacketOn?'117':'139');
  $('#selection-logo').hidden=!crestURL;
  if(crestURL){crest.setAttribute('href',crestURL);$('#selection-logo').src=crestURL}
  else{crest.removeAttribute('href');$('#selection-logo').removeAttribute('src')}
  $('#remove-crest').hidden=!crestURL;
  $('#draft').textContent='';
}
function selectPart(key){active=key;render()}
for(const [key,name] of Object.entries(parts)){
  const tab=button('',()=>selectPart(key));
  const thumbnail=new Image();thumbnail.alt='';thumbnail.src='assets/'+(key==='jacket'?'training':key)+'.png';
  tab.append(thumbnail,document.createTextNode(name));tab.dataset.part=key;$('#parts').append(tab);
}
for(const layer of document.querySelectorAll('[data-layer]')){
  layer.querySelector('.hit').addEventListener('click',()=>selectPart(layer.dataset.layer==='bare'?'jersey':layer.dataset.layer));
}
for(const [key,[name,color]] of Object.entries(colors)){
  const swatch=button('',()=>{kit[active]=key;render()});
  swatch.className='fit-swatch';swatch.dataset.color=key;swatch.title=name;swatch.setAttribute('aria-label',name);
  swatch.style.setProperty('--swatch',color);$('#colors').append(swatch);
}
$('#jacket-toggle').onclick=()=>{jacketOn=!jacketOn;render()};
function updateCount(){if(attached)form.elements.count.value=$('#players').value;render()}
$('#players').oninput=updateCount;
$('#fewer').onclick=()=>{$('#players').stepDown();updateCount()};
$('#more').onclick=()=>{$('#players').stepUp();updateCount()};
form.elements.count.oninput=()=>{if(attached){$('#players').value=form.elements.count.value;render()}};
$('#use-kit').onclick=()=>{attached=true;form.elements.count.value=$('#players').value;render();location.hash='price'};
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
