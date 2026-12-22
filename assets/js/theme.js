
(function(){var b=document.getElementById('burger'),m=document.getElementById('menu');
if(b&&m)b.addEventListener('click',function(){var o=m.classList.toggle('open');b.setAttribute('aria-expanded',o);});
document.querySelectorAll('.th-slider').forEach(function(s){var track=s.querySelector('.th-slider-track'),slides=s.children.length?track.children.length:0,dots=s.querySelector('.th-slider-dots'),i=0,timer;
if(!track||slides<2)return;for(var n=0;n<slides;n++){(function(n){var d=document.createElement('button');d.type='button';d.setAttribute('aria-label','Go to featured post '+(n+1));d.addEventListener('click',function(){go(n);restart();});dots.appendChild(d);})(n);}
function go(n){i=(n+slides)%slides;track.style.transform='translateX(-'+(i*100)+'%)';Array.prototype.forEach.call(dots.children,function(d,k){d.classList.toggle('active',k===i);});}
function restart(){clearInterval(timer);timer=setInterval(function(){go(i+1);},6000);}go(0);restart();
s.addEventListener('mouseenter',function(){clearInterval(timer);});s.addEventListener('mouseleave',restart);});var lastFocus=null;
function openModal(m){if(!m)return;lastFocus=document.activeElement;m.classList.add('open');document.body.style.overflow='hidden';var x=m.querySelector('.x');if(x)x.focus();}
function closeModal(m){m.classList.remove('open');document.body.style.overflow='';if(lastFocus&&lastFocus.focus)lastFocus.focus();}
document.querySelectorAll('[data-open]').forEach(function(a){a.addEventListener('click',function(e){e.preventDefault();openModal(document.querySelector(a.getAttribute('data-open')));});});
/* Any other Download link pointing at a #download anchor opens the modal too. */
document.querySelectorAll('a[href$="#download"]').forEach(function(a){if(a.hasAttribute('data-open'))return;a.addEventListener('click',function(e){e.preventDefault();openModal(document.getElementById('downloadModal'));});});
document.querySelectorAll('.modal').forEach(function(m){m.addEventListener('click',function(e){if(e.target===m||e.target.closest('.x'))closeModal(m);});});
document.addEventListener('keydown',function(e){if(e.key==='Escape')document.querySelectorAll('.modal.open').forEach(closeModal);});
})();
