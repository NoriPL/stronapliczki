// basic slider (single active)
document.addEventListener('DOMContentLoaded',()=>{
  const slider = document.querySelector('.hero-slider--premium');
  if(!slider) return;
  const slides = slider.querySelectorAll('.hero-slide');
  let i=0;
  /* autoslide disabled */
/*setInterval(()=>{
    if(!slides.length) return;
    slides[i].classList.remove('active');
    i=(i+1)%slides.length;
    slides[i].classList.add('active');
  }, 6000);*/
});

// particle lines
(function(){
  const hero = document.querySelector('.hero-slider--premium');
  const canvas = document.querySelector('.hero-canvas');
  if(!hero || !canvas) return;
  const ctx = canvas.getContext('2d');
  let dpr = Math.max(1, window.devicePixelRatio || 1);
  let W,H,points=[], mouse={x:-9999,y:-9999};

  function resize(){
    const r = hero.getBoundingClientRect();
    canvas.width = Math.floor(r.width*dpr);
    canvas.height = Math.floor(r.height*dpr);
    canvas.style.width = r.width+'px';
    canvas.style.height = r.height+'px';
    W=canvas.width; H=canvas.height;
    points=[];
    const density = Math.max(60, Math.floor((W*H)/120000));
    for(let i=0;i<density;i++){
      points.push({x:Math.random()*W,y:Math.random()*H,vx:(Math.random()-.5)*0.3*dpr,vy:(Math.random()-.5)*0.3*dpr});
    }
  }

  function step(){
    ctx.clearRect(0,0,W,H);
    const maxDist = 140*dpr, mouseInf = 180*dpr;
    for(let i=0;i<points.length;i++){
      const p=points[i];
      p.x+=p.vx; p.y+=p.vy;
      if(p.x<0||p.x>W) p.vx*=-1;
      if(p.y<0||p.y>H) p.vy*=-1;
      const dx=p.x-mouse.x, dy=p.y-mouse.y, md2=dx*dx+dy*dy;
      if(md2<mouseInf*mouseInf){
        const f=-0.12*dpr, inv=Math.sqrt(md2+0.0001);
        p.vx+=(dx/inv)*f; p.vy+=(dy/inv)*f;
      }
      for(let j=i+1;j<points.length;j++){
        const q=points[j], dx2=p.x-q.x, dy2=p.y-q.y, d2=dx2*dx2+dy2*dy2;
        if(d2<maxDist*maxDist){
          const a=1-(d2/(maxDist*maxDist));
          ctx.strokeStyle='rgba(14,42,79,'+(0.25*a)+')';
          ctx.lineWidth=1*dpr;
          ctx.beginPath(); ctx.moveTo(p.x,p.y); ctx.lineTo(q.x,q.y); ctx.stroke();
        }
      }
      ctx.fillStyle='rgba(14,42,79,.45)';
      ctx.beginPath(); ctx.arc(p.x,p.y,1.4*dpr,0,Math.PI*2); ctx.fill();
    }
    requestAnimationFrame(step);
  }

  resize();
  window.addEventListener('resize', resize);
  hero.addEventListener('mousemove', e=>{
    const r=hero.getBoundingClientRect(); mouse.x=(e.clientX-r.left)*dpr; mouse.y=(e.clientY-r.top)*dpr;
  });
  hero.addEventListener('mouseleave', ()=>{mouse.x=-9999;mouse.y=-9999;});
  requestAnimationFrame(step);
})();

// reveal lines
(function(){
  const lines = document.querySelectorAll('.tugente-line');
  if(!lines.length) return;
  const obs = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting){
        lines.forEach((line,idx)=> setTimeout(()=> line.classList.add('in'), idx*80));
      }
    });
  },{threshold:.25});
  obs.observe(lines[0]);
})();

// testimonials simple slider
document.addEventListener('DOMContentLoaded', ()=>{
  const wrap = document.querySelector('[data-tslider]');
  if(!wrap) return;
  const track = wrap.querySelector('.t-track');
  const items = wrap.querySelectorAll('.t-item');
  const prev = wrap.querySelector('.prev');
  const next = wrap.querySelector('.next');
  let idx = 0;
  function goto(i){
    idx = (i + items.length) % items.length;
    track.scrollTo({left: track.clientWidth * idx, behavior: 'smooth'});
  }
  prev.addEventListener('click', ()=>goto(idx-1));
  next.addEventListener('click', ()=>goto(idx+1));
  // auto
  setInterval(()=>goto(idx+1), 5500);
});


