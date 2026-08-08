// ===== simulasi.js — pH Engine + Micro Animation =====

const substances = [
  { id:"air",       name:"Air",        icon:"💧", formula:"H₂O",       type:"neutral",        valensi:0,  desc:"Netral pH 7 (25°C)" },
  { id:"hcl",       name:"HCl",        icon:"⚡", formula:"HCl",       type:"strong_acid",    valensi:1,  desc:"Asam klorida, asam kuat monoprotik" },
  { id:"h2so4",     name:"H₂SO₄",      icon:"🔋", formula:"H₂SO₄",    type:"strong_acid",    valensi:2,  desc:"Asam sulfat, asam kuat bervalensi 2" },
  { id:"hno3",      name:"HNO₃",       icon:"🧪", formula:"HNO₃",     type:"strong_acid",    valensi:1,  desc:"Asam nitrat, asam kuat" },
  { id:"ch3cooh",   name:"CH₃COOH",    icon:"🍾", formula:"CH₃COOH",  type:"weak_acid",      ka:1.8e-5,  desc:"Asam asetat (cuka), Ka=1,8×10⁻⁵" },
  { id:"hcooh",     name:"HCOOH",      icon:"🌿", formula:"HCOOH",    type:"weak_acid",      ka:1.8e-4,  desc:"Asam format, Ka=1,8×10⁻⁴" },
  { id:"hcn",       name:"HCN",        icon:"⚠️", formula:"HCN",      type:"weak_acid",      ka:6.2e-10, desc:"Asam sianida, sangat lemah" },
  { id:"hf",        name:"HF",         icon:"🔥", formula:"HF",       type:"weak_acid",      ka:6.8e-4,  desc:"Asam fluorida, Ka=6,8×10⁻⁴" },
  { id:"h2co3",     name:"H₂CO₃",      icon:"🥤", formula:"H₂CO₃",    type:"weak_acid",      ka:4.3e-7,  desc:"Asam karbonat, Ka=4,3×10⁻⁷" },
  { id:"naoh",      name:"NaOH",       icon:"🧼", formula:"NaOH",     type:"strong_base",    valensi:1,  desc:"Natrium hidroksida, basa kuat" },
  { id:"koh",       name:"KOH",        icon:"🧴", formula:"KOH",      type:"strong_base",    valensi:1,  desc:"Kalium hidroksida, basa kuat" },
  { id:"caoh2",     name:"Ca(OH)₂",    icon:"🪨", formula:"Ca(OH)₂",  type:"strong_base",    valensi:2,  desc:"Kalsium hidroksida, basa kuat" },
  { id:"baoh2",     name:"Ba(OH)₂",    icon:"⚗️", formula:"Ba(OH)₂",  type:"strong_base",    valensi:2,  desc:"Barium hidroksida, basa kuat" },
  { id:"nh3",       name:"NH₃",        icon:"🫧", formula:"NH₃",      type:"weak_base",      kb:1.8e-5,  desc:"Amonia, basa lemah Kb=1,8×10⁻⁵" },
  { id:"ch3nh2",    name:"Metilamina",  icon:"🍃", formula:"CH₃NH₂",   type:"weak_base",      kb:4.4e-4,  desc:"Metilamina, basa lemah" },
  { id:"nahco3",    name:"NaHCO₃",     icon:"🥄", formula:"NaHCO₃",   type:"weak_base",      kb:2.3e-8,  desc:"Natrium bikarbonat" },
  { id:"na2co3",    name:"Na₂CO₃",     icon:"🧂", formula:"Na₂CO₃",   type:"weak_base",      kb:2.1e-4,  desc:"Natrium karbonat" },
  { id:"nh4cl",     name:"NH₄Cl",      icon:"🧂", formula:"NH₄Cl",    type:"weak_acid_salt", ka:5.6e-10, desc:"Amonium klorida, hidrolisis asam" },
  { id:"ch3coona",  name:"CH₃COONa",   icon:"🍾", formula:"CH₃COONa", type:"weak_base",      kb:5.6e-10, desc:"Natrium asetat, hidrolisis basa" },
];

let currentSub = substances[0];
let currentConc = 0.1;
let microAnimFrame = null;
let microParticles = [];
let microCtx = null;
let microW = 700, microH = 180;

