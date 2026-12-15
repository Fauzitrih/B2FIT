const root = document.documentElement.dataset.siteRoot;
const historyKey = 'b2fit-consultations-v1';
const main = document.getElementById('main-content');
const page = window.location.pathname.slice(root.length).split('/')[0];

const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
})[character]);

const readHistory = () => {
    try {
        const history = JSON.parse(sessionStorage.getItem(historyKey) || '[]');
        return Array.isArray(history) ? history : [];
    } catch {
        return [];
    }
};

const saveHistory = (history) => sessionStorage.setItem(historyKey, JSON.stringify(history.slice(0, 20)));

const siteData = await fetch(`${root}pages-data.json`).then((response) => {
    if (!response.ok) {
        throw new Error('Data latihan tidak dapat dimuat.');
    }

    return response.json();
});

function recommend(input) {
    const area = siteData.areas[input.area];
    const pain = Number(input.pain);
    const days = Number(input.days);
    const age = Number(input.age);
    const flagMessages = {
        rf01: 'Tidak mampu berjalan empat langkah atau ada nyeri tekan tulang pergelangan kaki.',
        rf02: 'Mati rasa, kesemutan menjalar, kelemahan mendadak, atau gangguan BAK/BAB.',
        rf03: 'Perubahan bentuk tulang/sendi, bunyi robekan keras, atau memar/bengkak ekstrem.',
        rf04: 'Nyeri sangat hebat yang menetap saat istirahat atau membangunkan dari tidur.',
        rf05: 'Demam/kemerahan hangat atau nyeri berat yang menetap lebih dari 14 hari.',
        rf06: 'Jenis cedera belum diketahui atau termasuk kondisi di luar cakupan sistem.',
    };
    const flags = Object.entries(flagMessages)
        .filter(([code]) => input.red_flags[code] === 'yes')
        .map(([code, message]) => ({ code: `R-${code.toUpperCase()}`, message }));

    if (pain >= 8 && !flags.some((flag) => flag.code === 'R-RF04')) {
        flags.push({ code: 'R-RF04', message: 'Nyeri skala 8–10 memerlukan evaluasi sebelum latihan mandiri.' });
    }

    if (pain >= 7 && days > 14 && !flags.some((flag) => flag.code === 'R-RF05')) {
        flags.push({ code: 'R-RF05', message: 'Nyeri berat masih berlangsung setelah lebih dari 14 hari.' });
    }

    const facts = [
        area.code,
        days <= 3 ? 'WK01' : days <= 14 ? 'WK02' : 'WK03',
        pain <= 3 ? 'NY01' : pain <= 6 ? 'NY02' : 'NY03',
        age >= 55 ? 'US02' : 'US01',
        input.equipment === 'home' ? 'AL01' : 'AL02',
        input.fitness === 'beginner' ? 'KB01' : 'KB02',
    ];

    if (flags.length) {
        return { status: 'referral', input, facts, flags, trace: flags.map((flag) => flag.code), area };
    }

    facts.push('RF00');
    const phaseKey = days <= 3 || pain >= 7 ? 'acute' : days <= 14 || pain >= 4 ? 'subacute' : 'strength';
    const phase = siteData.phases[phaseKey];
    const phaseRule = { acute: 'R-FS01', subacute: 'R-FS02', strength: 'R-FS03' }[phaseKey];
    facts.push(phase.code);

    const packageNumber = Object.keys(siteData.areas).indexOf(input.area) * 3 + Object.keys(siteData.phases).indexOf(phaseKey) + 1;
    const packageCode = `K${String(packageNumber).padStart(2, '0')}`;
    const exercises = Object.values(siteData.exercises).filter((exercise) => exercise.area === input.area && exercise.phase === phaseKey);
    const modifiers = [];

    if (age >= 55) {
        modifiers.push({ code: 'MOD01', rule: 'R-ADJ01', title: 'Usia 55 tahun ke atas', detail: 'Kurangi repetisi atau durasi sekitar 25%. Utamakan posisi duduk atau pegangan yang stabil. Gunakan variasi dua kaki atau berbaring untuk gerakan satu kaki dan Nordic curl.' });
    }
    if (pain >= 4) {
        modifiers.push({ code: 'MOD02', rule: 'R-ADJ02', title: 'Nyeri sedang', detail: 'Bergerak hanya dalam rentang bebas nyeri dan kurangi tahanan satu tingkat. Hentikan bila nyeri naik lebih dari 2 poin selama atau sesudah latihan.' });
    }
    if (input.equipment === 'home') {
        modifiers.push({ code: 'MOD03', rule: 'R-ADJ03', title: 'Tanpa alat khusus', detail: 'Gunakan handuk atau tahanan dinding sebagai pengganti thera-band, karpet/kasur datar agak keras sebagai alas, serta lantai datar atau bantal tipis untuk keseimbangan.' });
    }
    if (input.fitness === 'beginner') {
        modifiers.push({ code: 'MOD04', rule: 'R-ADJ04', title: 'Baru mulai berlatih', detail: 'Mulai dari batas dosis terendah, umumnya 2 set. Istirahat 60–90 detik antar set dan mulai sekitar 3 kali per minggu secara bertahap.' });
    }

    facts.push(packageCode);
    return {
        status: 'recommended', input, facts, flags: [], area, phase, package_code: packageCode,
        exercises, modifiers, trace: [phaseRule, `R-PR${String(packageNumber).padStart(2, '0')}`, ...modifiers.map((modifier) => modifier.rule)],
    };
}