// === Precise SVG border alignment for hero photo ===
(function(){
  const frame = document.querySelector('.hero-photo-frame');
  const svg = document.querySelector('.hero-photo-border');
  const rect = svg ? svg.querySelector('rect') : null;
  const mask = document.querySelector('.hero-photo-mask');
  if(!frame || !svg || !rect || !mask) return;

  function sync(){
    const r = mask.getBoundingClientRect();
    // computed border-radius in px (one value is fine; we keep it symmetric)
    const br = parseFloat(getComputedStyle(mask).borderTopLeftRadius) || 16;
    // convert px radius to SVG's 0..100 space
    const rx = Math.max(0, Math.min(50, (br / r.width) * 100));
    const ry = Math.max(0, Math.min(50, (br / r.height) * 100));

    rect.setAttribute('x', 0);
    rect.setAttribute('y', 0);
    rect.setAttribute('width', 100);
    rect.setAttribute('height', 100);
    rect.setAttribute('rx', rx.toFixed(3));
    rect.setAttribute('ry', ry.toFixed(3));

    // place stroke outside: increase svg box by stroke px
    const stroke = 3; // must match CSS
    svg.style.top = `-${stroke}px`;
    svg.style.left = `-${stroke}px`;
    svg.style.width = `calc(100% + ${stroke*2}px)`;
    svg.style.height = `calc(100% + ${stroke*2}px)`;
  }

  window.addEventListener('resize', sync);
  window.addEventListener('load', sync);
  setTimeout(sync, 60);
})();


// enhanced testimonials slider with dots
document.addEventListener('DOMContentLoaded', ()=>{
  const wrap = document.querySelector('.testimonials [data-tslider]');
  if(!wrap) return;
  const track = wrap.querySelector('.t-track');
  const items = wrap.querySelectorAll('.t-item');
  const prev = wrap.querySelector('.prev');
  const next = wrap.querySelector('.next');
  const dots = wrap.querySelectorAll('.t-dot');
  let idx = 0, lock=false;

  function goto(i, smooth=true){
    idx = (i + items.length) % items.length;
    if(smooth){
      track.style.transform = `translateX(-${idx*100}%)`;
    }else{
      track.style.transition='none';
      track.style.transform = `translateX(-${idx*100}%)`;
      // force repaint then restore transition
      requestAnimationFrame(()=>{ track.style.transition='transform .4s ease'; });
    }
    dots.forEach((d,di)=>{
      d.classList.toggle('is-active', di===idx);
      d.setAttribute('aria-selected', di===idx ? 'true':'false');
    });
  }
  prev.addEventListener('click', ()=>goto(idx-1));
  next.addEventListener('click', ()=>goto(idx+1));
  dots.forEach((d,di)=> d.addEventListener('click', ()=>goto(di)));

  // auto
  setInterval(()=>goto(idx+1), 6000);
  goto(0,false);
});


// Stacked testimonials slider with fade+slide
document.addEventListener('DOMContentLoaded', ()=>{
  const wrap = document.querySelector('.testimonials [data-tslider]');
  if(!wrap) return;
  const viewport = wrap.querySelector('.t-viewport');
  const cards = Array.from(wrap.querySelectorAll('.t-card'));
  const prev = wrap.querySelector('.prev');
  const next = wrap.querySelector('.next');
  const dots = Array.from(wrap.querySelectorAll('.t-dot'));
  let idx = Math.max(0, cards.findIndex(c => c.classList.contains('is-active')));
  let timer;

  function setHeight() {
    const active = cards[idx];
    if (!active) return;
    viewport.style.height = active.offsetHeight + 'px';
  }

  function show(i){
    idx = (i + cards.length) % cards.length;
    cards.forEach((c,ci)=>{
      c.classList.toggle('is-active', ci===idx);
      c.setAttribute('aria-hidden', ci===idx ? 'false' : 'true');
    });
    dots.forEach((d,di)=>{
      d.classList.toggle('is-active', di===idx);
      d.setAttribute('aria-selected', di===idx ? 'true':'false');
    });
    setHeight();
    resetAuto();
  }

  function resetAuto(){
    clearInterval(timer);
    timer = setInterval(()=> show(idx+1), 6000);
  }

  prev.addEventListener('click', ()=> show(idx-1));
  next.addEventListener('click', ()=> show(idx+1));
  dots.forEach((d,di)=> d.addEventListener('click', ()=> show(di)));

  window.addEventListener('load', setHeight);
  window.addEventListener('resize', setHeight);
  setTimeout(setHeight, 60);
  resetAuto();
});
