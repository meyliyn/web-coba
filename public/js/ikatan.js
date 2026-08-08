// ===== ikatan.js — Chemical Bonding Simulator =====

const bondCompounds = [
  { 
    id: "nacl", name: "NaCl", type: "ionik", label: "Natrium Klorida",
    desc: "Natrium (Na) melepaskan 1 elektron valensi menjadi ion positif (Na⁺) untuk mencapai kestabilan. Elektron tersebut diterima oleh Klorin (Cl) sehingga menjadi ion negatif (Cl⁻). Gaya tarik elektrostatik antar ion ini membentuk Ikatan Ionik.",
    geometry: "Kisi Kristal Ionik",
    atoms: [
      { sym: "Na", x: -150, y: 0, r: 40, color: "#f59e0b", e: [1] }, // 1 valence electron
      { sym: "Cl", x: 150,  y: 0, r: 45, color: "#10b981", e: [7] }  // 7 valence electrons
    ],
    animation: "transfer",
    transferFrom: 0, transferTo: 1, transferCount: 1,
    charges: { 0: '+', 1: '-' }
  },
  { 
    id: "h2o", name: "H₂O", type: "kovalen", label: "Air",
    desc: "Dua atom Hidrogen (H) dan satu atom Oksigen (O) saling meminjamkan elektron untuk dipakai bersama. Mereka membentuk Ikatan Kovalen Tunggal sehingga masing-masing atom mencapai konfigurasi stabil (duplet untuk H, oktet untuk O).",
    geometry: "Bentuk V (Bent) ~ 104.5°",
    atoms: [
      { sym: "H", x: -180, y: -60, r: 25, color: "#38bdf8", e: [1] },
      { sym: "O", x: 0,    y: 0,   r: 45, color: "#ef4444", e: [6] },
      { sym: "H", x: 180,  y: -60, r: 25, color: "#38bdf8", e: [1] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 1, angleOffset1: 0, angleOffset2: Math.PI - 0.5 },
      { a1: 2, a2: 1, count: 1, angleOffset1: Math.PI, angleOffset2: 0.5 }
    ]
  },
  {
    id: "co2", name: "CO₂", type: "kovalen", label: "Karbon Dioksida",
    desc: "Atom Karbon (C) membutuhkan 4 elektron, dan setiap atom Oksigen (O) membutuhkan 2 elektron. Karbon berbagi 2 pasang elektron (Ikatan Kovalen Rangkap Dua) dengan masing-masing Oksigen agar semuanya mencapai oktet.",
    geometry: "Linier ~ 180°",
    atoms: [
      { sym: "O", x: -200, y: 0, r: 45, color: "#ef4444", e: [6] },
      { sym: "C", x: 0,    y: 0, r: 40, color: "#64748b", e: [4] },
      { sym: "O", x: 200,  y: 0, r: 45, color: "#ef4444", e: [6] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 2, angleOffset1: 0, angleOffset2: Math.PI },
      { a1: 2, a2: 1, count: 2, angleOffset1: Math.PI, angleOffset2: 0 }
    ]
  },
  { 
    id: "mgcl2", name: "MgCl₂", type: "ionik", label: "Magnesium Klorida",
    desc: "Magnesium (Mg) memiliki 2 elektron valensi dan melepaskannya untuk mencapai oktet, membentuk ion Mg²⁺. Dua atom Klorin (Cl) masing-masing menangkap 1 elektron dari Mg, membentuk dua ion Cl⁻. Ini adalah Ikatan Ionik.",
    geometry: "Linier (Kisi Kristal Ionik)",
    atoms: [
      { sym: "Cl", x: -180, y: 0, r: 45, color: "#10b981", e: [7] },
      { sym: "Mg", x: 0,    y: 0, r: 40, color: "#f97316", e: [2] },
      { sym: "Cl", x: 180,  y: 0, r: 45, color: "#10b981", e: [7] }
    ],
    animation: "transfer",
    transferFrom: 1, transferTo: [0, 2], transferCount: 1,
    charges: { 0: '-', 1: '2+', 2: '-' }
  },
  { 
    id: "o2", name: "O₂", type: "kovalen", label: "Gas Oksigen",
    desc: "Dua atom Oksigen (O) masing-masing memiliki 6 elektron valensi. Keduanya membutuhkan 2 elektron tambahan untuk stabil (oktet). Oleh karena itu, mereka menggunakan bersama 2 pasang elektron, membentuk Ikatan Kovalen Rangkap Dua.",
    geometry: "Diatomik (Linier)",
    atoms: [
      { sym: "O", x: -120, y: 0, r: 45, color: "#ef4444", e: [6] },
      { sym: "O", x: 120,  y: 0, r: 45, color: "#ef4444", e: [6] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 2, angleOffset1: 0, angleOffset2: Math.PI }
    ]
  },
  { 
    id: "nh3", name: "NH₃", type: "kovalen", label: "Amonia",
    desc: "Atom Nitrogen (N) memiliki 5 elektron valensi dan membutuhkan 3 lagi untuk oktet. N berbagi 1 pasang elektron dengan masing-masing dari 3 atom Hidrogen (H). Terdapat 1 Pasangan Elektron Bebas (PEB) pada N yang menekan ikatan ke bawah.",
    geometry: "Trigonal Piramidal ~ 107°",
    atoms: [
      { sym: "H", x: -160, y: 60,  r: 25, color: "#38bdf8", e: [1] },
      { sym: "N", x: 0,    y: -20, r: 40, color: "#8b5cf6", e: [5] },
      { sym: "H", x: 160,  y: 60,  r: 25, color: "#38bdf8", e: [1] },
      { sym: "H", x: 0,    y: 120, r: 25, color: "#38bdf8", e: [1] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 1, angleOffset1: -0.2, angleOffset2: Math.PI - 0.5 },
      { a1: 2, a2: 1, count: 1, angleOffset1: Math.PI + 0.2, angleOffset2: 0.5 },
      { a1: 3, a2: 1, count: 1, angleOffset1: -Math.PI/2, angleOffset2: Math.PI/2 }
    ]
  },
  { 
    id: "ch4", name: "CH₄", type: "kovalen", label: "Metana",
    desc: "Atom Karbon (C) memiliki 4 elektron valensi. Untuk mencapai oktet, ia membentuk 4 ikatan kovalen tunggal dengan 4 atom Hidrogen (H). Karena gaya tolak-menolak elektron sama kuat, terbentuk sudut tetrahedral yang simetris.",
    geometry: "Tetrahedral ~ 109.5°",
    atoms: [
      { sym: "H", x: -140, y: -80, r: 25, color: "#38bdf8", e: [1] },
      { sym: "H", x: 140,  y: -80, r: 25, color: "#38bdf8", e: [1] },
      { sym: "C", x: 0,    y: 0,   r: 40, color: "#64748b", e: [4] },
      { sym: "H", x: -140, y: 80,  r: 25, color: "#38bdf8", e: [1] },
      { sym: "H", x: 140,  y: 80,  r: 25, color: "#38bdf8", e: [1] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 2, count: 1, angleOffset1: 0, angleOffset2: -Math.PI*0.75 },
      { a1: 1, a2: 2, count: 1, angleOffset1: Math.PI, angleOffset2: -Math.PI*0.25 },
      { a1: 3, a2: 2, count: 1, angleOffset1: 0, angleOffset2: Math.PI*0.75 },
      { a1: 4, a2: 2, count: 1, angleOffset1: Math.PI, angleOffset2: Math.PI*0.25 }
    ]
  },
  { 
    id: "n2", name: "N₂", type: "kovalen", label: "Gas Nitrogen",
    desc: "Setiap atom Nitrogen (N) memiliki 5 elektron valensi. Untuk mencapai oktet (butuh 3 elektron), dua atom Nitrogen saling berbagi 3 pasang elektron, membentuk Ikatan Kovalen Rangkap Tiga (Sangat kuat).",
    geometry: "Diatomik (Linier)",
    atoms: [
      { sym: "N", x: -130, y: 0, r: 40, color: "#8b5cf6", e: [5] },
      { sym: "N", x: 130,  y: 0, r: 40, color: "#8b5cf6", e: [5] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 3, angleOffset1: 0, angleOffset2: Math.PI }
    ]
  },
  { 
    id: "hcl", name: "HCl", type: "kovalen", label: "Hidrogen Klorida",
    desc: "Ikatan kovalen polar. Atom Cl jauh lebih elektronegatif daripada H, sehingga pasangan elektron ikatan lebih tertarik ke arah Cl. Hal ini membentuk dipol (kutub) positif pada H dan negatif pada Cl.",
    geometry: "Diatomik (Linier)",
    atoms: [
      { sym: "H",  x: -150, y: 0, r: 25, color: "#38bdf8", e: [1] },
      { sym: "Cl", x: 120,  y: 0, r: 45, color: "#10b981", e: [7] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 1, angleOffset1: 0, angleOffset2: Math.PI }
    ]
  },
  { 
    id: "bf3", name: "BF₃", type: "kovalen", label: "Boron Trifluorida",
    desc: "Pengecualian oktet! Atom Boron (B) hanya memiliki 3 elektron valensi dan membentuk 3 ikatan kovalen tunggal dengan 3 atom Fluorin (F). B hanya memiliki 6 elektron di kulit terluarnya (kurang dari oktet) namun sudah stabil.",
    geometry: "Trigonal Planar ~ 120°",
    atoms: [
      { sym: "F", x: -140, y: 80,  r: 35, color: "#10b981", e: [7] },
      { sym: "B", x: 0,    y: -20, r: 40, color: "#f43f5e", e: [3] },
      { sym: "F", x: 140,  y: 80,  r: 35, color: "#10b981", e: [7] },
      { sym: "F", x: 0,    y: -140,r: 35, color: "#10b981", e: [7] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 1, angleOffset1: 0, angleOffset2: Math.PI*2/3 },
      { a1: 2, a2: 1, count: 1, angleOffset1: Math.PI, angleOffset2: -Math.PI*2/3 },
      { a1: 3, a2: 1, count: 1, angleOffset1: Math.PI/2, angleOffset2: -Math.PI/2 }
    ]
  },
  { 
    id: "h2", name: "H₂", type: "kovalen", label: "Gas Hidrogen",
    desc: "Atom Hidrogen (H) hanya memiliki 1 elektron valensi. Untuk mencapai kestabilan (duplet), dua atom Hidrogen saling berbagi 1 pasang elektron, membentuk Ikatan Kovalen Tunggal.",
    geometry: "Diatomik (Linier)",
    atoms: [
      { sym: "H", x: -100, y: 0, r: 25, color: "#38bdf8", e: [1] },
      { sym: "H", x: 100,  y: 0, r: 25, color: "#38bdf8", e: [1] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 1, angleOffset1: 0, angleOffset2: Math.PI }
    ]
  },
  { 
    id: "kcl", name: "KCl", type: "ionik", label: "Kalium Klorida",
    desc: "Kalium (K) sangat reaktif dan melepaskan 1 elektron terluarnya membentuk ion K⁺. Klorin (Cl) menerima elektron tersebut menjadi Cl⁻. Terbentuk Ikatan Ionik.",
    geometry: "Kisi Kristal Ionik",
    atoms: [
      { sym: "K",  x: -160, y: 0, r: 45, color: "#c026d3", e: [1] },
      { sym: "Cl", x: 160,  y: 0, r: 45, color: "#10b981", e: [7] }
    ],
    animation: "transfer",
    transferFrom: 0, transferTo: 1, transferCount: 1,
    charges: { 0: '+', 1: '-' }
  },
  { 
    id: "alcl3", name: "AlCl₃", type: "kovalen", label: "Aluminium Klorida",
    desc: "Aluminium (Al) berbagi 3 pasang elektron dengan 3 atom Klorin (Cl). Karakter ikatannya kovalen karena perbedaan elektronegativitas yang tidak terlalu besar. Ini adalah contoh pengecualian oktet lainnya (6 elektron pada Al).",
    geometry: "Trigonal Planar ~ 120°",
    atoms: [
      { sym: "Cl", x: -160, y: 80,  r: 40, color: "#10b981", e: [7] },
      { sym: "Al", x: 0,    y: -20, r: 45, color: "#a3a3a3", e: [3] },
      { sym: "Cl", x: 160,  y: 80,  r: 40, color: "#10b981", e: [7] },
      { sym: "Cl", x: 0,    y: -150,r: 40, color: "#10b981", e: [7] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 1, angleOffset1: 0, angleOffset2: Math.PI*2/3 },
      { a1: 2, a2: 1, count: 1, angleOffset1: Math.PI, angleOffset2: -Math.PI*2/3 },
      { a1: 3, a2: 1, count: 1, angleOffset1: Math.PI/2, angleOffset2: -Math.PI/2 }
    ]
  },
  { 
    id: "mgo", name: "MgO", type: "ionik", label: "Magnesium Oksida",
    desc: "Magnesium (Mg) memiliki 2 elektron valensi dan melepaskan keduanya membentuk ion Mg²⁺. Oksigen (O) memiliki 6 elektron valensi dan membutuhkan 2 elektron, sehingga menangkap elektron dari Mg membentuk ion O²⁻.",
    geometry: "Kisi Kristal Ionik",
    atoms: [
      { sym: "Mg", x: -150, y: 0, r: 40, color: "#f97316", e: [2] },
      { sym: "O",  x: 150,  y: 0, r: 45, color: "#ef4444", e: [6] }
    ],
    animation: "transfer",
    transferFrom: 0, transferTo: 1, transferCount: 2,
    charges: { 0: '2+', 1: '2-' }
  },
  { 
    id: "hf", name: "HF", type: "kovalen", label: "Hidrogen Fluorida",
    desc: "Ikatan kovalen polar yang sangat kuat. Fluorin (F) adalah unsur paling elektronegatif, sehingga sangat kuat menarik pasangan elektron ikatan dari Hidrogen (H).",
    geometry: "Diatomik (Linier)",
    atoms: [
      { sym: "H", x: -140, y: 0, r: 25, color: "#38bdf8", e: [1] },
      { sym: "F", x: 120,  y: 0, r: 40, color: "#10b981", e: [7] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 1, angleOffset1: 0, angleOffset2: Math.PI }
    ]
  },
  { 
    id: "lif", name: "LiF", type: "ionik", label: "Litium Fluorida",
    desc: "Litium (Li) melepaskan 1 elektron valensinya membentuk kation Li⁺. Fluorin (F) menangkap elektron tersebut membentuk anion F⁻.",
    geometry: "Kisi Kristal Ionik",
    atoms: [
      { sym: "Li", x: -150, y: 0, r: 35, color: "#d946ef", e: [1] },
      { sym: "F",  x: 150,  y: 0, r: 40, color: "#10b981", e: [7] }
    ],
    animation: "transfer",
    transferFrom: 0, transferTo: 1, transferCount: 1,
    charges: { 0: '+', 1: '-' }
  },
  { 
    id: "hcn", name: "HCN", type: "kovalen", label: "Asam Sianida",
    desc: "Karbon (C) berada di tengah. Karbon membentuk ikatan kovalen tunggal dengan Hidrogen (H) dan ikatan kovalen rangkap tiga dengan Nitrogen (N) untuk memastikan semua atom mencapai oktet/duplet.",
    geometry: "Linier ~ 180°",
    atoms: [
      { sym: "H", x: -180, y: 0, r: 25, color: "#38bdf8", e: [1] },
      { sym: "C", x: -30,  y: 0, r: 40, color: "#64748b", e: [4] },
      { sym: "N", x: 150,  y: 0, r: 40, color: "#8b5cf6", e: [5] }
    ],
    animation: "share",
    sharePairs: [
      { a1: 0, a2: 1, count: 1, angleOffset1: 0, angleOffset2: Math.PI },
      { a1: 2, a2: 1, count: 3, angleOffset1: Math.PI, angleOffset2: 0 }
    ]
  }
];

