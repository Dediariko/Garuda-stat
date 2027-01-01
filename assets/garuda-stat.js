const menu=document.getElementById('menu'),burger=document.getElementById('burger');
if(burger&&menu){burger.onclick=()=>{const open=menu.classList.toggle('open');burger.setAttribute('aria-expanded',open)};}
// Header sticky: kelas .scrolled sesudah halaman digeser (CSS di style.css).
(()=>{const header=document.querySelector('.top, .wp-site-blocks > header.wp-block-template-part, header.wp-block-template-part');
if(!header)return;
const syncHeader=()=>header.classList.toggle('scrolled',window.scrollY>8);
addEventListener('scroll',syncHeader,{passive:true});
syncHeader();})();
document.querySelectorAll('.ink').forEach(c=>{
const x=c.getContext('2d');let W,H;const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
const palette=['255,212,0','244,114,182','34,211,238'];
const blobs=[
 {c:palette[0],r:.42,sx:.30,sy:.32,ax:.16,ay:.10,sp:.00016,ph:0},
 {c:palette[1],r:.36,sx:.72,sy:.24,ax:.14,ay:.12,sp:.00013,ph:2.1},
 {c:palette[2],r:.40,sx:.58,sy:.78,ax:.18,ay:.09,sp:.00011,ph:4.2},
 {c:palette[0],r:.30,sx:.18,sy:.82,ax:.12,ay:.10,sp:.00009,ph:1.3}];
let stir=[],rings=[],energy=0,phase=Math.random()*100000,last=null,ci=0,px=-999,py=-999,touchColor=palette[1];
// Angka samar melayang sangat pelan di latar hero; gelap tetap dominan
const numTexts=['1.2B','240M','3B','100M+','73%','51%','2.33B','3.07B','44%','5.9B','116M','126M','2026','01','02','03','12×','8%'];
const nums=numTexts.map((t,i)=>({t,x:(i*0.618)%1,y:(i*0.381+0.07)%1,s:15+(i%5)*7,sp:0.004+(i%4)*0.0016,ph:i*1.7,a:0.05+(i%3)*0.018,c:i%6===0?'45,212,191':(i%6===3?'255,212,0':'148,184,220')}));
let nodes=[],pulses=[];
function retarget(q,init){if(nodes.length<2)return;q.a=(Math.random()*nodes.length)|0;let best=-1,bd=1e12;
nodes.forEach((m,j)=>{if(j===q.a)return;const dx=m.x-nodes[q.a].x,dy=m.y-nodes[q.a].y,d=dx*dx+dy*dy;
if(d<bd&&d>3600){bd=d;best=j}});q.b=best<0?(q.a+1)%nodes.length:best;if(!init)q.t=0}
function seedNodes(){if(!W||!H)return;const n=Math.max(24,Math.min(64,Math.round(W*H/28000)));
nodes=Array.from({length:n},(_,i)=>({x:Math.random()*W,y:Math.random()*H,vx:(Math.random()-.5)*.16,vy:(Math.random()-.5)*.16,r:1+Math.random()*1.7,c:['255,212,0','34,211,238','244,114,182'][i%3],ph:Math.random()*6.28}));
pulses=Array.from({length:Math.max(5,Math.round(n/5))},()=>({a:0,b:1,t:Math.random(),s:.0012+Math.random()*.0018,c:['255,212,0','34,211,238','244,114,182'][(Math.random()*3)|0]}));
pulses.forEach(q=>retarget(q,true))}
function rs(){W=c.width=c.offsetWidth;H=c.height=c.offsetHeight;seedNodes()}
rs();addEventListener('resize',rs);
const hero=c.parentElement;hero.style.touchAction='pan-y';
function touch(e,burst){if(reduced)return;const r=c.getBoundingClientRect(),tx=e.clientX-r.left,ty=e.clientY-r.top;
let dist=last?Math.hypot(tx-last.x,ty-last.y):40;last={x:tx,y:ty};px=tx;py=ty;
if(burst)touchColor=palette[ci++%palette.length];
energy=Math.min(1,energy+(burst?.26:.04)+Math.min(dist,90)/1400);
const n=burst?10:2;
for(let i=0;i<n;i++){const a=Math.random()*6.283,off=burst?Math.random()*46:Math.random()*16;
stir.push({x:tx+Math.cos(a)*off,y:ty+Math.sin(a)*off,
vx:Math.cos(a)*(burst?1.4:.35)*(0.4+Math.random()),vy:Math.sin(a)*(burst?1.4:.35)*(0.4+Math.random())-.15,
r:(burst?26:18)+Math.random()*32,grow:1.4+Math.random()*1.2,a:.09+Math.random()*.07,c:touchColor})}
if(burst)rings.push({x:tx,y:ty,r:12,a:.32,c:touchColor});
if(stir.length>72)stir.splice(0,stir.length-72)}
hero.addEventListener('pointermove',e=>touch(e,false));
hero.addEventListener('pointerdown',e=>touch(e,true));
hero.addEventListener('pointerleave',()=>{last=null});
let prev=performance.now();
function draw(now){const dt=Math.min(now-prev,50);prev=now;
energy*=Math.pow(.994,dt/16.7);if(energy<.001)energy=0;
phase+=dt*(1+energy*3.2);
x.clearRect(0,0,W,H);x.globalCompositeOperation='source-over';
const core=.045+energy*.055,mid=.014+energy*.024;
blobs.forEach(b=>{const bx=(b.sx+Math.sin(phase*b.sp+b.ph)*b.ax)*W,by=(b.sy+Math.cos(phase*b.sp*1.3+b.ph)*b.ay)*H,R=b.r*Math.max(W,H)*(1+energy*.28);
const g=x.createRadialGradient(bx,by,0,bx,by,R);
g.addColorStop(0,'rgba('+b.c+','+core+')');g.addColorStop(.5,'rgba('+b.c+','+mid+')');g.addColorStop(1,'rgba('+b.c+',0)');
x.fillStyle=g;x.beginPath();x.arc(bx,by,R,0,7);x.fill()});
if(energy>.02&&px>-100){const R=130+energy*190,g=x.createRadialGradient(px,py,0,px,py,R);
g.addColorStop(0,'rgba('+touchColor+','+(.15*energy)+')');
g.addColorStop(.45,'rgba('+touchColor+','+(.07*energy)+')');
g.addColorStop(1,'rgba('+touchColor+',0)');
x.fillStyle=g;x.beginPath();x.arc(px,py,R,0,7);x.fill()}
stir=stir.filter(p=>p.a>.006);
stir.forEach(p=>{p.x+=p.vx;p.y+=p.vy;p.vx*=.985;p.vy*=.985;p.r+=p.grow;p.a*=.968;
const g=x.createRadialGradient(p.x,p.y,0,p.x,p.y,p.r);
g.addColorStop(0,'rgba('+p.c+','+p.a+')');
g.addColorStop(.28,'rgba('+p.c+','+(p.a*.72)+')');
g.addColorStop(1,'rgba('+p.c+',0)');
x.fillStyle=g;x.beginPath();x.arc(p.x,p.y,p.r,0,7);x.fill()});
rings=rings.filter(p=>p.a>.01);
rings.forEach(p=>{p.r+=5.2;p.a*=.94;x.strokeStyle='rgba('+p.c+','+p.a+')';x.lineWidth=2.5;
x.beginPath();x.arc(p.x,p.y,p.r,0,7);x.stroke()});
x.globalCompositeOperation='source-over';
const v=x.createRadialGradient(W/2,H/2,Math.min(W,H)*.25,W/2,H/2,Math.max(W,H)*.78);
v.addColorStop(0,'rgba(7,17,31,.34)');v.addColorStop(.55,'rgba(7,17,31,.52)');v.addColorStop(1,'rgba(7,17,31,'+(.86-energy*.05)+')');
x.fillStyle=v;x.fillRect(0,0,W,H);
if((!nodes.length||nodes[0].x>W+40)&&W&&H)seedNodes();
const LINK=Math.min(175,W*.42);
if(!reduced)nodes.forEach(m=>{m.x+=m.vx;m.y+=m.vy;
if(m.x<-20)m.x=W+20;if(m.x>W+20)m.x=-20;if(m.y<-20)m.y=H+20;if(m.y>H+20)m.y=-20;
const dx=m.x-px,dy=m.y-py,d2=dx*dx+dy*dy;
if(d2<22000&&d2>1){const d=Math.sqrt(d2),f=(148-d)/148*.28;m.x+=dx/d*f;m.y+=dy/d*f}});
x.lineWidth=1;
for(let i=0;i<nodes.length;i++)for(let j=i+1;j<nodes.length;j++){
const a=nodes[i],b=nodes[j],d=Math.hypot(a.x-b.x,a.y-b.y);
if(d<LINK){x.strokeStyle='rgba(148,197,220,'+(0.11*(1-d/LINK)).toFixed(3)+')';
x.beginPath();x.moveTo(a.x,a.y);x.lineTo(b.x,b.y);x.stroke()}}
pulses.forEach(q=>{if(!reduced)q.t+=q.s;if(q.t>=1)retarget(q);
const a=nodes[q.a],b=nodes[q.b];if(!a||!b)return;
const qx=a.x+(b.x-a.x)*q.t,qy=a.y+(b.y-a.y)*q.t;
const g=x.createRadialGradient(qx,qy,0,qx,qy,7);
g.addColorStop(0,'rgba('+q.c+',.42)');g.addColorStop(1,'rgba('+q.c+',0)');
x.fillStyle=g;x.beginPath();x.arc(qx,qy,7,0,7);x.fill();
x.fillStyle='rgba('+q.c+',.9)';x.beginPath();x.arc(qx,qy,1.6,0,7);x.fill()});
nodes.forEach(m=>{const tw=.55+.45*Math.sin(now/1400+m.ph);
x.fillStyle='rgba('+m.c+','+(0.42*tw+energy*.12).toFixed(3)+')';
x.beginPath();x.arc(m.x,m.y,m.r,0,7);x.fill()});
// angka samar: naik sangat pelan, bergeser halus, memudar di tepi
x.textAlign='center';x.textBaseline='middle';
nums.forEach(n=>{if(!reduced){n.y-=n.sp*dt/1000;if(n.y<-0.06){n.y=1.06;n.x=Math.random()}}
const nx=(n.x+Math.sin(phase*0.00008+n.ph)*0.012)*W,ny=n.y*H;
const edge=Math.min(1,Math.min(ny,H-ny)/90+0.25);
x.font='300 '+n.s+'px Inter,system-ui,sans-serif';
x.fillStyle='rgba('+n.c+','+(n.a*Math.max(0,edge))+')';
x.fillText(n.t,nx,ny)});
if(!reduced)requestAnimationFrame(draw)}
requestAnimationFrame(draw)});
/* Angka homepage [data-count=""]: hitung naik cepat ±900ms total (ease-out),
   bukan per angka — target berapa pun selesai dalam durasi yang sama. */