// ── Compute pH ──
function computePH(sub, conc) {
  if (sub.type === 'strong_acid')     { const h  = conc * (sub.valensi||1); return h<=0 ? 7 : Math.min(14, Math.max(0, -Math.log10(h))); }
  if (sub.type === 'strong_base')     { const oh = conc * (sub.valensi||1); return oh<=0 ? 7 : 14 - (-Math.log10(oh)); }
  if ((sub.type === 'weak_acid' || sub.type === 'weak_acid_salt') && sub.ka) { const h = Math.sqrt(sub.ka * conc); return isNaN(h) ? 7 : -Math.log10(h); }
  if (sub.type === 'weak_base' && sub.kb) { const oh = Math.sqrt(sub.kb * conc); return isNaN(oh) ? 7 : 14 - (-Math.log10(oh)); }
  return 7;
}

function getPhColor(ph) {
  const cols = ['#b91c1c','#dc2626','#ea580c','#d97706','#ca8a04','#4d7c0f','#16a34a','#0891b2','#0284c7','#1d4ed8','#4f46e5','#7c3aed','#6d28d9','#4c1d95','#1e0050'];
  return cols[Math.min(14, Math.max(0, Math.round(ph)))];
}

function formatSci(v) {
  if (v >= 0.01) return v.toFixed(4) + ' M';
  const e = Math.floor(Math.log10(v));
  const c = (v / Math.pow(10, e)).toFixed(2);
  return `${c}×10<sup>${e}</sup> M`;
}

function getIndicatorDesc(ph) {
  if (ph <= 3)   return 'Merah (asam kuat)';
  if (ph <= 5)   return 'Jingga (asam)';
  if (ph <= 6.5) return 'Kuning (asam lemah)';
  if (ph <= 7.5) return 'Hijau (netral)';
  if (ph <= 9)   return 'Biru (basa lemah)';
  if (ph <= 11)  return 'Biru tua (basa)';
  return 'Ungu (basa kuat)';
}

// ── Update UI ──
function updateSimUI() {
  const ph = computePH(currentSub, currentConc);
  const color = getPhColor(ph);

  const phNum = document.getElementById('ph-number');
  if (phNum) { phNum.innerText = ph.toFixed(2); phNum.style.color = color; }

  const status = document.getElementById('ph-status');
  if (status) {
    let label='Netral', bg='#e2e8f0', col='#374151';
    if (ph < 7)      { label=`Asam (pH ${ph.toFixed(2)})`; bg='#fee2e2'; col='#b91c1c'; }
    else if (ph > 7) { label=`Basa (pH ${ph.toFixed(2)})`; bg='#dbeafe'; col='#1d4ed8'; }
    status.innerText = label; status.style.background = bg; status.style.color = col;
  }

  const cursor = document.getElementById('ph-cursor');
  if (cursor) cursor.style.left = ((ph / 14) * 100) + '%';

  const liq = document.getElementById('liquid-fill');
  if (liq) liq.setAttribute('fill', color);
  
  const liqTop = document.getElementById('liquid-top');
  if (liqTop) liqTop.setAttribute('fill', color);

  const thermo = document.getElementById('thermo-fill');
  if (thermo) { 
    // The LED track height is 120 max. Base Y is 160.
    const h = Math.max(5, Math.min(120, (ph/14)*120)); 
    thermo.setAttribute('y', 160 - h); 
    thermo.setAttribute('height', h); 
    thermo.setAttribute('fill', color); 
  }
  
  const bulb = document.getElementById('thermo-bulb');
  if (bulb) bulb.setAttribute('fill', color);

  const h3o = Math.pow(10, -ph);
  const oh  = Math.pow(10, -(14 - ph));
  const h3oEl = document.getElementById('h3o-val');
  const ohEl  = document.getElementById('oh-val');
  if (h3oEl) h3oEl.innerHTML = formatSci(h3o);
  if (ohEl)  ohEl.innerHTML  = formatSci(oh);

  const indEl = document.getElementById('indicator-text');
  if (indEl) indEl.innerText = getIndicatorDesc(ph);

  buildMicroParticles();
}

// ── Substance Grid ──
function renderSubstanceGrid() {
  const grid = document.getElementById('sim-substances');
  if (!grid) return;
  grid.innerHTML = '';
  substances.forEach(sub => {
    const div = document.createElement('div');
    div.className = `substance-card ${currentSub.id === sub.id ? 'active' : ''}`;
    div.innerHTML = `<div class="text-lg">${sub.icon}</div><div class="text-xs font-bold">${sub.name}</div><div style="font-size:9px;color:#94a3b8">${sub.formula}</div>`;
    div.addEventListener('click', () => {
      customAlpha = null;
      currentSub = sub;
      grid.querySelectorAll('.substance-card').forEach(c => c.classList.remove('active'));
      div.classList.add('active');
      const detail = document.getElementById('sim-detail');
      if (detail) detail.innerHTML = `<strong>${sub.name}</strong> (${sub.formula}) — ${sub.desc}`;
      updateSimUI();
    });
    grid.appendChild(div);
  });
}

