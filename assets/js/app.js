const buttons=document.querySelectorAll('.filter');
const cards=document.querySelectorAll('.card');
buttons.forEach(button=>button.addEventListener('click',()=>{
 const chosen=button.dataset.filter;
 buttons.forEach(b=>b.classList.toggle('active',b===button));
 cards.forEach(card=>card.hidden=chosen!=='Semua Menu'&&card.dataset.category!==chosen);
}));
const toggle=document.querySelector('.toggle'),nav=document.querySelector('.nav');
toggle?.addEventListener('click',()=>{
 const open=toggle.getAttribute('aria-expanded')==='true';
 toggle.setAttribute('aria-expanded',String(!open));nav.classList.toggle('open',!open);
});
nav?.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('open');toggle?.setAttribute('aria-expanded','false');}));
