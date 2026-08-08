<?php

namespace Database\Seeders;

use App\Models\Materi;
use App\Models\User;
use Illuminate\Database\Seeder;

class MateriSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('role', 'guru')->first();
        $guruId = $guru ? $guru->id : 1;

        $materis = [
            // ==========================================
            // ── KELAS 10 (FASE E / SEMESTER 1 & 2) ──
            // ==========================================
            [
                'slug'         => 'teori-atom',
                'judul'        => 'Teori & Struktur Atom',
                'kelas'        => '10',
                'icon'         => '⚛️',
                'color'        => 'from-blue-600 to-indigo-700',
                'simulasi_key' => 'atom-visualizer',
                'video_url'    => 'https://www.youtube.com/watch?v=ABJjRldplC4',
                'videos'       => [
                    [
                        'judul' => '1. Pengenalan Struktur Atom & Partikel Dasar (Proton, Elektron, Neutron)',
                        'url'   => 'https://www.youtube.com/watch?v=ABJjRldplC4'
                    ],
                    [
                        'judul' => '2. Konfigurasi Elektron & Diagram Tingkat Energi Orbital',
                        'url'   => 'https://www.youtube.com/watch?v=cpBb2bgFO6I'
                    ],
                    [
                        'judul' => '3. Percobaan Hamburan Sinar Alfa Rutherford & Inti Atom',
                        'url'   => 'https://www.youtube.com/watch?v=dNp-vP17asI'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Struktur atom, partikel subatom (proton, neutron, elektron), konfigurasi orbital elektron, bilangan kuantum, dan perkembangan model atom dari Dalton hingga Mekanika Kuantum.',
                'sub'          => [
                    'Perkembangan Model Atom (Dalton, Thomson, Rutherford, Bohr, Kuantum)',
                    'Partikel Subatom: Proton, Neutron, dan Elektron',
                    'Nomor Atom (Z) & Nomor Massa (A)',
                    'Isotop, Isobar, dan Isoton',
                    'Konfigurasi Elektron & Diagram Orbital (Aufbau, Hund, Pauli)',
                    'Bilangan Kuantum (Utama n, Azimut l, Magnetik m, Spin s)',
                ],
                'sections'     => [
                    [
                        'icon'  => '🔬',
                        'judul' => '1. Perkembangan Model Atom',
                        'isi'   => '<div class="space-y-3 leading-relaxed" style="color:#a5a3c4;">
<p><strong style="color:#f1f0ff;">• John Dalton (1803):</strong> Atom adalah partikel terkecil yang tidak dapat dibagi lagi, diibaratkan seperti bola pejal yang tidak bermuatan.</p>
<p><strong style="color:#f1f0ff;">• J.J. Thomson (1897):</strong> Menemukan elektron lewat eksperimen tabung sinar katode. Model atom diibaratkan roti kismis (muatan positif bermandikan elektron tersebar merata).</p>
<p><strong style="color:#f1f0ff;">• Ernest Rutherford (1911):</strong> Percobaan penembakan lempeng emas tipis dengan sinar alfa membuktikan adanya inti atom (nukleus) yang pejal, bermuatan positif, dikelilingi elektron pada ruang hampa.</p>
<p><strong style="color:#f1f0ff;">• Niels Bohr (1913):</strong> Elektron mengelilingi inti pada lintasan melingkar stasioner dengan tingkat energi tertentu (n=1, 2, 3...). Elektron dapat berpindah orbit dengan menyerap atau memancarkan energi foton (kuantum).</p>
<p><strong style="color:#f1f0ff;">• Mekanika Kuantum (Schrödinger & Heisenberg):</strong> Kedudukan elektron tidak dapat dipastikan lintasannya (Asas Ketidakpastian), melainkan berada dalam ruang kebolehjadian menemukan elektron yang disebut <em>orbital</em>.</p>
</div>',
                    ],
                    [
                        'icon'  => '⚛️',
                        'judul' => '2. Partikel Subatom & Notasi Atom',
                        'isi'   => '<p class="mb-3" style="color:#a5a3c4;">Atom netral terdiri atas tiga partikel dasar utama:</p>
<div class="grid sm:grid-cols-3 gap-3 mb-4 text-sm">
  <div class="p-3.5 rounded-xl" style="background:rgba(99,102,241,0.1);border:1px solid rgba(99,102,241,0.25);">
    <div class="font-bold" style="color:#818cf8;">Proton (p⁺)</div>
    <div class="text-xs mt-1" style="color:#cbd5e1;">Muatan: +1<br>Massa: ~1 sma (Inti)</div>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(45,212,191,0.1);border:1px solid rgba(45,212,191,0.25);">
    <div class="font-bold" style="color:#2dd4bf;">Neutron (n⁰)</div>
    <div class="text-xs mt-1" style="color:#cbd5e1;">Muatan: 0 (Netral)<br>Massa: ~1 sma (Inti)</div>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(244,63,94,0.1);border:1px solid rgba(244,63,94,0.25);">
    <div class="font-bold" style="color:#fb7185;">Elektron (e⁻)</div>
    <div class="text-xs mt-1" style="color:#cbd5e1;">Muatan: -1<br>Massa: ~1/1836 sma (Kulit)</div>
  </div>
</div>
<div class="p-4 rounded-xl font-mono text-sm space-y-1.5" style="background:rgba(20,20,50,0.5);border:1px solid rgba(120,120,255,0.15);">
  <div class="font-bold text-base" style="color:#f1f0ff;">Notasi Lambang Atom: <sub>Z</sub><sup>A</sup>X</div>
  <div style="color:#a5a3c4;">• <strong style="color:#818cf8;">Z (Nomor Atom)</strong> = Jumlah Proton = Jumlah Elektron (pada atom netral)</div>
  <div style="color:#a5a3c4;">• <strong style="color:#2dd4bf;">A (Nomor Massa)</strong> = Jumlah Proton + Jumlah Neutron</div>
  <div style="color:#a5a3c4;">• <strong style="color:#fb7185;">Jumlah Neutron</strong> = A − Z</div>
</div>',
                    ],
                    [
                        'icon'  => '📊',
                        'judul' => '3. Konfigurasi Elektron & Bilangan Kuantum',
                        'isi'   => '<div class="space-y-3 text-sm leading-relaxed" style="color:#a5a3c4;">
<p><strong style="color:#f1f0ff;">1. Prinsip Aufbau:</strong> Pengisian elektron dimulai dari orbital tingkat energi terendah ke tingkat energi lebih tinggi (1s → 2s → 2p → 3s → 3p → 4s → 3d → 4p → 5s ...).</p>
<p><strong style="color:#f1f0ff;">2. Kaidah Hund:</strong> Pada orbital yang berenergi sama (misal subkulit 2p), pengisian elektron dilakukan satu per satu dengan spin sejajar terlebih dahulu sebelum berpasangan.</p>
<p><strong style="color:#f1f0ff;">3. Larangan Pauli:</strong> Tidak ada dua elektron dalam satu atom yang memiliki keempat bilangan kuantum yang sama (maksimal 2 elektron per orbital dengan spin berlawanan ↑↓).</p>
<div class="p-3.5 rounded-xl text-xs font-mono" style="background:rgba(255,255,255,0.03);border:1px solid rgba(120,120,255,0.2);">
  <strong style="color:#2dd4bf;">Bilangan Kuantum:</strong><br>
  • n (Utama): Tingkat energi / kulit (1, 2, 3, ...)<br>
  • l (Azimut): Bentuk orbital (s=0, p=1, d=2, f=3)<br>
  • m (Magnetik): Orientasi ruang (-l s.d. +l)<br>
  • s (Spin): Arah rotasi elektron (+½ atau -½)
</div>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'sistem-periodik',
                'judul'        => 'Sistem Periodik Unsur',
                'kelas'        => '10',
                'icon'         => '📊',
                'color'        => 'from-cyan-600 to-blue-700',
                'simulasi_key' => 'periodic-table',
                'video_url'    => 'https://www.youtube.com/watch?v=0RRVV4Diomg',
                'videos'       => [
                    [
                        'judul' => '1. Menjelajahi Tabel Periodik 118 Unsur & Golongan Utama',
                        'url'   => 'https://www.youtube.com/watch?v=0RRVV4Diomg'
                    ],
                    [
                        'judul' => '2. Sifat Keperiodikan: Jari-Jari Atom & Keelektronegatifan',
                        'url'   => 'https://www.youtube.com/watch?v=hePb00CqvP0'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Pengelompokan 118 unsur kimia berdasarkan susunan nomor atom, golongan (1-18), periode (1-7), lantanida, aktinida, dan sifat keperiodikan unsur.',
                'sub'          => [
                    'Sejarah Tabel Periodik (Dobereiner, Newlands, Mendeleev, Moseley)',
                    'Golongan (Utama A & Transisi B) & Periode (1-7)',
                    'Sifat Keperiodikan: Jari-Jari Atom, Energi Ionisasi, Keelektronegatifan, Afinitas Elektron',
                    'Sifat Logam, Nonlogam, dan Metaloid',
                ],
                'sections'     => [
                    [
                        'icon'  => '📊',
                        'judul' => '1. Struktur 118 Unsur & Blok Subkulit (s, p, d, f)',
                        'isi'   => '<p class="mb-3" style="color:#a5a3c4;">Tabel periodik modern (Henry Moseley) disusun berdasarkan kenaikan nomor atom dan kemiripan sifat fisis serta kimiawi:</p>
<ul class="space-y-2 text-sm pl-4 list-disc" style="color:#a5a3c4;">
  <li><strong style="color:#f1f0ff;">Blok s (Golongan IA & IIA):</strong> Logam Alkali (kecuali H) dan Logam Alkali Tanah. Sangat reaktif dan elektropositif.</li>
  <li><strong style="color:#f1f0ff;">Blok p (Golongan IIIA s.d. VIIIA):</strong> Nonlogam, Halogen (VIIA), dan Gas Mulia (VIIIA yang sangat stabil dengan konfigurasi oktet).</li>
  <li><strong style="color:#f1f0ff;">Blok d (Golongan IB s.d. VIIIB):</strong> Logam Transisi dengan bilangan oksidasi bervariasi dan membentuk senyawa berwarna.</li>
  <li><strong style="color:#f1f0ff;">Blok f (Deret Bawah):</strong> Lantanida (Z=57–71) dan Aktinida (Z=89–103) yang bersifat radioaktif.</li>
</ul>',
                    ],
                    [
                        'icon'  => '📉',
                        'judul' => '2. Sifat Keperiodikan Unsur Kimia',
                        'isi'   => '<div class="space-y-3 text-sm">
  <div class="p-3.5 rounded-xl" style="background:rgba(45,212,191,0.08);border:1px solid rgba(45,212,191,0.25);">
    <strong style="color:#2dd4bf;">1. Jari-Jari Atom:</strong> <span style="color:#cbd5e1;">Jarak dari inti atom ke orbital elektron terluar. Dalam satu golongan (atas ke bawah) semakin BESAR karena jumlah kulit bertambah. Dalam satu periode (kiri ke kanan) semakin KECIL karena muatan inti bertambah kuat menarik elektron.</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);">
    <strong style="color:#fbbf24;">2. Energi Ionisasi (EI):</strong> <span style="color:#cbd5e1;">Energi minimal yang dibutuhkan untuk melepaskan 1 elektron terluar dari atom gas netral. Dari kiri ke kanan makin BESAR, dari atas ke bawah makin KECIL.</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);">
    <strong style="color:#818cf8;">3. Keelektronegatifan:</strong> <span style="color:#cbd5e1;">Kemampuan atom menarik elektron ikatan ke arah dirinya. Fluorin (F) memiliki keelektronegatifan terbesar (4,0).</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(244,63,94,0.08);border:1px solid rgba(244,63,94,0.25);">
    <strong style="color:#fb7185;">4. Afinitas Elektron:</strong> <span style="color:#cbd5e1;">Besarnya energi yang dilepas atau diserap ketika suatu atom gas netral menerima elektron membentuk ion negatif.</span>
  </div>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'ikatan-kimia',
                'judul'        => 'Ikatan Kimia & Gaya Antarmolekul',
                'kelas'        => '10',
                'icon'         => '🔗',
                'color'        => 'from-purple-600 to-pink-600',
                'simulasi_key' => 'bonding-builder',
                'video_url'    => 'https://www.youtube.com/watch?v=Qf07-8Jhhpc',
                'videos'       => [
                    [
                        'judul' => '1. Ikatan Ionik vs Ikatan Kovalen: Pembentukan & Karakteristik',
                        'url'   => 'https://www.youtube.com/watch?v=Qf07-8Jhhpc'
                    ],
                    [
                        'judul' => '2. Ikatan Kovalen Koordinasi & Geometri Molekul',
                        'url'   => 'https://www.youtube.com/watch?v=Ulmgf02iZFU'
                    ],
                    [
                        'judul' => '3. Gaya Antar Molekul: Ikatan Hidrogen & Gaya Van der Waals',
                        'url'   => 'https://www.youtube.com/watch?v=q6gO9tFzY10'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Mekanisme penggabungan atom untuk mencapai kestabilan (kaidah oktet & duplet) melalui ikatan ionik, kovalen tunggal/rangkap/koordinasi, ikatan logam, serta pengaruh gaya antarmolekul.',
                'sub'          => [
                    'Kaidah Oktet (8 elektron) & Duplet (2 elektron)',
                    'Ikatan Ionik (Transfer elektron antara logam dan non-logam)',
                    'Ikatan Kovalen (Tunggal, Rangkap 2, Rangkap 3, Koordinasi)',
                    'Ikatan Logam (Model Lautan Elektron)',
                    'Kepolaran Senyawa & Momen Dipol',
                    'Gaya Antarmolekul: London, Dipol-Dipol, dan Ikatan Hidrogen',
                ],
                'sections'     => [
                    [
                        'icon'  => '🧱',
                        'judul' => '1. Ikatan Ionik (Serah Terima Elektron)',
                        'isi'   => '<p class="mb-2" style="color:#a5a3c4;">Terjadi akibat gaya tarik elektrostatis (Coulomb) antara kation logam (melepas elektron) dan anion non-logam (menerima elektron).</p>
<div class="p-3.5 rounded-xl font-mono text-sm space-y-1" style="background:rgba(20,20,50,0.5);border:1px solid rgba(120,120,255,0.15);color:#2dd4bf;">
  <div>Na (2.8.1) → Na⁺ (2.8) + e⁻  [Kation]</div>
  <div>Cl (2.8.7) + e⁻ → Cl⁻ (2.8.8) [Anion]</div>
  <div class="font-bold text-white pt-1">Reaksi Total: Na⁺ + Cl⁻ → NaCl (Kisi Kristal Garam)</div>
</div>
<p class="mt-3 text-xs" style="color:#a5a3c4;">Sifat senyawa ion: Titik leleh & didih sangat tinggi, rapuh, menghantarkan listrik dalam fase lelehan dan larutan.</p>',
                    ],
                    [
                        'icon'  => '🤝',
                        'judul' => '2. Ikatan Kovalen & Bentuk Molekul',
                        'isi'   => '<p class="mb-3" style="color:#a5a3c4;">Terjadi akibat pemakaian bersama pasangan elektron ikatan (PEI) oleh sesama atom non-logam:</p>
<ul class="space-y-2 text-sm pl-4 list-disc" style="color:#a5a3c4;">
  <li><strong style="color:#f1f0ff;">Kovalen Tunggal (1 pasang):</strong> Contoh: H₂, HCl, CH₄, H₂O.</li>
  <li><strong style="color:#f1f0ff;">Kovalen Rangkap Dua (2 pasang):</strong> Contoh: O₂, CO₂.</li>
  <li><strong style="color:#f1f0ff;">Kovalen Rangkap Tiga (3 pasang):</strong> Contoh: N₂, C₂H₂ (sangat kuat).</li>
  <li><strong style="color:#f1f0ff;">Kovalen Koordinasi:</strong> Pasangan elektron hanya disumbangkan oleh 1 atom (contoh: NH₄⁺, SO₃, H₃O⁺).</li>
</ul>',
                    ],
                    [
                        'icon'  => '💧',
                        'judul' => '3. Gaya Antarmolekul & Ikatan Hidrogen',
                        'isi'   => '<div class="space-y-2.5 text-sm" style="color:#a5a3c4;">
<p><strong style="color:#818cf8;">• Gaya London / Dispersi:</strong> Gaya tarik dipol sesaat antar molekul nonpolar (contoh: antar gas mulia, O₂, CH₄).</p>
<p><strong style="color:#2dd4bf;">• Gaya Dipol-Dipol:</strong> Gaya tarik antar molekul polar permanen (contoh: HCl, HBr).</p>
<p><strong style="color:#fb7185;">• Ikatan Hidrogen:</strong> Ikatan antarmolekul yang sangat kuat antara atom H dengan atom yang sangat elektronegatif berkuran kecil yaitu <strong>F, O, N</strong> (contoh: H₂O, HF, NH₃). Menyebabkan titik didih air (100°C) jauh lebih tinggi dibanding hidrida segolongannya.</p>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'stoikiometri',
                'judul'        => 'Stoikiometri & Hukum Dasar Kimia',
                'kelas'        => '10',
                'icon'         => '🧮',
                'color'        => 'from-emerald-600 to-teal-700',
                'simulasi_key' => 'stoichiometry-calc',
                'video_url'    => 'https://www.youtube.com/watch?v=xDs9c9YQXlY',
                'videos'       => [
                    [
                        'judul' => '1. Konsep Mol & Jembatan Perhitungan Kimia Lengkap',
                        'url'   => 'https://www.youtube.com/watch?v=xDs9c9YQXlY'
                    ],
                    [
                        'judul' => '2. Menentukan Pereaksi Pembatas & Rumus Empiris',
                        'url'   => 'https://www.youtube.com/watch?v=6r2o-G89m6M'
                    ],
                    [
                        'judul' => '3. Hukum Dasar Kimia (Lavoisier, Proust, Dalton, Gay-Lussac)',
                        'url'   => 'https://www.youtube.com/watch?v=5V9wU4rQy0A'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Perhitungan kuantitatif zat kimia: hukum dasar kimia, konsep mol (n), massa molar (Mr), volume molar gas STP/RTP, rumus empiris, rumus molekul, dan pereaksi pembatas.',
                'sub'          => [
                    'Hukum Kekekalan Massa (Lavoisier) & Perbandingan Tetap (Proust)',
                    'Hukum Perbandingan Berganda (Dalton) & Perbandingan Volume (Gay-Lussac)',
                    'Hipotesis Avogadro (V₁/n₁ = V₂/n₂)',
                    'Konsep Mol (n = gram / Mr)',
                    'Jumlah Partikel (N = n × 6,02 × 10²³)',
                    'Volume Gas pada Keadaan STP (22,4 L/mol) & RTP (24 L/mol)',
                    'Pereaksi Pembatas & Kadar Kemurnian Zat',
                ],
                'sections'     => [
                    [
                        'icon'  => '🧮',
                        'judul' => '1. Jembatan Konsep Mol (Rumus Inti)',
                        'isi'   => '<div class="grid sm:grid-cols-2 gap-3 text-sm font-mono">
  <div class="p-3.5 rounded-xl" style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);">
    <strong style="color:#818cf8;">Massa (Gram):</strong><br><span style="color:#f1f0ff;">n = Massa / Mr</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(45,212,191,0.08);border:1px solid rgba(45,212,191,0.25);">
    <strong style="color:#2dd4bf;">Jumlah Partikel (N):</strong><br><span style="color:#f1f0ff;">N = n × 6,022 × 10²³ partikel</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);">
    <strong style="color:#fbbf24;">Volume STP (0°C, 1 atm):</strong><br><span style="color:#f1f0ff;">V = n × 22,4 Liter</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(244,63,94,0.08);border:1px solid rgba(244,63,94,0.25);">
    <strong style="color:#fb7185;">Molaritas Larutan (M):</strong><br><span style="color:#f1f0ff;">M = n / Volume (L)</span>
  </div>
</div>',
                    ],
                    [
                        'icon'  => '⚖️',
                        'judul' => '2. Pereaksi Pembatas (Limiting Reagent)',
                        'isi'   => '<p class="mb-2" style="color:#a5a3c4;">Pereaksi pembatas adalah zat pereaksi yang habis bereaksi terlebih dahulu dan membatasi jumlah produk yang terbentuk.</p>
<div class="p-3.5 rounded-xl text-sm leading-relaxed" style="background:rgba(255,255,255,0.03);border:1px solid rgba(120,120,255,0.2);color:#cbd5e1;">
  <strong style="color:#38bdf8;">Langkah Menentukan Pereaksi Pembatas:</strong><br>
  1. Ubah semua zat yang diketahui ke dalam satuan <strong>Mol</strong>.<br>
  2. Bagi jumlah mol masing-masing zat dengan <strong>koefisien reaksinya</strong>.<br>
  3. Zat dengan hasil bagi <strong>paling kecil</strong> adalah Pereaksi Pembatas (habis bereaksi).
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'larutan-elektrolit',
                'judul'        => 'Larutan Elektrolit & Redoks',
                'kelas'        => '10',
                'icon'         => '⚡',
                'color'        => 'from-amber-600 to-yellow-600',
                'simulasi_key' => 'electrolyte-sim',
                'video_url'    => 'https://www.youtube.com/watch?v=2Juem0lcifE',
                'videos'       => [
                    [
                        'judul' => '1. Uji Daya Hantar Listrik Larutan Elektrolit & Non-Elektrolit',
                        'url'   => 'https://www.youtube.com/watch?v=2Juem0lcifE'
                    ],
                    [
                        'judul' => '2. Konsep Penentuan Bilangan Oksidasi (Biloks)',
                        'url'   => 'https://www.youtube.com/watch?v=iv_84S_FboA'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Daya hantar listrik larutan, derajat ionisasi (α), reaksi disosiasi elektrolit kuat, lemah, non-elektrolit, konsep bilangan oksidasi (biloks), dan tata nama senyawa anorganik.',
                'sub'          => [
                    'Pengertian Larutan Elektrolit Kuat, Lemah, dan Non-Elektrolit',
                    'Derajat Ionisasi (α = jumlah mol terion / mol mula-mula)',
                    'Reaksi Ionisasi Senyawa Asam, Basa, dan Garam',
                    'Aturan Penentuan Bilangan Oksidasi (Biloks)',
                    'Reaksi Oksidasi, Reduksi, Oksidator, dan Reduktor',
                    'Tata Nama Senyawa Biner & Poliatomik IUPAC',
                ],
                'sections'     => [
                    [
                        'icon'  => '💡',
                        'judul' => '1. Klasifikasi Larutan Elektrolit',
                        'isi'   => '<div class="space-y-3 text-sm">
  <div class="p-3.5 rounded-xl" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.25);">
    <strong style="color:#34d399;">1. Elektrolit Kuat (α = 1):</strong> <span style="color:#cbd5e1;">Terionisasi sempurna menjadi ion-ion bebas. Lampu uji menyala terang, gelembung gas banyak. Contoh: HCl, H₂SO₄, HNO₃, NaOH, KOH, NaCl.</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);">
    <strong style="color:#fbbf24;">2. Elektrolit Lemah (0 < α < 1):</strong> <span style="color:#cbd5e1;">Terionisasi sebagian. Lampu redup atau padam, gelembung gas sedikit. Contoh: CH₃COOH, HF, NH₄OH, H₂CO₃.</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(244,63,94,0.08);border:1px solid rgba(244,63,94,0.25);">
    <strong style="color:#fb7185;">3. Non-Elektrolit (α = 0):</strong> <span style="color:#cbd5e1;">Tidak terionisasi (tetap dalam bentuk molekul). Lampu padam, tidak ada gelembung. Contoh: Urea (CO(NH₂)₂), Glukosa (C₆H₁₂O₆), Sukrosa, Alkohol (C₂H₅OH).</span>
  </div>
</div>',
                    ],
                ],
            ],

            // ==========================================
            // ── KELAS 11 (FASE F / SEMESTER 1 & 2) ──
            // ==========================================
            [
                'slug'         => 'termokimia',
                'judul'        => 'Termokimia',
                'kelas'        => '11',
                'icon'         => '🔥',
                'color'        => 'from-orange-600 to-red-700',
                'simulasi_key' => 'thermo-sim',
                'video_url'    => 'https://www.youtube.com/watch?v=8m_FCoyhL4c',
                'videos'       => [
                    [
                        'judul' => '1. Termokimia: Reaksi Eksoterm, Endoterm & Kalorimeter',
                        'url'   => 'https://www.youtube.com/watch?v=8m_FCoyhL4c'
                    ],
                    [
                        'judul' => '2. Menghitung Perubahan Entalpi (ΔH) Menggunakan Hukum Hess & Energi Ikatan',
                        'url'   => 'https://www.youtube.com/watch?v=7qOF_uFhQnE'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Energetika kimia: sistem dan lingkungan, entalpi reaksi eksoterm & endoterm, kalorimetri (q = mcΔT), entalpi standar (ΔHf°, ΔHd°, ΔHc°), hukum Hess, dan energi ikatan rata-rata.',
                'sub'          => [
                    'Sistem Terbuka, Tertutup, dan Terisolasi',
                    'Reaksi Eksoterm (ΔH < 0, melepas kalor) & Endoterm (ΔH > 0, menyerap kalor)',
                    'Persamaan Termokimia & Diagram Tingkat Energi',
                    'Kalorimetri: q = m · c · ΔT dan C · ΔT',
                    'Hukum Hess (Perubahan Entalpi Penjumlahan Reaksi)',
                    'Penentuan ΔH dari Data Entalpi Pembentukan Standar (ΔH = ΣΔHf° produk − ΣΔHf° reaktan)',
                    'Penentuan ΔH dari Energi Ikatan Rata-Rata (ΔH = ΣPemutusan Kiri − ΣPembentukan Kanan)',
                ],
                'sections'     => [
                    [
                        'icon'  => '🔥',
                        'judul' => '1. Eksoterm vs Endoterm',
                        'isi'   => '<div class="grid sm:grid-cols-2 gap-3 text-sm">
  <div class="p-3.5 rounded-xl" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);">
    <strong style="color:#f87171;">Eksoterm (ΔH = -):</strong><br>
    <span style="color:#cbd5e1;">Kalor berpindah dari Sistem ke Lingkungan. Suhu lingkungan NAIK. Entalpi produk lebih kecil dari reaktan (Hp < Hr).</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(45,212,191,0.1);border:1px solid rgba(45,212,191,0.25);">
    <strong style="color:#2dd4bf;">Endoterm (ΔH = +):</strong><br>
    <span style="color:#cbd5e1;">Kalor berpindah dari Lingkungan ke Sistem. Suhu lingkungan TURUN. Entalpi produk lebih besar dari reaktan (Hp > Hr).</span>
  </div>
</div>',
                    ],
                    [
                        'icon'  => '📐',
                        'judul' => '2. Metode Penentuan Nilai ΔH',
                        'isi'   => '<div class="space-y-3 text-sm font-mono">
  <div class="p-3 rounded-xl" style="background:rgba(20,20,50,0.5);border:1px solid rgba(120,120,255,0.2);color:#cbd5e1;">
    <strong style="color:#818cf8;">1. Kalorimetri:</strong><br>
    q_reaksi = −(q_larutan + q_kalorimeter) = −(m·c·ΔT + C·ΔT)<br>
    ΔH = q_reaksi / n (mol)
  </div>
  <div class="p-3 rounded-xl" style="background:rgba(20,20,50,0.5);border:1px solid rgba(120,120,255,0.2);color:#cbd5e1;">
    <strong style="color:#34d399;">2. Berdasarkan Data ΔHf°:</strong><br>
    ΔH_reaksi = Σ (n × ΔHf° Produk/Kanan) − Σ (m × ΔHf° Reaktan/Kiri)
  </div>
  <div class="p-3 rounded-xl" style="background:rgba(20,20,50,0.5);border:1px solid rgba(120,120,255,0.2);color:#cbd5e1;">
    <strong style="color:#fbbf24;">3. Berdasarkan Energi Ikatan:</strong><br>
    ΔH = Σ Energi Pemutusan Ikatan (Kiri) − Σ Energi Pembentukan Ikatan (Kanan)
  </div>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'laju-reaksi',
                'judul'        => 'Laju Reaksi & Teori Tumbukan',
                'kelas'        => '11',
                'icon'         => '⚡',
                'color'        => 'from-amber-500 to-yellow-600',
                'simulasi_key' => 'kinetics-sim',
                'video_url'    => 'https://www.youtube.com/watch?v=7qOF_uFhQnE',
                'videos'       => [
                    [
                        'judul' => '1. Teori Tumbukan & Faktor-Faktor yang Mempengaruhi Laju Reaksi',
                        'url'   => 'https://www.youtube.com/watch?v=7qOF_uFhQnE'
                    ],
                    [
                        'judul' => '2. Cara Menentukan Persamaan Laju & Orde Reaksi dari Data Eksperimen',
                        'url'   => 'https://www.youtube.com/watch?v=8m_FCoyhL4c'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Kecepatan perubahan konsentrasi pereaksi/produk tiap satuan waktu, teori tumbukan efektif, energi aktivasi (Ea), faktor yang mempengaruhi laju, persamaan laju (v = k[A]^m[B]^n), dan penentuan orde reaksi.',
                'sub'          => [
                    'Pengertian Laju Reaksi (v = −d[R]/dt = +d[P]/dt)',
                    'Teori Tumbukan Efektif & Energi Aktivasi (Ea)',
                    'Faktor Laju Reaksi: Konsentrasi, Luas Permukaan, Suhu, dan Katalis',
                    'Persamaan Laju Reaksi & Konstanta Laju (k)',
                    'Grafik Orde Reaksi Nol, Satu, dan Dua',
                    'Pengaruh Kenaikan Suhu: Rumus v₂ = v₁ · (Δv)^(ΔT/T₀)',
                ],
                'sections'     => [
                    [
                        'icon'  => '💥',
                        'judul' => '1. Empat Faktor yang Mempengaruhi Laju Reaksi',
                        'isi'   => '<div class="grid sm:grid-cols-2 gap-3 text-sm">
  <div class="p-3.5 rounded-xl" style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);">
    <strong style="color:#818cf8;">1. Konsentrasi:</strong><br><span style="color:#cbd5e1;">Makin pekat larutan, makin rapat partikel sehingga frekuensi tumbukan efektif meningkat.</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(45,212,191,0.08);border:1px solid rgba(45,212,191,0.25);">
    <strong style="color:#2dd4bf;">2. Luas Permukaan:</strong><br><span style="color:#cbd5e1;">Bentuk serbuk bereaksi lebih cepat dibanding bongkahan karena bidang sentuh partikel lebih luas.</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);">
    <strong style="color:#fbbf24;">3. Suhu:</strong><br><span style="color:#cbd5e1;">Menaikkan suhu memperbesar energi kinetik partikel sehingga partikel bergerak lebih cepat dan melampaui Ea.</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(244,63,94,0.08);border:1px solid rgba(244,63,94,0.25);">
    <strong style="color:#fb7185;">4. Katalis:</strong><br><span style="color:#cbd5e1;">Mempercepat laju dengan cara menyediakan jalur reaksi alternatif yang memiliki Energi Aktivasi (Ea) lebih rendah.</span>
  </div>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'kesetimbangan-kimia',
                'judul'        => 'Kesetimbangan Kimia',
                'kelas'        => '11',
                'icon'         => '⚖️',
                'color'        => 'from-teal-600 to-emerald-700',
                'simulasi_key' => 'equilibrium-sim',
                'video_url'    => 'https://www.youtube.com/watch?v=kYJzEw-XvWw',
                'videos'       => [
                    [
                        'judul' => '1. Konsep Kesetimbangan Dinamis & Penulisan Tetapan Kc dan Kp',
                        'url'   => 'https://www.youtube.com/watch?v=kYJzEw-XvWw'
                    ],
                    [
                        'judul' => '2. Pergeseran Kesetimbangan: Asas Le Chatelier & Aplikasinya di Industri',
                        'url'   => 'https://www.youtube.com/watch?v=ANi709MYnWg'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Keadaan kesetimbangan dinamis (reaksi bolak-balik / reversibel), tetapan kesetimbangan konsentrasi (Kc) dan tekanan (Kp), pergeseran kesetimbangan menurut Asas Le Chatelier, dan aplikasi industri kimia.',
                'sub'          => [
                    'Reaksi Reversibel & Kesetimbangan Dinamis (v maju = v balik)',
                    'Kesetimbangan Homogen dan Heterogen',
                    'Rumus Tetapan Kesetimbangan Kc = [Produk]^koef / [Reaktan]^koef',
                    'Tetapan Kesetimbangan Parsial Gas Kp = (P_produk)^koef / (P_reaktan)^koef',
                    'Hubungan Kp dan Kc: Kp = Kc · (RT)^Δn',
                    'Asas Le Chatelier: Pengaruh Konsentrasi, Suhu, Tekanan, dan Volume',
                    'Proses Haber-Bosch (Sintesis NH₃) & Proses Kontak (Sintesis H₂SO₄)',
                ],
                'sections'     => [
                    [
                        'icon'  => '🔄',
                        'judul' => '1. Asas Le Chatelier (Faktor Pergeseran)',
                        'isi'   => '<div class="space-y-2.5 text-sm" style="color:#a5a3c4;">
<p><strong style="color:#818cf8;">• Konsentrasi:</strong> Jika konsentrasi suatu zat ditambah, kesetimbangan bergeser ke arah yang BERLAWANAN. Jika dikurangi, bergeser ke arah zat tersebut.</p>
<p><strong style="color:#2dd4bf;">• Suhu:</strong> Jika suhu dinaikkan, reaksi bergeser ke arah ENDOTERM (+ΔH). Jika suhu diturunkan, bergeser ke arah EKSOTERM (-ΔH).</p>
<p><strong style="color:#fbbf24;">• Tekanan & Volume:</strong> Tekanan diperbesar (volume diperkecil) → bergeser ke jumlah <strong>koefisien gas yang lebih KECIL</strong>. Tekanan diperkecil (volume diperbesar) → bergeser ke koefisien gas yang lebih BESAR.</p>
<p><strong style="color:#fb7185;">• Katalis:</strong> Tidak menggeser letak kesetimbangan, hanya mempercepat tercapainya keadaan setimbang.</p>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'teori-asam-basa',
                'judul'        => 'Larutan Asam Basa & pH',
                'kelas'        => '11',
                'icon'         => '🧪',
                'color'        => 'from-violet-600 to-fuchsia-700',
                'simulasi_key' => 'ph-simulator',
                'video_url'    => 'https://www.youtube.com/watch?v=ANi709MYnWg',
                'videos'       => [
                    [
                        'judul' => '1. Teori Asam Basa: Arrhenius, Brønsted-Lowry & Lewis',
                        'url'   => 'https://www.youtube.com/watch?v=ANi709MYnWg'
                    ],
                    [
                        'judul' => '2. Konsep Skala pH, pOH dan Cara Menghitung Derajat Keasaman',
                        'url'   => 'https://www.youtube.com/watch?v=kYJzEw-XvWw'
                    ],
                    [
                        'judul' => '3. Indikator Asam Basa & Trayek Perubahan Warna',
                        'url'   => 'https://www.youtube.com/watch?v=9_t6NqNZZyY'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Teori asam basa modern (Arrhenius, Brønsted-Lowry, Lewis), penentuan konsentrasi [H⁺] dan [OH⁻], skala pH dan pOH, asam-basa kuat, asam-basa lemah (Ka, Kb), dan indikator asam basa.',
                'sub'          => [
                    'Teori Asam Basa Arrhenius, Brønsted-Lowry (Pasangan Konjugasi) & Lewis',
                    'Derajat Keasaman: Konsep pH, pOH, dan Tetapan Air (Kw = 10⁻¹⁴)',
                    'Perhitungan pH Asam Kuat ([H⁺] = a · Ma) & Basa Kuat ([OH⁻] = b · Mb)',
                    'Perhitungan pH Asam Lemah ([H⁺] = √(Ka · Ma)) & Basa Lemah ([OH⁻] = √(Kb · Mb))',
                    'Indikator Universal & Trayek pH Lakmus, Metil Merah, BTB, PP',
                ],
                'sections'     => [
                    [
                        'icon'  => '🧪',
                        'judul' => '1. Teori Asam Basa Modern',
                        'isi'   => '<div class="space-y-3 text-sm leading-relaxed" style="color:#a5a3c4;">
<p><strong style="color:#f1f0ff;">• Arrhenius:</strong> Asam adalah zat yang melepaskan ion H⁺ dalam air (contoh: HCl → H⁺ + Cl⁻). Basa adalah zat yang melepaskan ion OH⁻ dalam air (contoh: NaOH → Na⁺ + OH⁻).</p>
<p><strong style="color:#f1f0ff;">• Brønsted-Lowry:</strong> Asam adalah donor proton (H⁺), sedangkan basa adalah akseptor proton (H⁺). Membentuk pasangan asam-basa konjugasi.</p>
<p><strong style="color:#f1f0ff;">• Lewis:</strong> Asam adalah akseptor pasangan elektron (contoh: BF₃, AlCl₃), sedangkan basa adalah donor pasangan elektron (contoh: NH₃, H₂O).</p>
</div>',
                    ],
                    [
                        'icon'  => '📊',
                        'judul' => '2. Rumus Perhitungan pH',
                        'isi'   => '<div class="grid sm:grid-cols-2 gap-3 text-sm font-mono">
  <div class="p-3.5 rounded-xl" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.25);">
    <strong style="color:#f87171;">Asam Kuat:</strong><br>[H⁺] = valensi (a) × M_asam<br>pH = −log[H⁺]
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(59,130,246,0.08);border:1px solid rgba(59,130,246,0.25);">
    <strong style="color:#60a5fa;">Basa Kuat:</strong><br>[OH⁻] = valensi (b) × M_basa<br>pOH = −log[OH⁻] | pH = 14 − pOH
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);">
    <strong style="color:#fbbf24;">Asam Lemah:</strong><br>[H⁺] = √(Ka × M_asam)<br>[H⁺] = α × M_asam
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.25);">
    <strong style="color:#34d399;">Basa Lemah:</strong><br>[OH⁻] = √(Kb × M_basa)<br>[OH⁻] = α × M_basa
  </div>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'hidrolisis-buffer',
                'judul'        => 'Hidrolisis Garam & Larutan Penyangga',
                'kelas'        => '11',
                'icon'         => '🛡️',
                'color'        => 'from-indigo-600 to-purple-700',
                'simulasi_key' => 'buffer-sim',
                'video_url'    => 'https://www.youtube.com/watch?v=Ulmgf02iZFU',
                'videos'       => [
                    [
                        'judul' => '1. Konsep Hidrolisis Garam (Parsial, Total, dan Tidak Terhidrolisis)',
                        'url'   => 'https://www.youtube.com/watch?v=Ulmgf02iZFU'
                    ],
                    [
                        'judul' => '2. Larutan Penyangga (Buffer): Prinsip Kerja & Rumus Perhitungan pH',
                        'url'   => 'https://www.youtube.com/watch?v=x7K4cO74h_E'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Reaksi hidrolisis garam (asam kuat + basa lemah, asam lemah + basa kuat, dll), perhitungan pH hidrolisis, prinsip kerja larutan penyangga (buffer asam & basa), dan peranan buffer dalam darah manusia.',
                'sub'          => [
                    'Jenis Garam & Sifat Keasamannya (Asam, Basa, Netral)',
                    'Reaksi Hidrolisis Kation dan Anion',
                    'Rumus pH Garam Asam ([H⁺] = √(Kw/Kb · [Kation]))',
                    'Rumus pH Garam Basa ([OH⁻] = √(Kw/Ka · [Anion]))',
                    'Komponen Larutan Buffer Asam (Asam Lemah + Basa Konjugasinya)',
                    'Komponen Larutan Buffer Basa (Basa Lemah + Asam Konjugasinya)',
                    'Rumus Buffer: [H⁺] = Ka · (mol asam / mol garam)',
                    'Peranan Buffer Bikarbonat (H₂CO₃ / HCO₃⁻) dalam Menjaga pH Darah Tubuh (7,35 - 7,45)',
                ],
                'sections'     => [
                    [
                        'icon'  => '🛡️',
                        'judul' => '1. Prinsip Larutan Penyangga (Buffer)',
                        'isi'   => '<p class="mb-3" style="color:#a5a3c4;">Larutan penyangga adalah larutan yang mampu mempertahankan nilai pH-nya relatif konstan terhadap penambahan sedikit asam kuat, basa kuat, maupun pengenceran air.</p>
<div class="grid sm:grid-cols-2 gap-3 text-sm font-mono">
  <div class="p-3.5 rounded-xl" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.25);">
    <strong style="color:#f87171;">Buffer Asam (pH < 7):</strong><br>
    Campuran: Asam Lemah + Garamnya<br>
    [H⁺] = Ka × (mol Asam / mol Basa Konjugasi)
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(59,130,246,0.08);border:1px solid rgba(59,130,246,0.25);">
    <strong style="color:#60a5fa;">Buffer Basa (pH > 7):</strong><br>
    Campuran: Basa Lemah + Garamnya<br>
    [OH⁻] = Kb × (mol Basa / mol Asam Konjugasi)
  </div>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'koloid',
                'judul'        => 'Sistem Koloid',
                'kelas'        => '11',
                'icon'         => '🥛',
                'color'        => 'from-pink-600 to-rose-700',
                'simulasi_key' => 'colloid-sim',
                'video_url'    => 'https://www.youtube.com/watch?v=9_t6NqNZZyY',
                'videos'       => [
                    [
                        'judul' => '1. Perbedaan Larutan, Koloid, dan Suspensi',
                        'url'   => 'https://www.youtube.com/watch?v=9_t6NqNZZyY'
                    ],
                    [
                        'judul' => '2. Sifat Khas Koloid: Efek Tyndall, Gerak Brown, Adsorpsi, Koagulasi',
                        'url'   => 'https://www.youtube.com/watch?v=2Juem0lcifE'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Campuran fase terdispersi dan medium pendispersi, jenis-jenis koloid (sol, emulsi, buih, gel), sifat-sifat khas koloid (efek Tyndall, gerak Brown, elektroforesis, adsorpsi, koagulasi), koloid liofil & liofob, dan pembuatan koloid.',
                'sub'          => [
                    'Perbandingan Larutan Sejati (Ukuran < 1 nm), Koloid (1-100 nm), dan Suspensi (> 100 nm)',
                    '8 Jenis Sistem Koloid (Aerosol Padat/Cair, Sol, Emulsi, Gel, Buih)',
                    'Sifat Optik: Efek Tyndall (Hamburan Cahaya oleh Partikel Koloid)',
                    'Sifat Kinetik: Gerak Brown (Gerak Acak Zig-Zag Partikel Koloid)',
                    'Sifat Elektrik: Elektroforesis & Adsorpsi',
                    'Koagulasi (Penggumpalan Koloid) & Koloid Pelindung',
                    'Cara Pembuatan Koloid: Kondensasi & Dispersi (Mekanik, Peptisasi, Busur Bredig)',
                ],
                'sections'     => [
                    [
                        'icon'  => '🥛',
                        'judul' => '1. Sifat-Sifat Istimewa Sistem Koloid',
                        'isi'   => '<div class="space-y-2.5 text-sm" style="color:#a5a3c4;">
<p><strong style="color:#818cf8;">• Efek Tyndall:</strong> Peristiwa penghamburan berkas cahaya oleh partikel koloid sehingga jejak sinar terlihat (contoh: sorot lampu mobil saat berkabut, berkas sinar matahari menembus celah pohon).</p>
<p><strong style="color:#2dd4bf;">• Gerak Brown:</strong> Gerak acak zig-zag partikel koloid akibat tumbukan tak seimbang dengan molekul medium pendispersi, menjaga koloid agar tidak mudah mengendap.</p>
<p><strong style="color:#fbbf24;">• Adsorpsi:</strong> Penyerapan ion atau molekul lain pada permukaan partikel koloid (contoh: pemutihan gula pasir dengan arang aktif, obat sakit perut Norit).</p>
<p><strong style="color:#fb7185;">• Koagulasi:</strong> Penggumpalan partikel koloid karena penetralan muatan (contoh: pembentukan delta di muara sungai, penggumpalan getah lateks dengan asam cuka).</p>
</div>',
                    ],
                ],
            ],

            // ==========================================
            // ── KELAS 12 (FASE F / SEMESTER 1 & 2) ──
            // ==========================================
            [
                'slug'         => 'sifat-koligatif',
                'judul'        => 'Sifat Koligatif Larutan',
                'kelas'        => '12',
                'icon'         => '❄️',
                'color'        => 'from-blue-600 to-cyan-600',
                'simulasi_key' => 'colligative-sim',
                'video_url'    => 'https://www.youtube.com/watch?v=iv_84S_FboA',
                'videos'       => [
                    [
                        'judul' => '1. Sifat Koligatif Larutan: Penurunan Titik Beku & Kenaikan Titik Didih',
                        'url'   => 'https://www.youtube.com/watch?v=iv_84S_FboA'
                    ],
                    [
                        'judul' => '2. Tekanan Osmotik & Faktor Van \'t Hoff pada Larutan Elektrolit',
                        'url'   => 'https://www.youtube.com/watch?v=0k5WjP7lXkM'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Sifat larutan yang hanya bergantung pada jumlah partikel zat terlarut: penurunan tekanan uap (ΔP), kenaikan titik didih (ΔTb), penurunan titik beku (ΔTf), tekanan osmotik (π), dan faktor van \'t Hoff (i).',
                'sub'          => [
                    'Konsentrasi: Molalitas (m) dan Fraksi Mol (X)',
                    'Penurunan Tekanan Uap (Hukum Raoult: ΔP = P° · Xt)',
                    'Kenaikan Titik Didih (ΔTb = m · Kb · i)',
                    'Penurunan Titik Beku (ΔTf = m · Kf · i)',
                    'Tekanan Osmotik (Hukum van \'t Hoff: π = M · R · T · i)',
                    'Faktor van \'t Hoff: i = 1 + (n − 1)α untuk Larutan Elektrolit',
                    'Aplikasi: Penggunaan Etilen Glikol pada Radiator Mobil & Penaburan Garam pada Salju',
                ],
                'sections'     => [
                    [
                        'icon'  => '❄️',
                        'judul' => '1. Empat Rumus Pokok Sifat Koligatif',
                        'isi'   => '<div class="grid sm:grid-cols-2 gap-3 text-sm font-mono">
  <div class="p-3.5 rounded-xl" style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);">
    <strong style="color:#818cf8;">Penurunan Tekanan Uap:</strong><br>ΔP = P° × X_terlarut<br>P_larutan = P° × X_pelarut
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.25);">
    <strong style="color:#f87171;">Kenaikan Titik Didih:</strong><br>ΔTb = m × Kb × i<br>Tb_larutan = Tb° + ΔTb
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(45,212,191,0.08);border:1px solid rgba(45,212,191,0.25);">
    <strong style="color:#2dd4bf;">Penurunan Titik Beku:</strong><br>ΔTf = m × Kf × i<br>Tf_larutan = Tf° − ΔTf
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);">
    <strong style="color:#fbbf24;">Tekanan Osmotik:</strong><br>π = M × R × T × i<br>(R = 0,082 L·atm/mol·K)
  </div>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'redoks-elektrokimia',
                'judul'        => 'Redoks, Sel Volta & Elektrolisis',
                'kelas'        => '12',
                'icon'         => '🔋',
                'color'        => 'from-rose-600 to-red-700',
                'simulasi_key' => 'galvanic-cell',
                'video_url'    => 'https://www.youtube.com/watch?v=iv_84S_FboA',
                'videos'       => [
                    [
                        'judul' => '1. Penyetaraan Reaksi Redoks: Metode Setengah Reaksi & Biloks',
                        'url'   => 'https://www.youtube.com/watch?v=iv_84S_FboA'
                    ],
                    [
                        'judul' => '2. Sel Volta & Perhitungan Potensial Sel Standar (E°sel)',
                        'url'   => 'https://www.youtube.com/watch?v=0k5WjP7lXkM'
                    ],
                    [
                        'judul' => '3. Sel Elektrolisis & Penerapan Hukum Faraday (Penyepuhan Logam)',
                        'url'   => 'https://www.youtube.com/watch?v=x7K4cO74h_E'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Penyetaraan reaksi redoks metode ion-elektron & perubahan biloks, susunan sel Volta (Galvani), potensial sel standar (E°sel), deret Volta, sel elektrolisis, hukum Faraday I dan II, serta pencegahan korosi besi.',
                'sub'          => [
                    'Penyetaraan Redoks Suasana Asam dan Basa',
                    'Sel Volta: Anoda (Kutub Negatif, Oksidasi) & Katoda (Kutub Positif, Reduksi)',
                    'Notasi Sel Volta: Anoda | Ion || Ion | Katoda',
                    'Potensial Sel Standar: E°sel = E°katoda − E°anoda (Spontan jika E°sel > 0)',
                    'Deret Volta (Li K Ba Ca Na Mg Al Mn Zn Cr Fe Cd Co Ni Sn Pb H Cu Hg Ag Pt Au)',
                    'Sel Elektrolisis: Reaksi di Anoda (Inert & Non-Inert) dan Katoda',
                    'Hukum Faraday I: w = (e · i · t) / 96.500 gram',
                    'Hukum Faraday II: w₁ / e₁ = w₂ / e₂',
                    'Korosi Besi & Metode Perlindungan Katodik (Sacrificial Anode)',
                ],
                'sections'     => [
                    [
                        'icon'  => '⚡',
                        'judul' => '1. Sel Volta vs Sel Elektrolisis',
                        'isi'   => '<div class="grid sm:grid-cols-2 gap-3 text-sm">
  <div class="p-3.5 rounded-xl" style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);">
    <strong style="color:#818cf8;">Sel Volta (Galvani):</strong><br>
    <span style="color:#cbd5e1;">Mengubah <strong>Energi Kimia → Energi Listrik</strong> secara spontan. Anoda (−), Katoda (+). Jembatan garam menetralkan kelebihan muatan.</span>
  </div>
  <div class="p-3.5 rounded-xl" style="background:rgba(244,63,94,0.08);border:1px solid rgba(244,63,94,0.25);">
    <strong style="color:#fb7185;">Sel Elektrolisis:</strong><br>
    <span style="color:#cbd5e1;">Menggunakan <strong>Energi Listrik → Reaksi Kimia</strong> tak spontan. Anoda (+), Katoda (−). Digunakan untuk electroplating / penyepuhan logam.</span>
  </div>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'senyawa-karbon',
                'judul'        => 'Kimia Organik: Senyawa Karbon',
                'kelas'        => '12',
                'icon'         => '🧪',
                'color'        => 'from-emerald-600 to-green-700',
                'simulasi_key' => 'organic-builder',
                'video_url'    => 'https://www.youtube.com/watch?v=0RRVV4Diomg',
                'videos'       => [
                    [
                        'judul' => '1. Gugus Fungsi Senyawa Karbon: Alkohol, Eter, Aldehid, Keton, Asam Karboksilat, Ester',
                        'url'   => 'https://www.youtube.com/watch?v=0RRVV4Diomg'
                    ],
                    [
                        'judul' => '2. Reaksi Identifikasi Senyawa Karbon: Uji Fehling, Tollens & Esterifikasi',
                        'url'   => 'https://www.youtube.com/watch?v=hePb00CqvP0'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Gugus fungsi senyawa karbon turunan alkana: Haloalkana (-X), Alkohol (-OH), Eter (-O-), Aldehid (-CHO), Keton (-CO-), Asam Karboksilat (-COOH), Ester (-COOR), isomer fungsi, dan reaksi identifikasi.',
                'sub'          => [
                    'Kekhasan Atom Karbon (Mampu Membentuk 4 Ikatan Kovalen & Rantai Karbon)',
                    'Gugus Fungsi Alkohol (Alkanol) & Eter (Alkoksi Alkana)',
                    'Gugus Fungsi Aldehid (Alkanal) & Keton (Alkanon)',
                    'Gugus Fungsi Asam Karboksilat (Asam Alkanoat) & Ester (Alkil Alkanoat)',
                    'Isomer Struktur, Posisi, dan Isomer Fungsi (Alkohol ↔ Eter, Aldehid ↔ Keton, Asam ↔ Ester)',
                    'Reaksi Identifikasi: Uji Tollens (Cermin Perak) & Uji Fehling (Endapan Merah Bata Cu₂O)',
                    'Reaksi Esterifikasi (Asam Karboksilat + Alkohol → Ester + Air)',
                ],
                'sections'     => [
                    [
                        'icon'  => '🧪',
                        'judul' => '1. Tabel Gugus Fungsi & Pasangan Isomer Fungsi',
                        'isi'   => '<div class="space-y-2 text-sm leading-relaxed" style="color:#a5a3c4;">
<div class="p-3 rounded-xl" style="background:rgba(20,20,50,0.5);border:1px solid rgba(120,120,255,0.2);">
  <strong style="color:#38bdf8;">1. C_n H_{2n+2} O (Isomer Fungsi):</strong><br>
  • <strong style="color:#f1f0ff;">Alkohol (R−OH):</strong> Titik didih tinggi (ada ikatan H), bereaksi dengan Na menghasilkan H₂.<br>
  • <strong style="color:#f1f0ff;">Eter (R−O−R\'):</strong> Titik didih rendah, tidak bereaksi dengan logam Na.
</div>
<div class="p-3 rounded-xl" style="background:rgba(20,20,50,0.5);border:1px solid rgba(120,120,255,0.2);">
  <strong style="color:#34d399;">2. C_n H_{2n} O (Isomer Fungsi):</strong><br>
  • <strong style="color:#f1f0ff;">Aldehid (R−CHO):</strong> Positif terhadap Uji Fehling (Cu₂O merah) & Tollens (cermin Ag).<br>
  • <strong style="color:#f1f0ff;">Keton (R−CO−R\'):</strong> Negatif terhadap Fehling & Tollens (tidak dapat dioksidasi).
</div>
<div class="p-3 rounded-xl" style="background:rgba(20,20,50,0.5);border:1px solid rgba(120,120,255,0.2);">
  <strong style="color:#fbbf24;">3. C_n H_{2n} O₂ (Isomer Fungsi):</strong><br>
  • <strong style="color:#f1f0ff;">Asam Karboksilat (R−COOH):</strong> Memerahkan lakmus, bereaksi dengan basa membentuk garam.<br>
  • <strong style="color:#f1f0ff;">Ester (R−COOR\'):</strong> Memiliki aroma harum buah-buahan (esens parfum & perasa makanan).
</div>
</div>',
                    ],
                ],
            ],

            [
                'slug'         => 'benzena-makromolekul',
                'judul'        => 'Benzena & Makromolekul (Polimer)',
                'kelas'        => '12',
                'icon'         => '🧬',
                'color'        => 'from-violet-600 to-indigo-800',
                'simulasi_key' => 'polymer-sim',
                'video_url'    => 'https://www.youtube.com/watch?v=ABJjRldplC4',
                'videos'       => [
                    [
                        'judul' => '1. Struktur Benzena (Kekulé) & Reaksi Substitusi Elektrofilik',
                        'url'   => 'https://www.youtube.com/watch?v=ABJjRldplC4'
                    ],
                    [
                        'judul' => '2. Senyawa Turunan Benzena (Toluena, Fenol, Anilin, Asam Benzoat)',
                        'url'   => 'https://www.youtube.com/watch?v=cpBb2bgFO6I'
                    ],
                    [
                        'judul' => '3. Polimer, Karbohidrat, Protein, dan Lemak',
                        'url'   => 'https://www.youtube.com/watch?v=dNp-vP17asI'
                    ]
                ],
                'is_published' => true,
                'deskripsi'    => 'Struktur cincin benzena (C₆H₆) dengan resonansi ikatan rangkap terdelokalisasi, senyawa turunan benzena, polimer adisi & kondensasi, biomolekul: karbohidrat, protein, dan lipid.',
                'sub'          => [
                    'Struktur Benzena Kekulé & Sifat Khas Aromatik',
                    'Reaksi Substitusi Benzena: Halogenasi, Nitrasi, Sulfonasi, Alkilasi Friedel-Crafts',
                    'Senyawa Turunan Benzena: Toluena, Fenol (Antiseptik), Anilin (Pewarna Diazo), Asam Benzoat (Pengawet), Trinitrotoluena (TNT)',
                    'Polimerisasi Adisi (Contoh: Polietilena, Teflon, PVC) & Kondensasi (Contoh: Nilon, PET, Bakelit)',
                    'Biomolekul: Karbohidrat (Monosakarida, Disakarida, Polisakarida)',
                    'Protein & Asam Amino (Ikatan Peptida, Uji Biuret & Xantoproteat)',
                    'Lipid & Lemak (Reaksi Saponifikasi / Pembuatan Sabun)',
                ],
                'sections'     => [
                    [
                        'icon'  => '🔬',
                        'judul' => '1. Senyawa Turunan Benzena & Kegunaannya',
                        'isi'   => '<div class="space-y-2 text-sm" style="color:#a5a3c4;">
<p><strong style="color:#38bdf8;">• Toluena (Metilbenzena):</strong> Bahan baku peledak TNT dan pelarut senyawa organik.</p>
<p><strong style="color:#34d399;">• Fenol (Hidroksibenzena):</strong> Bersifat asam lemah, digunakan sebagai antiseptik / desinfektan (karbol).</p>
<p><strong style="color:#fbbf24;">• Anilin (Aminobenzena):</strong> Bahan baku zat warna diazo untuk industri tekstil.</p>
<p><strong style="color:#fb7185;">• Asam Benzoat & Natrium Benzoat:</strong> Bahan pengawet makanan dan minuman kemasan.</p>
<p><strong style="color:#c084fc;">• Asam Salisilat & Aspirin (Asetilsalisilat):</strong> Obat analgesik pereda nyeri dan penurun demam.</p>
</div>',
                    ],
                    [
                        'icon'  => '🧬',
                        'judul' => '2. Makromolekul & Polimer',
                        'isi'   => '<div class="space-y-2 text-sm" style="color:#a5a3c4;">
<p><strong style="color:#f1f0ff;">• Polimer Adisi:</strong> Pembentukan polimer dari monomer berikatan rangkap tanpa melepas molekul kecil (contoh: Polietilena, Polipropilena, PVC, Teflon).</p>
<p><strong style="color:#f1f0ff;">• Polimer Kondensasi:</strong> Pembentukan polimer dari monomer bergugus fungsi ganda disertai pelepasan molekul kecil seperti H₂O (contoh: Nilon 66, Poliester / Dacron, Protein).</p>
<p><strong style="color:#2dd4bf;">• Uji Protein:</strong> Uji Biuret menghasilkan warna ungu (ikatan peptida), Uji Xantoproteat menghasilkan warna kuning/jingga (cincin benzena).</p>
</div>',
                    ],
                ],
            ],
        ];

        foreach ($materis as $m) {
            Materi::updateOrCreate(
                ['slug' => $m['slug']],
                array_merge($m, ['guru_id' => $guruId])
            );
        }
    }
}
