<?php

namespace App\Services;

final class RecommendationEngine
{
    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function recommend(array $input): array
    {
        $area = config('backtofit.areas.'.$input['area']);
        $pain = (int) $input['pain'];
        $days = (int) $input['days'];
        $age = (int) $input['age'];
        $flags = [];

        $messages = [
            'rf01' => 'Tidak mampu berjalan empat langkah atau ada nyeri tekan tulang pergelangan kaki.',
            'rf02' => 'Mati rasa, kesemutan menjalar, kelemahan mendadak, atau gangguan BAK/BAB.',
            'rf03' => 'Perubahan bentuk tulang/sendi, bunyi robekan keras, atau memar/bengkak ekstrem.',
            'rf04' => 'Nyeri sangat hebat yang menetap saat istirahat atau membangunkan dari tidur.',
            'rf05' => 'Demam/kemerahan hangat atau nyeri berat yang menetap lebih dari 14 hari.',
            'rf06' => 'Jenis cedera belum diketahui atau termasuk kondisi di luar cakupan sistem.',
        ];

        foreach ($messages as $code => $message) {
            if ($input['red_flags'][$code] === 'yes') {
                $flags[] = ['code' => 'R-'.strtoupper($code), 'message' => $message];
            }
        }

        if ($pain >= 8 && ! in_array('R-RF04', array_column($flags, 'code'), true)) {
            $flags[] = ['code' => 'R-RF04', 'message' => 'Nyeri skala 8–10 memerlukan evaluasi sebelum latihan mandiri.'];
        }

        if ($pain >= 7 && $days > 14 && ! in_array('R-RF05', array_column($flags, 'code'), true)) {
            $flags[] = ['code' => 'R-RF05', 'message' => 'Nyeri berat masih berlangsung setelah lebih dari 14 hari.'];
        }

        $facts = [
            $area['code'],
            $days <= 3 ? 'WK01' : ($days <= 14 ? 'WK02' : 'WK03'),
            $pain <= 3 ? 'NY01' : ($pain <= 6 ? 'NY02' : 'NY03'),
            $age >= 55 ? 'US02' : 'US01',
            $input['equipment'] === 'home' ? 'AL01' : 'AL02',
            $input['fitness'] === 'beginner' ? 'KB01' : 'KB02',
        ];

        if ($flags !== []) {
            return [
                'status' => 'referral',
                'input' => $input,
                'facts' => $facts,
                'flags' => $flags,
                'trace' => array_column($flags, 'code'),
                'area' => $area,
            ];
        }

        $facts[] = 'RF00';

        if ($days <= 3 || $pain >= 7) {
            $phaseKey = 'acute';
            $phaseRule = 'R-FS01';
        } elseif ($days <= 14 || $pain >= 4) {
            $phaseKey = 'subacute';
            $phaseRule = 'R-FS02';
        } else {
            $phaseKey = 'strength';
            $phaseRule = 'R-FS03';
        }

        $phase = config('backtofit.phases.'.$phaseKey);
        $facts[] = $phase['code'];

        $areaIndex = array_search($input['area'], array_keys(config('backtofit.areas')), true);
        $phaseIndex = array_search($phaseKey, array_keys(config('backtofit.phases')), true);
        $packageNumber = ($areaIndex * 3) + $phaseIndex + 1;
        $packageCode = sprintf('K%02d', $packageNumber);
        $packageRule = sprintf('R-PR%02d', $packageNumber);

        $exercises = array_values(array_filter(
            config('backtofit.exercises'),
            fn (array $exercise): bool => $exercise['area'] === $input['area'] && $exercise['phase'] === $phaseKey,
        ));

        $modifiers = [];

        if ($age >= 55) {
            $modifiers[] = ['code' => 'MOD01', 'rule' => 'R-ADJ01', 'title' => 'Usia 55 tahun ke atas', 'detail' => 'Kurangi repetisi atau durasi sekitar 25%. Utamakan posisi duduk atau pegangan yang stabil. Gunakan variasi dua kaki atau berbaring untuk gerakan satu kaki dan Nordic curl.'];
        }

        if ($pain >= 4) {
            $modifiers[] = ['code' => 'MOD02', 'rule' => 'R-ADJ02', 'title' => 'Nyeri sedang', 'detail' => 'Bergerak hanya dalam rentang bebas nyeri dan kurangi tahanan satu tingkat. Hentikan bila nyeri naik lebih dari 2 poin selama atau sesudah latihan.'];
        }

        if ($input['equipment'] === 'home') {
            $modifiers[] = ['code' => 'MOD03', 'rule' => 'R-ADJ03', 'title' => 'Tanpa alat khusus', 'detail' => 'Gunakan handuk atau tahanan dinding sebagai pengganti thera-band, karpet/kasur datar agak keras sebagai alas, serta lantai datar atau bantal tipis untuk keseimbangan.'];
        }

        if ($input['fitness'] === 'beginner') {
            $modifiers[] = ['code' => 'MOD04', 'rule' => 'R-ADJ04', 'title' => 'Baru mulai berlatih', 'detail' => 'Mulai dari batas dosis terendah, umumnya 2 set. Istirahat 60–90 detik antar set dan mulai sekitar 3 kali per minggu secara bertahap.'];
        }

        $facts[] = $packageCode;

        return [
            'status' => 'recommended',
            'input' => $input,
            'facts' => $facts,
            'flags' => [],
            'area' => $area,
            'phase' => $phase,
            'package_code' => $packageCode,
            'exercises' => $exercises,
            'modifiers' => $modifiers,
            'trace' => array_merge([$phaseRule, $packageRule], array_column($modifiers, 'rule')),
        ];
    }
}