let currentBond = bondCompounds[0];
let bondCtx = null;
let bondW = 800;
let bondH = 400;
let bondAnimFrame = null;
let simulationState = "idle"; // idle, animating, done
let animProgress = 0; // 0 to 1

// Render State for Canvas
let renderAtoms = [];
let movingElectrons = [];

function initIkatan() {
  const canvas = document.getElementById('bond-canvas');
  if (canvas) {
    bondW = canvas.offsetWidth || 800;
    bondH = 400;
    canvas.width = bondW;
    canvas.height = bondH;
    bondCtx = canvas.getContext('2d');
  }

  // Generate Compound Grid
  const grid = document.getElementById('bond-compounds');
  if (grid) {
    grid.innerHTML = '';
    bondCompounds.forEach(c => {
      const btn = document.createElement('div');
      btn.className = `p-3 rounded-xl border cursor-pointer text-center transition-all shadow-sm ${currentBond.id === c.id ? 'bg-teal-600 border-teal-500 text-white' : 'bg-slate-800 border-slate-700 text-slate-300 hover:bg-slate-700'}`;
      btn.innerHTML = `<div class="font-bold text-lg font-mono">${c.name}</div><div class="text-[10px] opacity-80 uppercase tracking-widest mt-1">${c.type}</div>`;
      btn.onclick = () => selectBond(c);
      grid.appendChild(btn);
    });
  }

  // Buttons
  const btnPlay = document.getElementById('bond-btn-play');
  const btnReset = document.getElementById('bond-btn-reset');
  if (btnPlay) btnPlay.onclick = playBondAnimation;
  if (btnReset) btnReset.onclick = resetBondAnimation;

  selectBond(bondCompounds[0]);
  requestAnimationFrame(drawBondLoop);
}