function setupConsultation() {
    const form = main.querySelector('form');
    form.noValidate = false;
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!form.reportValidity()) {
            return;
        }

        const values = new FormData(form);
        const input = {
            area: values.get('area'), days: values.get('days'), pain: values.get('pain'),
            age: values.get('age'), fitness: values.get('fitness'), equipment: values.get('equipment'),
            red_flags: Object.fromEntries(['rf01', 'rf02', 'rf03', 'rf04', 'rf05', 'rf06'].map((code) => [code, values.get(`red_flags[${code}]`)])),
        };
        const result = { ...recommend(input), id: crypto.randomUUID(), created_at: new Date().toISOString() };
        saveHistory([result, ...readHistory()]);
        window.location.href = `${root}hasil/?id=${encodeURIComponent(result.id)}`;
    });
}

function setupCatalog() {
    const form = main.querySelector('form');
    const cards = [...main.querySelectorAll('.exercise-card')];
    const exercises = Object.values(siteData.exercises);
    const count = main.querySelector('.mt-7 strong');
    const params = new URLSearchParams(window.location.search);
    const areaSelect = form.elements.namedItem('area');
    const phaseSelect = form.elements.namedItem('phase');
    areaSelect.value = siteData.areas[params.get('area')] ? params.get('area') : '';
    phaseSelect.value = siteData.phases[params.get('phase')] ? params.get('phase') : '';

    const filter = () => {
        let visible = 0;
        cards.forEach((card, index) => {
            const exercise = exercises[index];
            const matches = (!areaSelect.value || exercise.area === areaSelect.value) && (!phaseSelect.value || exercise.phase === phaseSelect.value);
            card.hidden = !matches;
            if (matches) {
                visible += 1;
            }
        });
        count.textContent = String(visible);
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const query = new URLSearchParams();
        if (areaSelect.value) query.set('area', areaSelect.value);
        if (phaseSelect.value) query.set('phase', phaseSelect.value);
        window.history.replaceState(null, '', `${root}katalog/${query.size ? `?${query}` : ''}`);
        filter();
    });
    filter();
}

function renderHistory() {
    document.title = 'Riwayat sesi — Back To Fit';
    const history = readHistory();
    main.innerHTML = `<div class="mx-auto max-w-5xl px-5 pb-24 pt-12 lg:px-8">
        <div class="text-xs font-semibold text-[#82998d]"><a href="${root}">Beranda</a> › <span class="text-[#176d59]">Riwayat</span></div>
        <div class="mt-10 flex flex-wrap items-end justify-between gap-5"><div><span class="section-eyebrow">RIWAYAT SESI</span><h1 class="mt-4 text-4xl font-black tracking-[-.055em] sm:text-5xl">Perjalanan Anda.</h1><p class="mt-4 max-w-xl text-sm leading-7 text-[#72897f]">Hasil tersimpan hanya dalam sesi browser ini, maksimal 20 konsultasi. Riwayat dapat hilang saat sesi berakhir.</p></div><a href="${root}konsultasi/" class="rounded-full bg-[#155f56] px-6 py-3 text-sm font-bold text-white">Konsultasi baru ↗</a></div>
        ${history.length ? `<div class="mt-9 grid gap-4">${history.map((item) => `<a href="${root}hasil/?id=${encodeURIComponent(item.id)}" class="group grid gap-4 rounded-2xl border border-[#e0eae2] bg-white p-5 transition hover:border-[#a7d2b5] hover:shadow-lg sm:grid-cols-[auto_1fr_auto] sm:items-center"><span class="flex h-12 w-12 items-center justify-center rounded-xl ${item.status === 'referral' ? 'bg-[#fff1eb] text-[#b36556]' : 'bg-[#e9f4eb] text-[#2e8e6b]'}">${item.status === 'referral' ? '!' : '✓'}</span><span><strong class="block text-base">${escapeHtml(item.area.name)} · ${escapeHtml(item.status === 'referral' ? 'Perlu evaluasi medis' : item.phase.name)}</strong><small class="mt-1 block text-xs text-[#8a9d92]">${escapeHtml(new Date(item.created_at).toLocaleString('id-ID'))} · Nyeri ${escapeHtml(item.input.pain)}/10</small></span><span class="text-sm font-bold text-[#28735e]">Lihat hasil →</span></a>`).join('')}</div><button type="button" id="clear-history" class="mt-8 block ml-auto text-sm font-bold text-[#a45b4d] hover:underline">Hapus riwayat sesi</button>` : `<div class="mt-10 rounded-[2rem] border border-[#e0eae2] bg-white px-7 py-16 text-center"><h2 class="text-2xl font-bold">Belum ada konsultasi.</h2><p class="mx-auto mt-3 max-w-md text-sm leading-7 text-[#809488]">Mulai dari beberapa pertanyaan sederhana untuk mendapatkan panduan yang sesuai.</p><a href="${root}konsultasi/" class="mt-7 inline-flex rounded-full bg-[#155f56] px-6 py-3 text-sm font-bold text-white">Mulai sekarang →</a></div>`}
    </div>`;

    main.querySelector('#clear-history')?.addEventListener('click', () => {
        if (window.confirm('Hapus seluruh riwayat sesi ini?')) {
            sessionStorage.removeItem(historyKey);
            renderHistory();
        }
    });
}