// ── Micro Animation ──
let customAlpha = null;

function buildMicroParticles() {
  const sub = currentSub; const conc = currentConc;
  let alpha = 0;
  
  if (customAlpha !== null) {
    alpha = customAlpha;
  } else {
    if (sub.type === 'strong_acid' || sub.type === 'strong_base') alpha = 1.0;
    else if ((sub.type === 'weak_acid' || sub.type === 'weak_acid_salt') && sub.ka) alpha = Math.min(1, Math.sqrt(sub.ka / conc));
    else if (sub.type === 'weak_base' && sub.kb) alpha = Math.min(1, Math.sqrt(sub.kb / conc));
    else if (sub.id === 'air') alpha = Math.min(1, 1e-7 / conc);
    else alpha = 0.05;
  }

  const pct = alpha * 100;
  const ionPctEl = document.getElementById('micro-ionpct');
  const ionBarFill = document.getElementById('micro-ionbar-fill');
  if (ionPctEl) ionPctEl.textContent = pct >= 99.5 ? '100%' : pct.toFixed(2) + '%';
  if (ionBarFill) {
    ionBarFill.style.width = Math.max(2, pct) + '%';
    ionBarFill.style.background = pct >= 99 ? 'linear-gradient(90deg,#f87171,#ef4444)' : pct > 20 ? 'linear-gradient(90deg,#fbbf24,#a78bfa)' : 'linear-gradient(90deg,#60a5fa,#a78bfa)';
  }

  const maxTotal = 20;
  const nIonized = Math.round(alpha * maxTotal);
  const nMolecule = maxTotal - nIonized;
  const isAcid = sub.type === 'strong_acid' || sub.type === 'weak_acid' || sub.type === 'weak_acid_salt';
  const isBase = sub.type === 'strong_base' || sub.type === 'weak_base';

  microParticles = [];
  for (let i = 0; i < 28; i++) microParticles.push({ x: Math.random()*microW, y: Math.random()*microH, vx:(Math.random()-.5)*.5, vy:(Math.random()-.5)*.5, r:5, color:'#38bdf8', label:'' });
  for (let i = 0; i < nMolecule; i++) microParticles.push({ x:Math.random()*microW, y:Math.random()*microH, vx:(Math.random()-.5)*.45, vy:(Math.random()-.5)*.45, r:10, color:'#a78bfa', label:sub.formula||'?' });
  for (let i = 0; i < nIonized; i++) {
    if (isAcid || sub.id === 'air') microParticles.push({ x:Math.random()*microW, y:Math.random()*microH, vx:(Math.random()-.5)*1.3, vy:(Math.random()-.5)*1.3, r:7, color:'#f87171', label:'H⁺' });
    if (isBase || sub.id === 'air') microParticles.push({ x:Math.random()*microW, y:Math.random()*microH, vx:(Math.random()-.5)*1.3, vy:(Math.random()-.5)*1.3, r:7, color:'#34d399', label:'OH⁻' });
    if (sub.type === 'strong_acid') microParticles.push({ x:Math.random()*microW, y:Math.random()*microH, vx:(Math.random()-.5), vy:(Math.random()-.5), r:7, color:'#fb923c', label:'A⁻' });
    if (sub.type === 'strong_base') microParticles.push({ x:Math.random()*microW, y:Math.random()*microH, vx:(Math.random()-.5), vy:(Math.random()-.5), r:7, color:'#facc15', label:'M⁺' });
  }

  // Legend
  const legend = document.getElementById('micro-legend');
  if (legend) {
    const items = [{ color:'#38bdf8', label:'H₂O (pelarut)' }];
    if (nMolecule > 0) items.push({ color:'#a78bfa', label:`${sub.formula} (belum ionisasi)` });
    if (nIonized > 0) {
      if (isAcid || sub.id==='air') items.push({ color:'#f87171', label:'H⁺' });
      if (isBase || sub.id==='air') items.push({ color:'#34d399', label:'OH⁻' });
      if (sub.type==='strong_acid') items.push({ color:'#fb923c', label:'A⁻ (anion)' });
      if (sub.type==='strong_base') items.push({ color:'#facc15', label:'M⁺ (kation)' });
    }
    legend.innerHTML = items.map(it => `<span style="display:inline-flex;align-items:center;gap:5px"><span style="width:10px;height:10px;border-radius:50%;background:${it.color};display:inline-block"></span>${it.label}</span>`).join('');
  }

  // Description
  const desc = document.getElementById('micro-desc');
  if (desc) {
    if (customAlpha !== null) {
      desc.innerHTML = `<span class="text-teal-600 font-bold">[Simulasi Manual]</span> α = ${(alpha*100).toFixed(0)}%. ${nMolecule > 0 && nIonized > 0 ? 'Campuran molekul utuh dan ion.' : nIonized > 0 ? 'Semua molekul menjadi ion.' : 'Semua molekul utuh.'}`;
    } else {
      if (alpha >= 0.995) desc.textContent = `${sub.name} terionisasi sempurna (α=100%). Seluruh molekul menjadi ion.`;
      else if (alpha < 0.01) desc.textContent = `${sub.name} hampir tidak terionisasi (α≈0%). Dominan molekul utuh.`;
      else desc.textContent = `${sub.name} terionisasi sebagian (α=${(alpha*100).toFixed(2)}%). Ada molekul utuh dan ion.`;
    }
  }

  // Journey strip (Interactive)
  const strip = document.getElementById('ion-journey-strip');
  if (strip) {
    const closestIndex = Math.round(alpha * 6);
    strip.innerHTML = Array.from({length:7}, (_,i) => {
      const frac = i / 6;
      const nM = Math.round((1-frac)*5), nI = Math.round(frac*5);
      const isActive = i === closestIndex;
      const bg = isActive ? '#0f172a' : '#1e293b';
      const border = isActive ? 'border: 2px solid #0d9488;' : 'border: 2px solid transparent;';
      const transform = isActive ? 'transform: scale(1.05);' : '';
      
      return `<div onclick="setCustomAlpha(${frac})" style="flex:1;min-width:56px;background:${bg};${border}${transform}border-radius:10px;padding:6px 4px;text-align:center;cursor:pointer;transition:all 0.2s;" onmouseover="this.style.background='#334155'" onmouseout="this.style.background='${bg}'">
        ${Array.from({length:nM}).map(()=>'<span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#a78bfa;margin:1px"></span>').join('')}
        ${Array.from({length:nI}).map(()=>'<span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:#f87171;margin:1px"></span>').join('')}
        <div style="color:${isActive?'#2dd4bf':'#94a3b8'};font-size:9px;margin-top:3px;font-weight:${isActive?'bold':'normal'}">${Math.round(frac*100)}%</div>
      </div>`;
    }).join('');
  }
}