function selectBond(bond) {
  currentBond = bond;
  
  // Update Grid UI
  const grid = document.getElementById('bond-compounds');
  if (grid) {
    Array.from(grid.children).forEach((child, i) => {
      const c = bondCompounds[i];
      if (c.id === bond.id) {
        child.className = 'p-3 rounded-xl border cursor-pointer text-center transition-all shadow-md bg-teal-600 border-teal-500 text-white transform scale-105';
      } else {
        child.className = 'p-3 rounded-xl border cursor-pointer text-center transition-all shadow-sm bg-slate-800 border-slate-700 text-slate-300 hover:bg-slate-700';
      }
    });
  }

  // Update UI Text
  document.getElementById('bond-type-badge').textContent = bond.type === 'ionik' ? 'Ikatan Ionik' : 'Ikatan Kovalen';
  document.getElementById('bond-type-badge').className = `px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider flex-shrink-0 mt-1 ${bond.type === 'ionik' ? 'bg-fuchsia-100 text-fuchsia-700' : 'bg-cyan-100 text-cyan-700'}`;
  document.getElementById('bond-desc-title').textContent = `${bond.name} (${bond.label})`;
  document.getElementById('bond-desc-text').textContent = bond.desc;
  document.getElementById('bond-status').textContent = "Siap disimulasikan";
  document.getElementById('bond-status').className = "absolute bottom-4 bg-slate-800/80 backdrop-blur border border-slate-600 text-slate-300 px-4 py-2 rounded-full text-xs font-bold tracking-wide";
  
  // Hide geometry initially
  const geomContainer = document.getElementById('geometry-container');
  if (geomContainer) geomContainer.style.display = 'none';

  resetBondAnimation();
}