(()=>{const countEls=[...document.querySelectorAll('[data-count=""]')];if(!countEls.length)return;
const targets=countEls.map(e=>parseInt(e.textContent,10)||0);
if(matchMedia('(prefers-reduced-motion: reduce)').matches){countEls.forEach((e,i)=>e.textContent=targets[i]);return}
const dur=900,t0=performance.now();
const step=t=>{const p=Math.max(0,Math.min(1,(t-t0)/dur)),e=1-Math.pow(1-p,3);
countEls.forEach((el,i)=>el.textContent=p<1?Math.round(targets[i]*e):targets[i]);
if(p<1)requestAnimationFrame(step)};
requestAnimationFrame(step);})();

/* Pilar + statistik EN: count-up hero/angka, bar tabel, explorer, checklist.
   Data dibaca dari markup semantik (data-attribute), bukan skrip per halaman. */
(function(){
const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
function countUp(el,target,dec,suffix){
  suffix=suffix||'';const sep=el.dataset.decimalSep||'.';const fmt=v=>v.toFixed(dec).replace('.',sep);
  if(reduced){el.textContent=fmt(target)+suffix;return}
  const t0=performance.now(),dur=1800;
  (function step(t){const p=Math.min(1,(t-t0)/dur),e=1-Math.pow(1-p,3);
    el.textContent=fmt(target*e)+suffix;
    if(p<1)requestAnimationFrame(step)})(t0);
}
document.querySelectorAll('[data-countup]').forEach(el=>countUp(el,parseFloat(el.dataset.countup),parseInt(el.dataset.decimals||'0',10)));
const io=new IntersectionObserver(es=>es.forEach(e=>{
  if(!e.isIntersecting)return;io.unobserve(e.target);
  e.target.querySelectorAll('[data-count]:not([data-count=""])').forEach(el=>countUp(el,parseFloat(el.dataset.count),0,el.dataset.suffix||''));
  e.target.querySelectorAll('.bar i[data-w]').forEach(i=>i.style.width=i.dataset.w+'%');
}),{threshold:.12});
document.querySelectorAll('.sec,.panel').forEach(el=>io.observe(el));
setTimeout(()=>document.querySelectorAll('.bar i[data-w]').forEach(i=>{if(i.getBoundingClientRect().top<innerHeight)i.style.width=i.dataset.w+'%'}),2500);

/* Explorer cluster: mode + titik dari .exmode span data-* */
document.querySelectorAll('[data-explorer]').forEach(root=>{
  const val=root.querySelector('[data-ex-val]'),chg=root.querySelector('[data-ex-chg]'),
        sub=root.querySelector('[data-ex-sub]'),chart=root.querySelector('[data-ex-chart]'),
        range=root.querySelector('[data-ex-range]');
  let mode=root.querySelector('.extab.on')?.dataset.mode;
  const points=()=>[...root.querySelectorAll('.exmode[data-mode="'+mode+'"] span')];
  function draw(){
    const pts=points(),max=Math.max(...pts.map(p=>+p.dataset.value))*1.12;
    const W=960,H=340,P=46,iw=W-P*2,ih=H-P*2;
    const xy=pts.map((p,i)=>[P+iw*(pts.length===1?0:i/(pts.length-1)),P+ih*(1-(+p.dataset.value)/max)]);
    const line=xy.map((p,i)=>(i?'L':'M')+p[0].toFixed(1)+' '+p[1].toFixed(1)).join(' ');
    const area=line+' L'+xy[xy.length-1][0]+' '+(H-P)+' L'+xy[0][0]+' '+(H-P)+' Z';
    const suf=(pts[pts.length-1].dataset.display.match(/[^0-9.,\s]+$/)||[''])[0];
    const fmtTick=v=>{const n=v>=100?Math.round(v):Math.round(v*10)/10;return String(n).replace('.',',')+suf};
    const ticks=[0,.5,1].map(f=>{const v=max/1.12*f,y=P+ih*(1-v/max);return '<line x1="'+P+'" x2="'+(W-P)+'" y1="'+y+'" y2="'+y+'" stroke="rgba(148,184,220,.16)"/><text x="'+(P-8)+'" y="'+(y+5)+'" fill="#9fb0bc" font-size="14" text-anchor="end">'+fmtTick(v)+'</text>'}).join('');
    chart.innerHTML=ticks+'<path d="'+area+'" fill="rgba(244,129,32,.13)"/><path d="'+line+'" fill="none" stroke="#f48120" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>'+
      xy.map((p,i)=>'<circle cx="'+p[0]+'" cy="'+p[1]+'" r="7" fill="#0a1626" stroke="#f48120" stroke-width="3" data-i="'+i+'" style="cursor:pointer"><title>'+pts[i].dataset.label+': '+pts[i].dataset.display+'</title></circle><text x="'+p[0]+'" y="'+(H-12)+'" fill="#9fb0bc" font-size="15" text-anchor="middle">'+pts[i].dataset.label+'</text>').join('');
    chart.querySelectorAll('circle').forEach(c=>{const go=()=>setIdx(+c.dataset.i);c.addEventListener('click',go);c.addEventListener('mouseenter',go)});
    range.max=pts.length-1;setIdx(pts.length-1);
  }
  function setIdx(i){
    const pts=points(),p=pts[i];if(!p)return;
    range.value=i;
    chart.querySelectorAll('circle').forEach((c,j)=>c.setAttribute('fill',j===i?'#f48120':'#0a1626'));
    val.textContent=p.dataset.display;chg.textContent=p.dataset.chg;sub.textContent=p.dataset.sub;
  }
  range.addEventListener('input',e=>setIdx(+e.target.value));
  root.querySelectorAll('.extab').forEach(b=>b.addEventListener('click',()=>{
    root.querySelectorAll('.extab').forEach(x=>x.classList.remove('on'));b.classList.add('on');mode=b.dataset.mode;draw();
  }));
  draw();
});

/* Explorer pilar: data dari baris tabel [data-pilar-table] */
document.querySelectorAll('[data-pilar-explorer]').forEach(root=>{
  const table=document.querySelector('.entry-content table');
  const cellsAll=[...root.querySelectorAll('[data-ex-cells] .metric')];
  const rows=cellsAll;
  const val=root.querySelector('[data-ex-val]'),chg=root.querySelector('[data-ex-chg]'),
        label=root.querySelector('[data-ex-label]'),sub=root.querySelector('[data-ex-sub]'),
        chart=root.querySelector('[data-ex-chart]'),tip=root.querySelector('[data-ex-tip]'),
        cells=cellsAll;
  let sel=1,order=[...rows];
  const fmtChange=v=>(v>=0?'+':'')+v.toFixed(2)+'%';
  function pick(rank){
    sel=rank;
    const r=rows.find(x=>+x.dataset.rank===rank);if(!r)return;
    const d=r.dataset,visits=parseFloat(d.visits),change=parseFloat(d.change);
    val.textContent=visits.toFixed(1)+'B';
    chg.textContent=fmtChange(change)+' year change';
    chg.className='chg '+(change>=0?'up':'down');
    label.textContent='#'+d.rank+' '+d.name+' · '+d.domain+' · November 2026';
    sub.textContent=d.cat+' · estimated web visits in one month · Similarweb';
    tip.innerHTML='<p><b>#'+d.rank+' '+d.name+' — '+visits.toFixed(1)+'B visits/month</b> ('+fmtChange(change)+' year change)</p><p><b>Why people return:</b> '+d.why+'</p><p><b>Where the money comes from:</b> '+d.money+'</p><p><b>Lesson:</b> '+d.lesson+'</p>'+(d.statUrl?'<p><a class="gstat-numlink" href="'+d.statUrl+'">Open the '+d.statName+' page ↗</a></p>':'');
    const vl=root.querySelector('[data-ex-vallink]');if(vl&&d.statUrl){vl.href=d.statUrl;vl.setAttribute('aria-label',d.statName+': '+visits.toFixed(1)+'B monthly visits');}
    rows.forEach(x=>x.classList.toggle('sel',+x.dataset.rank===rank));
    if(table)table.querySelectorAll('tbody tr').forEach(x=>x.classList.toggle('sel',x.cells[0]&&x.cells[0].textContent.trim()===String(rank)));
    cells.forEach(x=>x.classList.toggle('sel',+x.dataset.rank===rank));
    chart.querySelectorAll('.pt').forEach(x=>{
      const on=+x.dataset.rank===rank;x.classList.toggle('sel',on);
      x.querySelector('.dot').setAttribute('r',on?8:5.5);
    });
  }
  function render(){
    const W=1000,H=400,L=76,R=34,T=34,B=92,iw=W-L-R,ih=H-T-B;
    const X=i=>L+iw*i/(order.length-1),Y=v=>T+ih*(1-Math.sqrt(v/86));
    const pts=order.map((r,i)=>[X(i),Y(parseFloat(r.dataset.visits))]);
    const line=pts.map((p,i)=>(i?'L':'M')+p[0].toFixed(1)+' '+p[1].toFixed(1)).join(' ');
    const area=line+' L'+pts[pts.length-1][0].toFixed(1)+' '+(T+ih)+' L'+pts[0][0].toFixed(1)+' '+(T+ih)+' Z';
    const ticks=[86,40,20,10,0].map(v=>'<line class="gridline" x1="'+L+'" x2="'+(W-R)+'" y1="'+Y(v)+'" y2="'+Y(v)+'"/><text class="axlab" x="0" y="'+(Y(v)+8)+'">'+v+'B</text>').join('');
    const points=order.map((r,i)=>'<g class="pt" data-rank="'+r.dataset.rank+'" style="cursor:pointer"><circle cx="'+pts[i][0]+'" cy="'+pts[i][1]+'" r="34" fill="transparent"/><circle class="dot" cx="'+pts[i][0]+'" cy="'+pts[i][1]+'" r="5.5" fill="#0a1626" stroke="#f48120" stroke-width="3"/><text class="axlab" transform="rotate(-28 '+pts[i][0]+' '+(H-24)+')" x="'+pts[i][0]+'" y="'+(H-24)+'">'+r.dataset.name+'</text><text class="axlab" x="'+pts[i][0]+'" y="'+(H-18)+'">#'+r.dataset.rank+'</text></g>').join('');
    chart.innerHTML=ticks+'<path d="'+area+'" fill="rgba(244,129,32,.14)"/><path d="'+line+'" fill="none" stroke="#f48120" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>'+points;
    chart.querySelectorAll('.pt').forEach(g=>{const go=()=>pick(+g.dataset.rank);g.addEventListener('click',go);g.addEventListener('mouseenter',go)});
    if(table){const tbody=table.querySelector('tbody');
    const trs=[...tbody.querySelectorAll('tr')];
    order.forEach(r=>{const tr=trs.find(x=>x.cells[0]&&x.cells[0].textContent.trim()===r.dataset.rank);if(tr)tbody.appendChild(tr)});}
    const cellWrap=root.querySelector('[data-ex-cells]');
    order.forEach(r=>{const c=cells.find(x=>+x.dataset.rank===+r.dataset.rank);if(c)cellWrap.appendChild(c)});
    pick(sel);
  }
  rows.forEach(r=>{const go=()=>pick(+r.dataset.rank);r.addEventListener('click',go);r.addEventListener('mouseenter',go)});
  cells.forEach(c=>{const go=()=>pick(+c.dataset.rank);c.addEventListener('click',go);c.addEventListener('mouseenter',go)});
  root.querySelectorAll('[data-sort]').forEach(b=>b.addEventListener('click',()=>{
    root.querySelectorAll('[data-sort]').forEach(x=>x.classList.remove('on'));b.classList.add('on');
    const k=b.dataset.sort;
    order=[...rows].sort((a,b2)=>k==='visits'?b2.dataset.visits-a.dataset.visits:k==='growth'?b2.dataset.change-a.dataset.change:a.dataset.rank-b2.dataset.rank);
    render();
  }));
  render();
});

/* Checklist pilar */
document.querySelectorAll('[data-checklist]').forEach(list=>{
  const bar=document.querySelector('[data-checkbar]'),score=document.querySelector('[data-checkscore]');
  const boxes=[...list.querySelectorAll('input[type=checkbox]')];
  function update(){
    const n=boxes.filter(b=>b.checked).length;
    if(bar)bar.style.width=(n/boxes.length*100)+'%';
    if(score)score.textContent=n?n+' of '+boxes.length+'. '+(n>=5?'That is habit territory. Protect it.':n>=3?'A habit is forming. Make the return reason louder.':'Start with one return reason. Traffic follows habit.'):'';
  }
  boxes.forEach(b=>b.addEventListener('change',update));
  const copy=document.querySelector('[data-copy-audit]');
  if(copy)copy.addEventListener('click',()=>{
    const done=[...list.querySelectorAll('label')].map(l=>(l.querySelector('input').checked?'[x] ':'[ ] ')+l.textContent.trim()).join('\n');
    if(navigator.clipboard)navigator.clipboard.writeText('Website Habit Audit — Garuda /stat\n'+done);
    copy.textContent='Copied';setTimeout(()=>copy.textContent='Copy my audit',1600);
  });
});

/* Tombol kutip angka: salin kutipan siap tempel, fallback textarea */
document.querySelectorAll('[data-gstat-cite]').forEach(btn=>{
  btn.addEventListener('click',async()=>{
    const text=btn.dataset.gstatCite;
    let ok=false;
    try{await navigator.clipboard.writeText(text);ok=true;}catch(e){
      const ta=document.createElement('textarea');
      ta.value=text;ta.setAttribute('readonly','');
      ta.style.position='fixed';ta.style.opacity='0';
      document.body.appendChild(ta);ta.select();
      try{ok=document.execCommand('copy');}catch(_){}
      ta.remove();
    }
    if(ok){
      const old=btn.textContent;
      btn.textContent=btn.dataset.copiedLabel||'Copied';
      setTimeout(()=>btn.textContent=old,1600);
    }
  });
});
})();

