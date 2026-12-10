// Canvas helpers used by the dashboard.
// Kept dependency-free for easy frontend handoff.

function ensureRoundRect(ctx){
  if (typeof ctx.roundRect === 'function') return;
  ctx.roundRect = function(x,y,w,h,r){
    const radii = Array.isArray(r) ? r : [r,r,r,r];
    const [r1,r2,r3,r4] = radii.map(v => Math.max(0, Math.min(v, Math.min(w,h)/2)));
    this.beginPath();
    this.moveTo(x + r1, y);
    this.lineTo(x + w - r2, y);
    this.quadraticCurveTo(x + w, y, x + w, y + r2);
    this.lineTo(x + w, y + h - r3);
    this.quadraticCurveTo(x + w, y + h, x + w - r3, y + h);
    this.lineTo(x + r4, y + h);
    this.quadraticCurveTo(x, y + h, x, y + h - r4);
    this.lineTo(x, y + r1);
    this.quadraticCurveTo(x, y, x + r1, y);
    this.closePath();
    return this;
  }
}

export function drawSparkline(canvas, data, color){
  if(!canvas) return;
  const ctx = canvas.getContext('2d');
  ensureRoundRect(ctx);
  const w = canvas.parentElement ? Math.max(120, canvas.parentElement.clientWidth - 36) : 180;
  const h = canvas.height || 36;
  canvas.width = w;
  canvas.height = h;

  const mn = Math.min(...data);
  const mx = Math.max(...data);
  const rng = (mx - mn) || 1;

  const pts = data.map((v,i)=>[
    i*(w/(data.length-1)),
    h-4-((v-mn)/rng)*(h-10)
  ]);

  // fill
  const g = ctx.createLinearGradient(0,0,0,h);
  const gc = color + '22';
  g.addColorStop(0, gc);
  g.addColorStop(1, 'rgba(255,255,255,0)');
  ctx.clearRect(0,0,w,h);
  ctx.beginPath();
  ctx.moveTo(pts[0][0], h);
  pts.forEach(([x,y])=>ctx.lineTo(x,y));
  ctx.lineTo(pts[pts.length-1][0], h);
  ctx.closePath();
  ctx.fillStyle = g;
  ctx.fill();

  // line (smoothed)
  ctx.beginPath();
  ctx.moveTo(pts[0][0], pts[0][1]);
  for(let i=1;i<pts.length;i++){
    const cx = (pts[i-1][0] + pts[i][0]) / 2;
    ctx.bezierCurveTo(cx, pts[i-1][1], cx, pts[i][1], pts[i][0], pts[i][1]);
  }
  ctx.strokeStyle = color;
  ctx.lineWidth = 2;
  ctx.stroke();

  const lp = pts[pts.length-1];
  ctx.beginPath();
  ctx.arc(lp[0], lp[1], 3, 0, Math.PI*2);
  ctx.fillStyle = color;
  ctx.fill();
}

export function drawTopItems(canvas, topItems, borderColor, midColor){
  if(!canvas) return;
  const ctx = canvas.getContext('2d');
  ensureRoundRect(ctx);

  const h = 220;
  const w = Math.max(240, canvas.parentElement ? canvas.parentElement.clientWidth - 40 : 520);
  canvas.width = w;
  canvas.height = h;

  const items = topItems.data;
  const labels = topItems.labels;
  const nGroups = labels.length;
  const nBars = items.length;

  const pL=48, pR=20, pT=14, pB=32;
  const cw=w-pL-pR, ch=h-pT-pB;
  const maxV = Math.max(...items.flatMap(i=>i.data));
  const gridLines = 4;

  ctx.clearRect(0,0,w,h);

  for(let i=0;i<=gridLines;i++){
    const y=pT+ch-(i/gridLines)*ch;
    ctx.strokeStyle=borderColor; ctx.lineWidth=1; ctx.setLineDash([3,4]);
    ctx.beginPath(); ctx.moveTo(pL,y); ctx.lineTo(pL+cw,y); ctx.stroke();
    ctx.setLineDash([]);
    ctx.fillStyle=midColor; ctx.font='11px DM Sans, sans-serif'; ctx.textAlign='right';
    ctx.fillText(String(Math.round((i/gridLines)*maxV)), pL-6, y+4);
  }

  const gW = cw/nGroups;
  const bTotalW = gW*0.8;
  const bW = bTotalW/nBars;
  const gap = 1;

  labels.forEach((lbl,gi)=>{
    const gx = pL + gi*gW;
    ctx.fillStyle=midColor;
    ctx.font='11px DM Sans, sans-serif';
    ctx.textAlign='center';
    ctx.fillText(lbl, gx+gW/2, pT+ch+20);

    const sx = gx + (gW-bTotalW)/2;
    items.forEach((item,bi)=>{
      const v = item.data[gi];
      const bh = Math.max(2,(v/maxV)*ch);
      const bx = sx + bi*(bW+gap);
      const by = pT+ch-bh;
      const grad = ctx.createLinearGradient(0,by,0,by+bh);
      grad.addColorStop(0, item.color + 'EE');
      grad.addColorStop(1, item.color + '55');
      ctx.fillStyle=grad;
      ctx.beginPath();
      ctx.roundRect(bx,by,bW,bh,[2,2,0,0]);
      ctx.fill();
    });
  });
}