function resetBondAnimation() {
  simulationState = "idle";
  animProgress = 0;
  movingElectrons = [];
  
  // Initialize render state based on currentBond
  renderAtoms = currentBond.atoms.map((a, i) => {
    // Generate static electrons around the atom
    let electrons = [];
    const count = a.e[0];
    for (let e = 0; e < count; e++) {
      let angle = (Math.PI * 2 / count) * e - Math.PI/2;
      electrons.push({ angle: angle, active: true, isShared: false, originalOwner: i });
    }
    return {
      index: i,
      sym: a.sym,
      targetX: a.x, targetY: a.y,
      currentX: a.x, currentY: a.y, // start at target if idle
      r: a.r,
      color: a.color,
      electrons: electrons,
      charge: 0 // for ionic
    };
  });
}

function playBondAnimation() {
  if (simulationState === "animating") return;
  
  simulationState = "animating";
  animProgress = 0;
  movingElectrons = [];
  document.getElementById('bond-status').textContent = "Proses Reaksi...";
  document.getElementById('bond-status').className = "absolute bottom-4 bg-teal-500/20 backdrop-blur border border-teal-500 text-teal-300 px-4 py-2 rounded-full text-xs font-bold tracking-wide animate-pulse";

  // Pre-calculate animation targets
  if (currentBond.animation === "share") {
    // Covalent: Atoms move closer
    renderAtoms.forEach(a => {
      a.startX = a.currentX;
      a.startY = a.currentY;
      a.targetX = a.currentX * 0.45; // Move towards center (0,0)
      a.targetY = a.currentY * 0.45;
    });
  } else if (currentBond.animation === "transfer") {
    // Ionic: Atoms move slightly closer, electrons fly
    renderAtoms.forEach(a => {
      a.startX = a.currentX;
      a.startY = a.currentY;
      a.targetX = a.currentX * 0.7; // Closer, but not touching
      a.targetY = a.currentY * 0.7;
    });

    // Prepare flying electrons
    if (Array.isArray(currentBond.transferTo)) {
      // Multiple targets (e.g. MgCl2)
      let fromAtom = renderAtoms[currentBond.transferFrom];
      currentBond.transferTo.forEach(targetIdx => {
        let toAtom = renderAtoms[targetIdx];
        let eObj = fromAtom.electrons.find(e => e.active);
        if (eObj) {
          eObj.active = false;
          movingElectrons.push({
            fromAtom: currentBond.transferFrom,
            toAtom: targetIdx,
            startAngle: eObj.angle,
            targetAngle: Math.random() * Math.PI * 2 // will join target shell
          });
        }
      });
    } else {
      // Single target (e.g. NaCl)
      let fromAtom = renderAtoms[currentBond.transferFrom];
      for (let i = 0; i < currentBond.transferCount; i++) {
        let eObj = fromAtom.electrons.find(e => e.active);
        if (eObj) {
          eObj.active = false;
          movingElectrons.push({
            fromAtom: currentBond.transferFrom,
            toAtom: currentBond.transferTo,
            startAngle: eObj.angle,
            targetAngle: Math.random() * Math.PI * 2
          });
        }
      }
    }
  }
}