/* Ikon kendali + sematkan: Info/Perbesar/Menu di penjelajah data dan
   tabel angka kunci. Markup dirender server; JS hanya perilaku. */
(function(){
const allTools=[...document.querySelectorAll('[data-gstat-tools]')];
if(!allTools.length)return;
async function copyText(text){
  try{await navigator.clipboard.writeText(text);return true}catch(e){
    const ta=document.createElement('textarea');
    ta.value=text;ta.setAttribute('readonly','');
    ta.style.position='fixed';ta.style.opacity='0';
    document.body.appendChild(ta);ta.select();
    let ok=false;try{ok=document.execCommand('copy')}catch(_){}
    ta.remove();return ok;
  }
}
function toast(tools,text){
  const el=tools.querySelector('.gstat-toast');if(!el)return;
  el.textContent=text;el.classList.add('on');
  clearTimeout(el._t);el._t=setTimeout(()=>el.classList.remove('on'),1800);
}
function closePops(except){
  allTools.forEach(t=>{
    t.querySelectorAll('[data-gstat-pop]').forEach(p=>{if(p!==except)p.hidden=true});
    t.querySelectorAll('[data-gstat-btn]').forEach(b=>{
      if(b.hasAttribute('aria-expanded'))b.setAttribute('aria-expanded','false')});
  });
}
function targetFor(tools){
  if(tools.dataset.kind==='editions')return tools.closest('.gstat-ed-chart-wrap');
  if(tools.dataset.kind==='hero')return tools.closest('.gstat-hero-tools');
  if(tools.dataset.kind==='explorer')return tools.closest('.panel');
  const wrap=tools.closest('.gstat-table-tools');
  return wrap?wrap.nextElementSibling:null;
}
const csvCell=v=>{v=String(v??'').replace(/\s+/g,' ').trim();
  return /[",\n]/.test(v)?'"'+v.replace(/"/g,'""')+'"':v};
function buildCsv(tools){
  const target=targetFor(tools);if(!target)return null;
  let rows=[];
  if(tools.dataset.kind==='hero'){
    rows=[['value','suffix','caption'],[target.dataset.heroValue,target.dataset.heroSuffix,target.dataset.heroCaption]];
  }else if(tools.dataset.kind==='editions'){
    rows=[['year','metric','value','display']];
    target.querySelectorAll('.gstat-ed-bar-row').forEach(r=>{
      rows.push([r.dataset.year,r.dataset.metric,r.dataset.value,r.dataset.display]);
    });
  }else if(tools.dataset.kind==='table'){
    const table=target.tagName==='TABLE'?target:target.querySelector('table');
    if(!table)return null;
    rows=[...table.querySelectorAll('tr')].map(tr=>
      [...tr.querySelectorAll('th,td')].map(td=>td.innerText.replace(/\n+/g,' · ')));
  }else if(target.hasAttribute('data-pilar-explorer')){
    rows=[['rank','name','domain','visits_billion','year_change_pct','category']];
    target.querySelectorAll('[data-ex-cells] .metric').forEach(m=>{
      const d=m.dataset;
      rows.push([d.rank,d.name,d.domain,d.visits,d.change,d.cat]);
    });
  }else{
    const labels={};
    target.querySelectorAll('.extab').forEach(b=>labels[b.dataset.mode]=b.textContent.trim());
    rows=[['series','label','value','display','change','note']];
    target.querySelectorAll('.exmode').forEach(mode=>{
      mode.querySelectorAll('span').forEach(p=>{
        const d=p.dataset;
        rows.push([labels[mode.dataset.mode]||mode.dataset.mode,d.label,d.value,d.display,d.chg,d.sub]);
      });
    });
  }
  return '\ufeff'+rows.map(r=>r.map(csvCell).join(',')).join('\r\n');
}
function downloadCsv(tools){
  const csv=buildCsv(tools);if(!csv)return;
  const name=(tools.dataset.slug||'garuda-stat')+'-'+tools.dataset.kind+'.csv';
  const a=document.createElement('a');
  a.href=URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'}));
  a.download=name;document.body.appendChild(a);a.click();a.remove();
  setTimeout(()=>URL.revokeObjectURL(a.href),4000);
  toast(tools,name);
}
/* Modal semat: pratinjau langsung seperti di situs penyemat, pilihan
   lebar/tinggi/tema, kode iframe ringan, salin satu klik. */
let modal=null,modalTools=null,embedState={width:'responsive',height:620,theme:'auto'};
function embedLabels(){try{return JSON.parse(modalTools.dataset.embedLabels||'{}')}catch(e){return{}}}
function embedSrc(){
  const data=modalTools.querySelector('.gstat-embed-data');
  const url=new URL(data.dataset.embedSrc,location.href);
  url.searchParams.set('gstat_theme',embedState.theme);
  return url.toString();
}
function embedCode(){
  const max=embedState.width==='compact'?'420px':embedState.width==='wide'?'720px':'100%';
  const margin=embedState.width==='responsive'?'':'margin:0 auto;';
  const esc=s=>String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  /* data-no-lazy="1": tanpa itu LiteSpeed situs penyemat mengosongkan src.
     Kredit di luar iframe hanya halaman pilot (data-embed-credit dari PHP),
     sama persis dengan gstat_embed_credit_html() di functions.php. */
  let code='<iframe src="'+embedSrc()+'" data-no-lazy="1" data-gstat-embed="1" width="100%" height="'+embedState.height+'" style="display:block;border:0;width:100%;max-width:'+max+';height:'+embedState.height+'px;'+margin+'" title="'+esc(modalTools.dataset.title)+'" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>'
    +'<script>(function(){if(window.__gstatEmbedResize)return;window.__gstatEmbedResize=1;window.addEventListener("message",function(e){if(!e.data||!e.data.gstatEmbedHeight)return;document.querySelectorAll("iframe[data-gstat-embed]").forEach(function(f){if(f.contentWindow===e.source){f.style.height=e.data.gstatEmbedHeight+"px";f.height=e.data.gstatEmbedHeight;}});});})();<\/script>';
  if(modalTools.dataset.embedCredit==='1'){
    code+='<p style="margin:6px 0 0;font:12px/1.5 -apple-system,\'Segoe UI\',Roboto,sans-serif;color:#5b6b7a">Data: <a href="'+esc(modalTools.dataset.url)+'" style="color:#0e7490;text-decoration:underline">'+esc(modalTools.dataset.title)+'</a> by <a href="'+esc(new URL('/',modalTools.dataset.url).href)+'" style="color:#0e7490;text-decoration:underline">GARUDA /stat</a></p>';
  }
  return code;
}
function syncEmbedModal(){
  if(!modal||modal.hidden||!modalTools)return;
  const L=embedLabels(),frame=modal.querySelector('iframe'),shell=modal.querySelector('.gstat-embed-shell');
  const src=embedSrc();
  if(frame.getAttribute('src')!==src)frame.src=src;
  frame.title=modalTools.dataset.title;
  frame.style.height=embedState.height+'px';
  shell.dataset.width=embedState.width;
  shell.dataset.theme=embedState.theme;
  shell.style.maxWidth=embedState.width==='compact'?'420px':embedState.width==='wide'?'720px':'100%';
  modal.querySelector('textarea').value=embedCode();
  modal.querySelectorAll('[data-embed-opt]').forEach(btn=>{
    const on=String(embedState[btn.dataset.embedOpt])===btn.dataset.embedValue;
    btn.classList.toggle('on',on);btn.setAttribute('aria-pressed',String(on));
  });
  const copy=modal.querySelector('.gstat-copy-embed');
  copy.textContent=modalTools.dataset.copyEmbed;
  copy.classList.remove('copied');
}
function optionGroup(label,key,options){
  return '<div class="gstat-embed-optgroup"><span>'+label+'</span><div class="gstat-embed-options">'
    +options.map(o=>'<button type="button" data-embed-opt="'+key+'" data-embed-value="'+o[0]+'" aria-pressed="false">'+o[1]+'</button>').join('')
    +'</div></div>';
}
function buildModal(){
  modal=document.createElement('div');
  modal.className='gstat-modal';modal.hidden=true;
  modal.setAttribute('role','dialog');modal.setAttribute('aria-modal','true');
  document.body.appendChild(modal);
  modal.addEventListener('click',e=>{
    if(e.target===modal){closeModal();return}
    const opt=e.target.closest('[data-embed-opt]');
    if(opt){
      const key=opt.dataset.embedOpt;
      embedState[key]=key==='height'?parseInt(opt.dataset.embedValue,10):opt.dataset.embedValue;
      syncEmbedModal();
    }
  });
}
function openModal(tools){
  if(!modal)buildModal();
  modalTools=tools;
  const data=tools.querySelector('.gstat-embed-data'),L=embedLabels();
  embedState={width:'responsive',height:parseInt(data.dataset.embedHeight,10)||620,theme:'auto'};
  modal.innerHTML='<div class="gstat-modal-card">'
    +'<div class="gstat-modal-head"><div><span class="gstat-modal-kind"></span><h3></h3><p class="gstat-modal-sub"></p></div>'
    +'<button type="button" class="gstat-close" data-gstat-close></button></div>'
    +'<div class="gstat-embed-controls">'
    +optionGroup(L.width,'width',[['responsive',L.responsive],['compact',L.compact+' · 420px'],['wide',L.wide+' · 720px']])
    +optionGroup(L.height,'height',[['800',L.compact+' · 800px'],['980',L.standard+' · 980px'],['1080',L.tall+' · 1080px']])
    +optionGroup(L.theme,'theme',[['auto',L.auto],['dark',L.dark],['light',L.light]])
    +'</div>'
    +'<div class="gstat-embed-preview-label"></div>'
    +'<div class="gstat-embed-shell"><div class="gstat-embed-browser"><span></span><span></span><span></span><em></em></div>'
    +'<div class="gstat-embed-prev"><iframe loading="lazy"></iframe></div></div>'
    +'<textarea readonly rows="3" wrap="soft"></textarea>'
    +'<button type="button" class="gstat-copy-embed"></button>'
    +'<p class="gstat-embed-note"></p></div>';
  modal.querySelector('.gstat-modal-kind').textContent=L.kind;
  modal.querySelector('h3').textContent=L.title;
  modal.querySelector('.gstat-modal-sub').textContent=L.subtitle;
  modal.setAttribute('aria-label',L.title);
  modal.querySelector('[data-gstat-close]').textContent=tools.dataset.close+' ✕';
  modal.querySelector('[data-gstat-close]').addEventListener('click',closeModal);
  modal.querySelector('.gstat-embed-preview-label').textContent=L.preview;
  modal.querySelector('.gstat-embed-browser em').textContent=L.site;
  modal.querySelector('.gstat-embed-note').textContent=L.note;
  modal.querySelector('textarea').setAttribute('aria-label',tools.dataset.copyEmbed);
  modal.querySelector('.gstat-copy-embed').addEventListener('click',async e=>{
    const btn=e.currentTarget,ta=modal.querySelector('textarea');
    ta.select();
    if(await copyText(ta.value)){
      btn.textContent='✓ '+tools.dataset.copied;
      btn.classList.add('copied');
      setTimeout(()=>{btn.textContent=tools.dataset.copyEmbed;btn.classList.remove('copied')},2200);
    }
  });
  modal.hidden=false;document.body.classList.add('gstat-lock');
  syncEmbedModal();
  modal.querySelector('[data-gstat-close]').focus();
}
function closeModal(){
  if(!modal||modal.hidden)return;
  modal.hidden=true;
  if(!full||full.hidden)document.body.classList.remove('gstat-lock');
}
/* Perbesar: blok dipindah ke overlay layar penuh, tombol tutup jelas */
let full=null,fullState=null,fsActive=false,closingFull=false;
function buildFull(){
  full=document.createElement('div');
  full.className='gstat-full';full.hidden=true;
  full.setAttribute('role','dialog');full.setAttribute('aria-modal','true');
  full.innerHTML='<div class="gstat-full-bar"><strong></strong>'
    +'<button type="button" class="gstat-close" data-gstat-close></button></div>'
    +'<div class="gstat-full-body"></div>';
  document.body.appendChild(full);
  full.querySelector('[data-gstat-close]').addEventListener('click',closeFull);
  document.addEventListener('fullscreenchange',()=>{
    if(document.fullscreenElement===full)fsActive=true;
    else if(fsActive){fsActive=false;if(!closingFull)closeFull()}
  });
}
function openFull(tools,btn){
  const target=targetFor(tools);if(!target)return;
  if(!full)buildFull();
  const placeholder=document.createElement('div');
  placeholder.style.minHeight=target.offsetHeight+'px';
  target.parentNode.insertBefore(placeholder,target);
  full.querySelector('strong').textContent=tools.dataset.title;
  full.setAttribute('aria-label',tools.dataset.title);
  full.querySelector('[data-gstat-close]').textContent=tools.dataset.close+' ✕';
  full.querySelector('.gstat-full-body').appendChild(target);
  full.hidden=false;full.scrollTop=0;
  document.body.classList.add('gstat-lock');
  fullState={tools,target,placeholder,btn};
  full.querySelector('[data-gstat-close]').focus();
  if(full.requestFullscreen)full.requestFullscreen().catch(()=>{});
}
function closeFull(){
  if(!fullState)return;
  closingFull=true;
  const{target,placeholder,btn}=fullState;fullState=null;
  placeholder.parentNode.insertBefore(target,placeholder);
  placeholder.remove();
  full.hidden=true;
  if(!modal||modal.hidden)document.body.classList.remove('gstat-lock');
  if(document.fullscreenElement===full&&document.exitFullscreen)
    document.exitFullscreen().catch(()=>{});
  if(btn)btn.focus();
  setTimeout(()=>closingFull=false,300);
}
allTools.forEach(tools=>{
  tools.addEventListener('click',async e=>{
    const btn=e.target.closest('[data-gstat-btn]');
    const act=e.target.closest('[data-gstat-act]');
    if(btn){
      const kind=btn.dataset.gstatBtn;
      if(kind==='expand'){
        closePops();
        if(fullState&&fullState.tools===tools)closeFull();
        else openFull(tools,btn);
        return;
      }
      const pop=tools.querySelector('[data-gstat-pop="'+kind+'"]');
      const willOpen=pop.hidden;
      closePops();
      pop.hidden=!willOpen;
      btn.setAttribute('aria-expanded',String(willOpen));
      return;
    }
    if(act){
      const a=act.dataset.gstatAct;
      closePops();
      if(a==='csv')downloadCsv(tools);
      else if(a==='cite'){if(await copyText(tools.dataset.cite))toast(tools,tools.dataset.copied)}
      else if(a==='link'){if(await copyText(tools.dataset.url))toast(tools,tools.dataset.copied)}
      else if(a==='embed')openModal(tools);
    }
  });
});
document.addEventListener('click',e=>{
  if(!e.target.closest('[data-gstat-tools]'))closePops();
});
document.addEventListener('keydown',e=>{
  if(e.key!=='Escape')return;
  if(modal&&!modal.hidden)closeModal();
  else if(fullState)closeFull();
  else closePops();
});
})();

/* Tombol go top (pemilik, 2026-12-23) */
(function(){
  var btn=document.querySelector('[data-gstat-gotop]');
  if(!btn)return;
  var ticking=false;
  function onScroll(){
    btn.classList.toggle('show',window.scrollY>600);
    ticking=false;
  }
  window.addEventListener('scroll',function(){
    if(!ticking){ticking=true;requestAnimationFrame(onScroll);}
  },{passive:true});
  onScroll();
  btn.addEventListener('click',function(){
    var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({top:0,behavior:reduce?'auto':'smooth'});
  });
})();