export function drawInventory(canvas, series, borderColor, midColor){
  if(!canvas) return;
  const ctx = canvas.getContext('2d');
  ensureRoundRect(ctx);

  const h = 200;
  const w = Math.max(240, canvas.parentElement ? canvas.parentElement.clientWidth - 40 : 520);
  canvas.width = w;
  canvas.height = h;

  const pL=60, pR=14, pT=10, pB=30;
  const cw=w-pL-pR, ch=h-pT-pB;
  const months = ['Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar(26)'];

  const all = series.flatMap(s=>s.data);
  const maxV = Math.max(...all);
  const minV = Math.min(...all);
  const rng = (maxV-minV) || 1;

  ctx.clearRect(0,0,w,h);

  const grid = 4;
  for(let i=0;i<=grid;i++){
    const y=pT+ch-(i/grid)*ch;
    ctx.strokeStyle=borderColor; ctx.lineWidth=1; ctx.setLineDash([3,4]);
    ctx.beginPath(); ctx.moveTo(pL,y); ctx.lineTo(pL+cw,y); ctx.stroke();
    ctx.setLineDash([]);
    ctx.fillStyle=midColor;
    ctx.font='11px DM Sans, sans-serif';
    ctx.textAlign='right';
    const val = minV + (i/grid)*rng;
    ctx.fillText(String(Math.round(val)), pL-8, y+4);
  }

  // x labels
  ctx.textAlign='center';
  months.forEach((m,i)=>{
    const x = pL + (i/(months.length-1))*cw;
    ctx.fillStyle=midColor;
    ctx.font='11px DM Sans, sans-serif';
    ctx.fillText(m, x, pT+ch+20);
  });

  function plotLine(values, col){
    const pts = values.map((v,i)=>[
      pL + (i/(values.length-1))*cw,
      pT + ch - ((v-minV)/rng)*ch
    ]);

    // soft fill
    const g = ctx.createLinearGradient(0,pT,0,pT+ch);
    g.addColorStop(0, col + '14');
    g.addColorStop(1, 'rgba(255,255,255,0)');
    ctx.beginPath();
    ctx.moveTo(pts[0][0], pT+ch);
    ctx.lineTo(pts[0][0], pts[0][1]);
    for(let i=1;i<pts.length;i++){
      const cx = (pts[i-1][0] + pts[i][0]) / 2;
      ctx.bezierCurveTo(cx, pts[i-1][1], cx, pts[i][1], pts[i][0], pts[i][1]);
    }
    ctx.lineTo(pts[pts.length-1][0], pT+ch);
    ctx.closePath();
    ctx.fillStyle = g;
    ctx.fill();

    // stroke
    ctx.beginPath();
    ctx.moveTo(pts[0][0], pts[0][1]);
    for(let i=1;i<pts.length;i++){
      const cx = (pts[i-1][0] + pts[i][0]) / 2;
      ctx.bezierCurveTo(cx, pts[i-1][1], cx, pts[i][1], pts[i][0], pts[i][1]);
    }
    ctx.strokeStyle = col;
    ctx.lineWidth = 2.25;
    ctx.stroke();

    // points
    pts.forEach(([x,y])=>{
      ctx.beginPath();
      ctx.arc(x,y,3,0,Math.PI*2);
      ctx.fillStyle = '#fff';
      ctx.fill();
      ctx.strokeStyle = col;
      ctx.lineWidth = 2;
      ctx.stroke();
    });
  }

  series.forEach(s => plotLine(s.data, s.color));
}

export function drawDonut(canvas, catData, catColors){
  if(!canvas) return;
  const ctx = canvas.getContext('2d');
  canvas.width = 160;
  canvas.height = 160;

  ctx.clearRect(0,0,160,160);
  const cx=80, cy=80, r=68, inn=46;
  let a=-Math.PI/2;

  catData.forEach((v,i)=>{
    const s=(v/100)*Math.PI*2;
    ctx.beginPath();
    ctx.arc(cx,cy,r,a,a+s);
    ctx.arc(cx,cy,inn,a+s,a,true);
    ctx.closePath();
    ctx.fillStyle=catColors[i];
    ctx.fill();
    a += s;
  });

  // inner white
  ctx.beginPath(); ctx.arc(cx,cy,inn,0,Math.PI*2); ctx.fillStyle='#fff'; ctx.fill();
  // subtle inner shadow
  const g=ctx.createRadialGradient(cx,cy,inn-4,cx,cy,inn+4);
  g.addColorStop(0,'rgba(0,0,0,0.04)');
  g.addColorStop(1,'transparent');
  ctx.beginPath(); ctx.arc(cx,cy,inn+4,0,Math.PI*2); ctx.fillStyle=g; ctx.fill();
  ctx.beginPath(); ctx.arc(cx,cy,inn,0,Math.PI*2); ctx.fillStyle='#fff'; ctx.fill();
}