// ── Render Loop ──
function drawBondLoop() {
  if (!bondCtx) return;
  bondCtx.clearRect(0, 0, bondW, bondH);
  
  const cx = bondW / 2;
  const cy = bondH / 2 + 20;

  // Update Animation Progress
  if (simulationState === "animating") {
    animProgress += 0.01;
    if (animProgress >= 1) {
      animProgress = 1;
      simulationState = "done";
      document.getElementById('bond-status').textContent = "Ikatan Terbentuk!";
      document.getElementById('bond-status').className = "absolute bottom-4 bg-emerald-500/20 backdrop-blur border border-emerald-500 text-emerald-400 px-4 py-2 rounded-full text-xs font-bold tracking-wide";
      
      // Show Geometry
      const geomContainer = document.getElementById('geometry-container');
      const geomBadge = document.getElementById('bond-geometry-badge');
      if (geomContainer && geomBadge && currentBond.geometry) {
        geomBadge.textContent = currentBond.geometry;
        geomContainer.style.display = 'flex';
      }
      
      // Finalize Ionic charges and electron arrays
      if (currentBond.animation === "transfer") {
        movingElectrons.forEach(me => {
          renderAtoms[me.toAtom].electrons.push({ angle: me.targetAngle, active: true, isShared: false, originalOwner: me.fromAtom });
        });
        
        // Assign charges based on definition
        if (currentBond.charges) {
          Object.keys(currentBond.charges).forEach(idx => {
            renderAtoms[idx].charge = currentBond.charges[idx];
          });
        }
      }
    }
  }

  // Easing function
  const easeInOutCubic = t => t < .5 ? 4 * t * t * t : (t - 1) * (2 * t - 2) * (2 * t - 2) + 1;
  const p = easeInOutCubic(animProgress);

  // Draw Atoms
  renderAtoms.forEach(a => {
    // Interpolate position
    if (simulationState === "animating") {
      a.currentX = a.startX + (a.targetX - a.startX) * p;
      a.currentY = a.startY + (a.targetY - a.startY) * p;
    }

    const ax = cx + a.currentX;
    const ay = cy + a.currentY;

    // Outer Shell (orbit)
    bondCtx.beginPath();
    bondCtx.arc(ax, ay, a.r + 25, 0, Math.PI * 2);
    bondCtx.strokeStyle = "rgba(255, 255, 255, 0.1)";
    bondCtx.lineWidth = 2;
    if (simulationState === "done" && currentBond.animation === "share") {
      bondCtx.strokeStyle = "rgba(20, 184, 166, 0.3)"; // teal glow for shared orbits
    }
    bondCtx.stroke();

    // Nucleus
    bondCtx.beginPath();
    bondCtx.arc(ax, ay, a.r, 0, Math.PI * 2);
    // Nucleus gradient
    const grad = bondCtx.createRadialGradient(ax-a.r*0.3, ay-a.r*0.3, a.r*0.1, ax, ay, a.r);
    grad.addColorStop(0, "#ffffff");
    grad.addColorStop(0.3, a.color);
    grad.addColorStop(1, "#000000");
    bondCtx.fillStyle = grad;
    bondCtx.fill();
    
    // Atom Symbol
    bondCtx.fillStyle = "#ffffff";
    bondCtx.font = "bold 20px 'Inter', sans-serif";
    bondCtx.textAlign = "center";
    bondCtx.textBaseline = "middle";
    bondCtx.fillText(a.sym, ax, ay);

    // Charge indicator (Ionic)
    if (a.charge !== 0 && simulationState === "done") {
      bondCtx.fillStyle = "rgba(0,0,0,0.6)";
      bondCtx.beginPath();
      bondCtx.arc(ax + a.r - 5, ay - a.r + 5, 14, 0, Math.PI*2);
      bondCtx.fill();
      bondCtx.fillStyle = a.charge.includes('-') ? "#fb7185" : "#34d399";
      bondCtx.font = "bold 14px 'Inter', sans-serif";
      bondCtx.fillText(a.charge, ax + a.r - 5, ay - a.r + 6);
    }

    // Static/Attached Electrons
    a.electrons.forEach(e => {
      if (!e.active) return;
      
      // Animate the electron so it orbits the atom
      e.angle -= 0.02;
      
      let ex = ax + Math.cos(e.angle) * (a.r + 25);
      let ey = ay + Math.sin(e.angle) * (a.r + 25);
      
      let eColor = renderAtoms[e.originalOwner] ? renderAtoms[e.originalOwner].color : "#fcd34d";
      drawElectron(ex, ey, eColor);
    });
  });

  // Draw Flying Electrons (Ionic)
  if (simulationState === "animating" && currentBond.animation === "transfer") {
    movingElectrons.forEach(me => {
      const fromA = renderAtoms[me.fromAtom];
      const toA = renderAtoms[me.toAtom];
      
      // Start pos
      const sx = cx + fromA.startX + Math.cos(me.startAngle) * (fromA.r + 25);
      const sy = cy + fromA.startY + Math.sin(me.startAngle) * (fromA.r + 25);
      
      // Target pos
      const tx = cx + toA.targetX + Math.cos(me.targetAngle) * (toA.r + 25);
      const ty = cy + toA.targetY + Math.sin(me.targetAngle) * (toA.r + 25);

      // Arc path
      const ex = sx + (tx - sx) * p;
      const ey = sy + (ty - sy) * p - Math.sin(p * Math.PI) * 50; // leap arc
      
      let flyColor = renderAtoms[me.fromAtom] ? renderAtoms[me.fromAtom].color : "#fcd34d";
      drawElectron(ex, ey, flyColor, true); // flying electron glows
    });
  }

  // Draw Covalent Shared Region
  if (currentBond.animation === "share" && animProgress > 0) {
    currentBond.sharePairs.forEach(pair => {
      const a1 = renderAtoms[pair.a1];
      const a2 = renderAtoms[pair.a2];
      
      const ax1 = cx + a1.currentX; const ay1 = cy + a1.currentY;
      const ax2 = cx + a2.currentX; const ay2 = cy + a2.currentY;

      // Draw dashed bond line
      bondCtx.beginPath();
      bondCtx.moveTo(ax1, ay1);
      bondCtx.lineTo(ax2, ay2);
      bondCtx.strokeStyle = `rgba(20, 184, 166, ${p * 0.5})`;
      bondCtx.lineWidth = 14;
      bondCtx.lineCap = "round";
      bondCtx.setLineDash([5, 10]);
      bondCtx.stroke();
      bondCtx.setLineDash([]);

      // Draw shared electrons in the middle
      const midX = (ax1 + ax2) / 2;
      const midY = (ay1 + ay2) / 2;
      const sharedTime = Date.now() / 200; // Time variable for shared orbit

      for (let i = 0; i < pair.count; i++) {
        const offset = (i - (pair.count - 1) / 2) * 16;
        bondCtx.globalAlpha = p;
        
        // Shared electrons tightly orbit around the bond axis
        const orbitX1 = midX - 8 + Math.cos(sharedTime + i*Math.PI/2) * 4;
        const orbitY1 = midY + offset + Math.sin(sharedTime + i*Math.PI/2) * 4;
        
        const orbitX2 = midX + 8 + Math.cos(sharedTime + i*Math.PI/2 + Math.PI) * 4;
        const orbitY2 = midY + offset + Math.sin(sharedTime + i*Math.PI/2 + Math.PI) * 4;

        drawElectron(orbitX1, orbitY1, "#fcd34d", true);
        drawElectron(orbitX2, orbitY2, "#38bdf8", true);
        bondCtx.globalAlpha = 1.0;
      }
    });
  }

  bondAnimFrame = requestAnimationFrame(drawBondLoop);
}

function drawElectron(x, y, baseColor, glow = false) {
  bondCtx.beginPath();
  bondCtx.arc(x, y, 5, 0, Math.PI * 2);
  bondCtx.fillStyle = baseColor;
  if (glow) {
    bondCtx.shadowColor = baseColor;
    bondCtx.shadowBlur = 10;
  }
  bondCtx.fill();
  bondCtx.shadowBlur = 0;
}