// Global function to trigger manual alpha
window.setCustomAlpha = function(val) {
  customAlpha = val;
  buildMicroParticles();
};

function drawMicroFrame() {
  if (!microCtx) return;
  microCtx.clearRect(0, 0, microW, microH);
  microParticles.forEach(p => {
    p.x += p.vx; p.y += p.vy;
    if (p.x < p.r)        { p.x = p.r;        p.vx = Math.abs(p.vx); }
    if (p.x > microW-p.r) { p.x = microW-p.r; p.vx = -Math.abs(p.vx); }
    if (p.y < p.r)        { p.y = p.r;        p.vy = Math.abs(p.vy); }
    if (p.y > microH-p.r) { p.y = microH-p.r; p.vy = -Math.abs(p.vy); }
    microCtx.beginPath(); microCtx.arc(p.x, p.y, p.r, 0, Math.PI*2);
    microCtx.fillStyle = p.color; microCtx.fill();
    if (p.label) {
      microCtx.fillStyle = '#fff';
      microCtx.font = `bold ${Math.max(6, p.r*.8)}px Inter,sans-serif`;
      microCtx.textAlign = 'center'; microCtx.textBaseline = 'middle';
      microCtx.fillText(p.label, p.x, p.y);
    }
  });
  microAnimFrame = requestAnimationFrame(drawMicroFrame);
}

// ── Init ──
function initSimulasi() {
  const canvas = document.getElementById('micro-canvas');
  if (canvas) {
    microW = canvas.offsetWidth || 700;
    canvas.width = microW;
    microH = canvas.height;
    microCtx = canvas.getContext('2d');
    buildMicroParticles();
    drawMicroFrame();
  }

  renderSubstanceGrid();

  const slider = document.getElementById('conc-slider');
  if (slider) {
    slider.addEventListener('input', e => {
      customAlpha = null;
      currentConc = parseFloat(e.target.value);
      const cv = document.getElementById('conc-val');
      if (cv) cv.textContent = currentConc.toFixed(4) + ' M';
      updateSimUI();
    });
  }

  updateSimUI();
}