function renderResult() {
    document.title = 'Hasil konsultasi — Back To Fit';
    const id = new URLSearchParams(window.location.search).get('id');
    const result = readHistory().find((item) => item.id === id);
    if (!result) {
        main.innerHTML = `<div class="mx-auto max-w-5xl px-5 py-24 text-center"><h1 class="text-3xl font-black">Hasil tidak ditemukan.</h1><p class="mt-4 text-[#72897f]">Hasil hanya tersedia selama sesi browser ini.</p><a href="${root}konsultasi/" class="mt-7 inline-flex rounded-full bg-[#155f56] px-6 py-3 text-sm font-bold text-white">Mulai konsultasi →</a></div>`;
        return;
    }

    const referral = result.status === 'referral';
    main.innerHTML = `<div class="mx-auto max-w-6xl px-5 pb-24 pt-12 lg:px-8">
        <div class="text-xs font-semibold text-[#82998d]"><a href="${root}">Beranda</a> › <a href="${root}konsultasi/">Konsultasi</a> › <span class="text-[#176d59]">Hasil</span></div>
        ${referral ? `<div class="mt-10 rounded-[2rem] border border-[#efc7bd] bg-[#fff1eb] p-7 sm:p-10"><span class="text-xs font-bold tracking-[.2em] text-[#ba6454]">PRIORITAS KESELAMATAN · K00</span><h1 class="mt-3 max-w-3xl text-3xl font-black tracking-[-.05em] text-[#613b36] sm:text-5xl">Sebaiknya periksa ke tenaga kesehatan.</h1><p class="mt-5 max-w-3xl text-sm leading-7 text-[#805850]">Berdasarkan jawaban Anda, sistem menghentikan rekomendasi latihan mandiri. Jangan memaksakan gerakan. Hubungi dokter atau fisioterapis; bila ada gangguan BAK/BAB atau kelemahan mendadak, cari pertolongan segera.</p></div><section class="mt-8 rounded-[1.7rem] border border-[#e5e9e1] bg-white p-7"><h2 class="text-xl font-bold">Alasan penghentian</h2><div class="mt-5 grid gap-3">${result.flags.map((flag) => `<div class="rounded-2xl bg-[#fff7f4] p-4"><span class="text-xs font-bold text-[#b46556]">${escapeHtml(flag.code)}</span><p class="mt-1 text-sm leading-6">${escapeHtml(flag.message)}</p></div>`).join('')}</div></section>` : `<div class="mt-10"><span class="section-eyebrow">PROGRAM ANDA · ${escapeHtml(result.package_code)}</span><h1 class="mt-4 text-4xl font-black leading-tight tracking-[-.055em] sm:text-5xl">Langkah kecil untuk <span class="text-[#2e9a7b]">kembali bergerak.</span></h1><p class="mt-4 max-w-2xl text-sm leading-7 text-[#72897f]">Program ini disusun dari jawaban Anda untuk ${escapeHtml(result.area.name.toLowerCase())} dan fase ${escapeHtml(result.phase.name.toLowerCase())}.</p></div><div class="mt-9 grid gap-4 sm:grid-cols-3"><div class="summary-card"><span>AREA CEDERA</span><strong>${escapeHtml(result.area.name)}</strong><small>${escapeHtml(result.area.detail)}</small></div><div class="summary-card"><span>FASE PEMULIHAN</span><strong>${escapeHtml(result.phase.name)}</strong><small>${escapeHtml(result.phase.detail)}</small></div><div class="summary-card"><span>PROGRAM DASAR</span><strong>${escapeHtml(result.package_code)} · 3 latihan</strong><small>Berdasarkan 22 aturan pada dokumen</small></div></div><div class="mt-9 rounded-2xl border border-[#eddfb7] bg-[#fff8e8] p-5 text-sm leading-7 text-[#846b3d]"><strong>Basis pengetahuan masih menunggu validasi pakar.</strong> Gunakan hasil sebagai informasi awal. Hentikan latihan bila nyeri meningkat, terasa tajam, atau muncul gejala baru.</div><section class="mt-14"><span class="section-eyebrow">PROGRAM LATIHAN</span><h2 class="mt-3 text-3xl font-black tracking-[-.045em]">Tiga gerakan inti untuk Anda.</h2><div class="mt-7 grid gap-5 md:grid-cols-3">${result.exercises.map((exercise) => `<article class="exercise-card"><span class="rounded-full bg-[#e6f3e9] px-3 py-1 text-xs font-bold text-[#26735e]">${escapeHtml(exercise.code)}</span><h3 class="mt-7 text-xl font-bold">${escapeHtml(exercise.name)}</h3><p class="mt-3 text-sm leading-7 text-[#738a82]">${escapeHtml(exercise.goal)}</p><div class="mt-7 border-t border-[#e6ece7] pt-5 text-sm"><span class="text-xs font-bold text-[#91a59a]">DOSIS DASAR</span><p class="mt-2 font-bold text-[#22584c]">${escapeHtml(exercise.dose)}</p><span class="mt-4 block text-xs font-bold text-[#91a59a]">ALAT</span><p class="mt-2">${escapeHtml(exercise.equipment)}</p></div><div class="mt-5 rounded-xl bg-[#f4f7f1] p-4 text-xs leading-6 text-[#62776d]"><strong>Perhatikan:</strong> ${escapeHtml(exercise.safety)}</div></article>`).join('')}</div></section>${result.modifiers.length ? `<section class="mt-14"><span class="section-eyebrow">DIPERSONALISASI</span><h2 class="mt-3 text-3xl font-black">Penyesuaian untuk kondisi Anda.</h2><div class="mt-7 grid gap-4 md:grid-cols-2">${result.modifiers.map((modifier) => `<div class="rounded-2xl border border-[#deeadf] bg-white p-6"><h3 class="font-bold">${escapeHtml(modifier.title)} <span class="text-xs text-[#64a488]">${escapeHtml(modifier.code)}</span></h3><p class="mt-3 text-sm leading-7 text-[#72877e]">${escapeHtml(modifier.detail)}</p></div>`).join('')}</div></section>` : ''}`}
        <section class="mt-14 rounded-[1.7rem] bg-[#eaf2eb] p-7 sm:p-9"><span class="section-eyebrow">TRANSPARANSI SISTEM</span><h2 class="mt-2 text-2xl font-black">Mengapa hasil ini muncul?</h2><p class="mt-4 text-sm leading-7 text-[#6d8278]">Sistem memeriksa jawaban dan tanda bahaya, menentukan fase, lalu memilih paket dan penyesuaian yang memenuhi aturan.</p><div class="mt-6 flex flex-wrap gap-2">${result.facts.map((fact) => `<span class="rounded-lg border border-[#d4e5d9] bg-white px-3 py-2 text-xs font-bold text-[#4a7564]">${escapeHtml(fact)}</span>`).join('')}</div><div class="mt-5 border-t border-[#d3e2d5] pt-5"><span class="text-xs font-bold text-[#6d907a]">ATURAN TERPICU</span><div class="mt-3 flex flex-wrap gap-2">${result.trace.map((rule) => `<span class="rounded-full bg-[#226a58] px-3 py-1 text-xs font-bold text-white">${escapeHtml(rule)}</span>`).join('')}</div></div></section>
        <div class="mt-10 flex flex-wrap gap-3"><a class="rounded-full bg-[#155f56] px-6 py-3 text-sm font-bold text-white" href="${root}riwayat/">Lihat riwayat sesi →</a><a class="rounded-full border border-[#d5e1d8] bg-white px-6 py-3 text-sm font-bold text-[#266756]" href="${root}katalog/">Jelajahi katalog</a></div>
    </div>`;
}

if (page === 'konsultasi') setupConsultation();
if (page === 'katalog') setupCatalog();
if (page === 'riwayat') renderHistory();
if (page === 'hasil') renderResult();

export { recommend };
