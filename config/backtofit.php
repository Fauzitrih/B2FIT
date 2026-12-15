<?php

declare(strict_types=1);

$rows = [
    ['EX01', 'ankle', 'acute', 'Ankle Pumps', 'Mengurangi pembengkakan dan melancarkan sirkulasi tanpa beban.', '2–3 set × 15 repetisi, 2–3×/hari', 'Bantal penyangga', 'Pemula / semua usia', 'Berbaring dengan kaki ditinggikan; hindari memutar kaki ke dalam.'],
    ['EX02', 'ankle', 'acute', 'Ankle Alphabet', 'Mempertahankan rentang gerak sendi secara lembut.', '2 set × rangkaian A–Z, 2×/hari', 'Kursi', 'Pemula / semua usia', 'Gerakkan hanya pergelangan kaki, bukan lutut; hentikan bila nyeri tajam.'],
    ['EX03', 'ankle', 'acute', 'Isometric Ankle Eversion', 'Mengaktifkan otot stabilisator samping tanpa menggerakkan sendi.', '2–3 set × 8 repetisi, tahan 5 detik', 'Dinding', 'Pemula / semua usia', 'Dorong sisi luar kaki ke dinding dengan tenaga ringan, dalam batas bebas nyeri.'],
    ['EX04', 'ankle', 'subacute', 'Towel Calf Stretch', 'Meningkatkan fleksibilitas otot betis dan tendon Achilles.', '3 set × tahan 20–30 detik', 'Handuk panjang / strap', 'Pemula / semua usia', 'Tarik ujung kaki perlahan sampai regangan lembut; jangan memantul.'],
    ['EX05', 'ankle', 'subacute', 'Thera-Band 4-Way Ankle Exercise', 'Meningkatkan kekuatan otot pergelangan kaki ke empat arah.', '2–3 set × 10–12 repetisi/arah', 'Thera-band; alternatif: handuk atau tahanan kaki sehat', 'Pemula–menengah / 18–65 tahun', 'Duduk di tepi kursi atau kasur; kendalikan gerakan kembali perlahan.'],
    ['EX06', 'ankle', 'subacute', 'Seated Heel Raises', 'Menguatkan otot betis dengan beban parsial.', '2–3 set × 12–15 repetisi', 'Kursi', 'Pemula / semua usia', 'Angkat tumit 2 detik, turunkan 2 detik tanpa memiringkan pergelangan kaki.'],
    ['EX07', 'ankle', 'strength', 'Standing Calf Raises', 'Memperkuat otot tungkai bawah dengan beban tubuh.', '3 set × 12–15 repetisi', 'Pegangan kursi / dinding', 'Menengah / 18–60 tahun', 'Pegang sandaran kursi; usia lanjut tetap gunakan dua kaki.'],
    ['EX08', 'ankle', 'strength', 'One Leg Standing', 'Meningkatkan keseimbangan dan stabilisasi sendi.', '3 set × tahan 20–30 detik', 'Wobble board; alternatif: lantai datar / bantal tipis', 'Menengah / 18–60 tahun', 'Berdiri dekat dinding atau kursi sebagai pengaman.'],
    ['EX09', 'ankle', 'strength', 'Ankle Rhythm Stabilization / Tandem Walk', 'Melatih kontrol neuromuskular untuk mencegah keseleo berulang.', '2–3 set × 10 langkah pelan', 'Garis lantai', 'Menengah / 18–60 tahun', 'Lakukan di permukaan rata dan tidak licin; berhenti bila sendi terasa goyah.'],
    ['EX10', 'back', 'acute', 'Supine Pelvic Tilt', 'Mengaktifkan otot perut dalam dan meredakan ketegangan punggung bawah.', '2–3 set × 10 repetisi, tahan 5 detik', 'Matras; alternatif: karpet / kasur agak keras', 'Pemula / semua usia', 'Ratakan punggung bawah perlahan ke alas sambil bernapas normal.'],
    ['EX11', 'back', 'acute', 'Single Knee-to-Chest Stretch', 'Mengurangi ketegangan otot punggung bawah.', '2–3 set × tahan 15–20 detik/sisi', 'Matras; alternatif: kasur datar', 'Pemula / semua usia', 'Tarik satu lutut perlahan tanpa mengangkat kepala; berhenti bila nyeri menjalar.'],
    ['EX12', 'back', 'acute', 'Diaphragmatic Breathing + Jalan Santai', 'Menurunkan ketegangan otot dan menjaga mobilitas dasar.', 'Pernapasan 5 menit + jalan 5–10 menit', 'Tanpa alat', 'Pemula / semua usia', 'Berjalan di permukaan datar; istirahat bila nyeri meningkat.'],
    ['EX13', 'back', 'subacute', 'Cat-Camel Stretch', 'Memulihkan kelenturan dan mobilitas punggung bawah.', '2–3 set × 10 repetisi lambat', 'Matras; alternatif: duduk dengan tangan di paha', 'Pemula / semua usia', 'Lengkungkan punggung perlahan dalam batas bebas nyeri.'],
    ['EX14', 'back', 'subacute', 'Supine Knee Rolls', 'Mengurangi kekakuan otot pinggang samping dan panggul.', '2–3 set × 8–10 repetisi/sisi', 'Matras; alternatif: karpet', 'Pemula / semua usia', 'Jaga kedua bahu tetap menempel saat lutut dimiringkan perlahan.'],
    ['EX15', 'back', 'subacute', 'Double Knee-to-Chest & Partial Curl-Up', 'Meningkatkan kelenturan punggung dan aktivasi perut.', '2–3 set × 8–10 repetisi', 'Matras; alternatif: karpet', 'Pemula–menengah / 18–60 tahun', 'Hindari menyentak leher; angkat bahu sedikit saja.'],
    ['EX16', 'back', 'strength', 'Glute Bridge', 'Memperkuat otot bokong dan stabilisasi panggul.', '3 set × 10–12 repetisi, tahan 5 detik', 'Matras; alternatif: karpet', 'Pemula–menengah / semua usia', 'Angkat panggul sejajar bahu–lutut; jangan melengkungkan pinggang berlebihan.'],
    ['EX17', 'back', 'strength', 'Bird-Dog Exercise', 'Meningkatkan daya tahan otot punggung dan stabilitas inti.', '3 set × 8–10 repetisi/sisi, tahan 5 detik', 'Matras; alternatif: karpet', 'Menengah / 18–60 tahun', 'Jaga punggung rata; pemula atau usia lanjut cukup angkat satu kaki.'],
    ['EX18', 'back', 'strength', 'Dead Bug / Prone Hip Extension', 'Menguatkan stabilisator inti dalam.', '3 set × 8–10 repetisi/sisi', 'Matras; alternatif: karpet', 'Menengah / 18–60 tahun', 'Jaga punggung bawah stabil dan menempel pada alas.'],
    ['EX19', 'hamstring', 'acute', 'Isometric Hamstring Heel Dig', 'Mengaktifkan otot paha belakang tanpa memanjangkan jaringan yang cedera.', '2–3 set × 8 repetisi, tahan 5 detik', 'Matras / kasur', 'Pemula / semua usia', 'Lutut ditekuk sekitar 30°; tekan tumit ringan dalam batas bebas nyeri.'],
    ['EX20', 'hamstring', 'acute', 'Gentle Heel Slides', 'Menjaga mobilitas lutut dan mencegah kekakuan.', '2–3 set × 10–12 repetisi', 'Matras + kaus kaki', 'Pemula / semua usia', 'Geser tumit mendekati bokong lalu luruskan perlahan dalam batas bebas nyeri.'],
    ['EX21', 'hamstring', 'acute', 'Supine Core Brace + Jalan Pendek', 'Menjaga kendali panggul agar tarikan pada hamstring berkurang.', '2 set × 10 repetisi (5 detik) + jalan 5 menit', 'Matras', 'Pemula / semua usia', 'Hindari langkah lebar atau cepat; hentikan bila nyeri meningkat.'],
    ['EX22', 'hamstring', 'subacute', 'Towel Hamstring Stretch', 'Mengembalikan kelenturan otot paha belakang secara bertahap.', '3 set × tahan 15–20 detik', 'Handuk / strap', 'Pemula / semua usia', 'Tarik hingga regangan ringan, bukan nyeri tajam; lutut sedikit rileks.'],
    ['EX23', 'hamstring', 'subacute', 'Prone Knee Flexion', 'Melatih kontraksi aktif hamstring melawan gravitasi ringan.', '2–3 set × 12 repetisi', 'Matras; alternatif: berdiri sambil pegang kursi', 'Pemula / semua usia', 'Tekuk lutut terkendali: 2 detik naik, 3 detik turun.'],
    ['EX24', 'hamstring', 'subacute', 'Dynamic Leg Swings / Supine Bridge', 'Mempersiapkan kelenturan dinamis dan beban tarik ringan.', '2–3 set × 10 repetisi', 'Pegangan kursi / dinding', 'Pemula–menengah / 18–60 tahun', 'Ayunkan tungkai terkontrol; hindari tendangan cepat.'],
    ['EX25', 'hamstring', 'strength', 'Single-Leg Glute Bridge', 'Meningkatkan kekuatan hamstring dan gluteus pada satu tungkai.', '3 set × 8–10 repetisi/sisi', 'Matras; alternatif: karpet', 'Menengah / 18–55 tahun', 'Pemula atau usia ≥55 tahun mulai dengan dua kaki; berhenti bila kram.'],
    ['EX26', 'hamstring', 'strength', 'Romanian Deadlift Bodyweight / Hip Hinge', 'Memperkuat hamstring dalam pola gerak fungsional.', '3 set × 10–12 repetisi', 'Tanpa alat; opsional: thera-band', 'Menengah / 18–60 tahun', 'Jaga punggung lurus; dorong pinggul ke belakang.'],
    ['EX27', 'hamstring', 'strength', 'Assisted Nordic Hamstring Curl / Eccentric Slider', 'Penguatan eksentrik untuk mencegah cedera berulang.', '2–3 set × 5–8 repetisi lambat', 'Matras + penahan kaki / kaus kaki di lantai licin', 'Menengah–lanjut / 18–50 tahun', 'Turunkan badan sangat lambat; pemula atau usia lanjut gunakan eccentric heel slide berbaring.'],
];

$exercises = [];

foreach ($rows as [$code, $area, $phase, $name, $goal, $dose, $equipment, $target, $safety]) {
    $exercises[$code] = compact('code', 'area', 'phase', 'name', 'goal', 'dose', 'equipment', 'target', 'safety');
}

return [
    'areas' => [
        'ankle' => ['code' => 'AR01', 'name' => 'Pergelangan kaki', 'detail' => 'Sprain ankle ringan'],
        'back' => ['code' => 'AR02', 'name' => 'Punggung bawah', 'detail' => 'Low back pain non-spesifik'],
        'hamstring' => ['code' => 'AR03', 'name' => 'Paha belakang', 'detail' => 'Hamstring strain ringan'],
    ],
    'phases' => [
        'acute' => ['code' => 'FS01', 'name' => 'Fase akut', 'detail' => 'Proteksi dan gerak sangat ringan'],
        'subacute' => ['code' => 'FS02', 'name' => 'Fase sub-akut', 'detail' => 'Pulihkan rentang gerak dan kelenturan'],
        'strength' => ['code' => 'FS03', 'name' => 'Penguatan & fungsional', 'detail' => 'Kekuatan, stabilitas, dan fungsi'],
    ],
    'exercises' => $exercises,
];
