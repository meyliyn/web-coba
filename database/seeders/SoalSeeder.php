<?php

namespace Database\Seeders;

use App\Models\QuizPaket;
use App\Models\Soal;
use App\Models\User;
use Illuminate\Database\Seeder;

class SoalSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Soal::truncate();
        QuizPaket::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $guru = User::where('role', 'guru')->first();
        $guruId = $guru ? $guru->id : 1;

        // ── PAKET 1: SUMATIF ──
        $paketSumatif = QuizPaket::create([
            'guru_id'      => $guruId,
            'judul'        => 'Evaluasi Sumatif Kimia SMA Terpadu',
            'deskripsi'    => 'Paket evaluasi komprehensif mencakup teori atom, sistem periodik, ikatan kimia, stoikiometri, dan larutan asam-basa.',
            'tipe'         => 'sumatif',
            'kelas'        => 'XI',
            'durasi_menit' => 30,
            'is_published' => true,
        ]);

        $sumatif = [
            ["Partikel penyusun inti atom (nukleon) terdiri atas...",
             ["Proton dan elektron","Proton dan neutron","Neutron dan elektron","Proton, neutron, dan elektron"], 1,
             "Inti atom terdiri dari proton (bermuatan positif) dan neutron (tidak bermuatan). Elektron mengelilingi inti."],

            ["Model atom yang menggambarkan elektron beredar mengelilingi inti pada lintasan/orbit tertentu dengan tingkat energi tetap adalah model atom...",
             ["Dalton","Thomson","Rutherford","Bohr"], 3,
             "Niels Bohr mengajukan model atom di mana elektron mengelilingi inti pada lintasan tingkat energi tertentu."],

            ["Unsur dengan konfigurasi elektron 2, 8, 8, 2 terletak pada golongan dan periode...",
             ["Golongan IIA, Periode 4","Golongan IVA, Periode 2","Golongan IIB, Periode 4","Golongan VIIIA, Periode 2"], 0,
             "Jumlah elektron valensi = 2 (Golongan IIA), Jumlah kulit = 4 (Periode 4). Unsur tersebut adalah Kalsium (Ca, Z=20)."],

            ["Dua unsur yang terletak dalam satu golongan pada Tabel Periodik Unsur memiliki kesamaan dalam...",
             ["Jumlah kulit elektron","Jumlah elektron valensi","Nomor atom","Massa atom relatif"], 1,
             "Unsur-unsur dalam satu golongan memiliki jumlah elektron valensi yang sama."],

            ["Ikatan yang terbentuk akibat perpindahan (serah terima) elektron dari atom logam ke atom non-logam disebut ikatan...",
             ["Kovalen tunggal","Kovalen koordinasi","Ionik","Logam"], 2,
             "Ikatan ionik terbentuk dari gaya elektrostatik antara kation (logam) dan anion (non-logam) hasil serah terima elektron."],

            ["Senyawa berikut yang memiliki ikatan kovalen polar adalah...",
             ["H₂","N₂","CH₄","H₂O"], 3,
             "H₂O bersifat polar karena memiliki pasangan elektron bebas (PEB) pada atom O yang menyebabkan bentuk molekul asimetris."],

            ["Massa dari 0,5 mol gas CO₂ (Ar C=12, O=16) pada kondisi standar adalah...",
             ["22 gram","44 gram","11 gram","88 gram"], 0,
             "Mr CO₂ = 12 + (2 × 16) = 44 g/mol. Massa = n × Mr = 0,5 × 44 = 22 gram."],

            ["Jumlah molekul yang terkandung dalam 2 mol gas O₂ (L = 6,02 × 10²³) adalah...",
             ["1,204 × 10²⁴ molekul","6,02 × 10²³ molekul","3,01 × 10²³ molekul","1,204 × 10²³ molekul"], 0,
             "Jumlah partikel = n × L = 2 × 6,02×10²³ = 1,204×10²⁴ molekul."],

            ["Koefisien a, b, c, dan d pada persamaan reaksi tergolong setara: a CH₄ + b O₂ → c CO₂ + d H₂O berturut-turut adalah...",
             ["1, 2, 1, 2","1, 1, 1, 1","2, 1, 2, 1","1, 4, 1, 2"], 0,
             "Penyetaraan CH₄ + 2 O₂ → CO₂ + 2 H₂O. Koefisien: C (1=1), H (4=2x2), O (2x2=2+2)."],

            ["Hukum dasar kimia yang menyatakan bahwa 'Massa zat sebelum dan sesudah reaksi adalah sama' dikemukakan oleh...",
             ["Joseph Proust","Antoine Lavoisier","John Dalton","Gay-Lussac"], 1,
             "Hukum Kekekalan Massa dikemukakan oleh Antoine Lavoisier."],

            ["Menurut teori Arrhenius, zat dikatakan asam jika dalam air menghasilkan...",
             ["Ion H⁺","Ion OH⁻","Donor proton","Akseptor elektron"], 0,
             "Arrhenius: Asam menghasilkan ion H⁺ (atau H₃O⁺) dalam larutan air."],

            ["Konsentrasi ion H⁺ dalam larutan H₂SO₄ 0,02 M adalah...",
             ["0,02 M","0,04 M","0,01 M","0,001 M"], 1,
             "H₂SO₄ bervalensi 2 (asam kuat diprotik), [H⁺] = 0,02 × 2 = 0,04 M."],

            ["pH larutan CH₃COOH 0,1 M (Ka = 10⁻⁵) adalah...",
             ["2","3","4","5"], 1,
             "[H⁺] = √(Ka × M) = √(10⁻⁵ × 0,1) = 10⁻³ → pH = 3."],

            ["Indikator fenolftalein (PP) akan memberikan warna merah muda pada larutan yang bersifat...",
             ["Asam kuat","Asam lemah","Netral","Basa"], 3,
             "Fenolftalein (PP) tidak berwarna pada pH < 8,3 dan berwarna merah muda pada suasana basa (pH 8,3 - 10,0)."],

            ["pH air murni pada suhu 25°C adalah...",
             ["6","7","8","5"], 1,
             "Air murni bersifat netral dengan [H⁺] = [OH⁻] = 10⁻⁷ M, sehingga pH = 7."]
        ];

        foreach ($sumatif as $i => [$q, $opts, $ans, $expl]) {
            Soal::create([
                'quiz_paket_id' => $paketSumatif->id,
                'tipe'          => 'sumatif',
                'nomor'         => $i + 1,
                'pertanyaan'    => $q,
                'opsi'          => $opts,
                'jawaban_benar' => $ans,
                'penjelasan'    => $expl,
            ]);
        }

        // ── PAKET 2: LATIHAN ──
        $paketLatihan = QuizPaket::create([
            'guru_id'      => $guruId,
            'judul'        => 'Latihan Mandiri: Dasar Stoikiometri & pH',
            'deskripsi'    => 'Latihan kilat pemahaman konsep dasar partikel, ikatan ionik, dan penentuan pH larutan sederhana.',
            'tipe'         => 'latihan',
            'kelas'        => 'X',
            'durasi_menit' => 15,
            'is_published' => true,
        ]);

        $latihan = [
            ["Unsur X memiliki nomor atom 11. Konfigurasi elektron unsur X adalah...",
             ["2, 8, 1","2, 8, 2","2, 7","2, 8, 8, 1"], 0, "Nomor atom 11 (Na): kulit K=2, L=8, M=1."],

            ["Partikel penyusun atom yang bermuatan negatif adalah...",
             ["Proton","Neutron","Elektron","Positron"], 2, "Elektron bermuatan negatif (-1)."],

            ["Unsur-unsur dalam tabel periodik disusun berdasarkan kenaikan...",
             ["Massa atom","Nomor atom","Jumlah neutron","Jari-jari atom"], 1, "Tabel periodik modern disusun berdasarkan kenaikan nomor atom (jumlah proton)."],

            ["Ikatan yang terjadi antara atom Natrium (Na) dan Klorin (Cl) pada NaCl adalah ikatan...",
             ["Kovalen","Ionik","Hidrogen","Logam"], 1, "Na melepas 1e⁻ (Na⁺) dan Cl menerima 1e⁻ (Cl⁻) membentuk ikatan ionik."],

            ["Berapa mol gas N₂ dalam 28 gram gas N₂? (Ar N = 14)",
             ["0,5 mol","1,0 mol","2,0 mol","14 mol"], 1, "Mr N₂ = 28. Mol = 28 / 28 = 1 mol."],

            ["Penyetaraan reaksi H₂ + O₂ → H₂O yang benar adalah...",
             ["H₂ + O₂ → H₂O","2 H₂ + O₂ → 2 H₂O","H₂ + 2 O₂ → H₂O","2 H₂ + 2 O₂ → 2 H₂O"], 1, "2 H₂ + O₂ → 2 H₂O (4H dan 2O di kedua ruas)."],

            ["Zat yang bertindak sebagai donor proton menurut Brønsted-Lowry disebut...",
             ["Basa","Asam","Garam","Netral"], 1, "Menurut Brønsted-Lowry, asam adalah donor proton."],

            ["pH larutan HCl 0,001 M adalah...",
             ["1","2","3","4"], 2, "[H⁺] = 10⁻³ M → pH = 3."],

            ["Larutan NaOH 0,01 M memiliki pOH sebesar...",
             ["1","2","12","14"], 1, "[OH⁻] = 10⁻² M → pOH = 2 (pH = 12)."],

            ["Hukum Perbandingan Tetap dikemukakan oleh...",
             ["Lavoisier","Proust","Dalton","Avogadro"], 1, "Hukum Perbandingan Tetap dikemukakan oleh Joseph Proust."]
        ];

        foreach ($latihan as $i => [$q, $opts, $ans, $expl]) {
            Soal::create([
                'quiz_paket_id' => $paketLatihan->id,
                'tipe'          => 'latihan',
                'nomor'         => $i + 1,
                'pertanyaan'    => $q,
                'opsi'          => $opts,
                'jawaban_benar' => $ans,
                'penjelasan'    => $expl,
            ]);
        }
    }
}
