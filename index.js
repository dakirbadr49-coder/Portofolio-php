
/* ── CUSTOM CURSOR ── */
const cur  = document.getElementById('cursor');
const ring = document.getElementById('cursor-ring');
let rx = 0, ry = 0, cx = window.innerWidth/2, cy = window.innerHeight/2;

document.addEventListener('mousemove', e => { cx = e.clientX; cy = e.clientY; });

(function tick(){
  rx += (cx - rx) * .13;
  ry += (cy - ry) * .13;
  cur.style.left  = cx + 'px'; cur.style.top  = cy + 'px';
  ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
  requestAnimationFrame(tick);
})();

document.querySelectorAll('a,button,.card').forEach(el => {
  el.addEventListener('mouseenter', () => document.body.classList.add('hovered'));
  el.addEventListener('mouseleave', () => document.body.classList.remove('hovered'));
});

/* ── PARTICLES ── */
const canvas = document.getElementById('bgCanvas');
const ctx    = canvas.getContext('2d');
let W, H, pts = [];

function resize(){
  W = canvas.width  = window.innerWidth;
  H = canvas.height = window.innerHeight;
}
resize();
window.addEventListener('resize', () => { resize(); init(); });

function init(){
  pts = [];
  const n = Math.floor(W * H / 16000);
  for(let i = 0; i < n; i++){
    pts.push({
      x: Math.random() * W, y: Math.random() * H,
      vx: (Math.random()-.5)*.4, vy: (Math.random()-.5)*.4,
      r: Math.random() * 1.4 + .3, o: Math.random()*.5+.15
    });
  }
}
init();

(function draw(){
  ctx.clearRect(0,0,W,H);
  for(let i=0; i<pts.length; i++){
    for(let j=i+1; j<pts.length; j++){
      const dx=pts[i].x-pts[j].x, dy=pts[i].y-pts[j].y, d=Math.sqrt(dx*dx+dy*dy);
      if(d<130){
        ctx.beginPath();
        ctx.strokeStyle=`rgba(0,229,200,${(1-d/130)*.13})`;
        ctx.lineWidth=.5;
        ctx.moveTo(pts[i].x,pts[i].y); ctx.lineTo(pts[j].x,pts[j].y);
        ctx.stroke();
      }



    }
    const p=pts[i];
    p.x+=p.vx; p.y+=p.vy;
    if(p.x<0)p.x=W; if(p.x>W)p.x=0;
    if(p.y<0)p.y=H; if(p.y>H)p.y=0;
    ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
    ctx.fillStyle=`rgba(0,229,200,${p.o})`; ctx.fill();
  }
  requestAnimationFrame(draw);
})();

/* ── NAV SCROLL ── */
window.addEventListener('scroll', () =>
  document.getElementById('nav').classList.toggle('scrolled', window.scrollY > 60)
);

/* ── HAMBURGER ── */
const burger  = document.getElementById("burger");
const drawer  = document.getElementById("drawer");
function toggleMenu(force){
  const open = force !== undefined ? force : !burger.classList.contains("open");
  burger.classList.toggle("open", open);
  drawer.classList.toggle("open", open);
  document.body.style.overflow = open ? "hidden" : "";
}
burger.addEventListener("click", () => toggleMenu());
drawer.querySelectorAll("a").forEach(a => a.addEventListener("click", () => toggleMenu(false)));

/* ── SCROLL REVEAL + SKILL BARS ── */
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(!e.isIntersecting) return;
    e.target.classList.add('in');
    e.target.querySelectorAll('.skill-fill').forEach(b => {
      b.style.width = b.dataset.pct + '%';
      setTimeout(() => b.classList.add('lit'), 900);
    });
  });
}, { threshold: .12 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

/* ── CARD GLOW FOLLOW ── */
document.querySelectorAll('.card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    card.querySelector('.card-glow').style.setProperty('--mx', ((e.clientX-r.left)/r.width*100).toFixed(1)+'%');
    card.querySelector('.card-glow').style.setProperty('--my', ((e.clientY-r.top)/r.height*100).toFixed(1)+'%');
  });
});

/* ── TYPEWRITER ── */
const typed = document.getElementById('typed-text');
const text  =  json_encode($titre) 
let i = 0;
function typeChar(){
  if(i < text.length){ typed.textContent += text[i++]; setTimeout(typeChar, 42); }
}
setTimeout(typeChar, 1000);
