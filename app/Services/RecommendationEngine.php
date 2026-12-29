<?php

namespace App\Services;

final class RecommendationEngine
{
    public function __construct(
        private ExerciseCatalog $catalog,
        private ConsultationKnowledge $knowledge,
    ) {}

    public function demonstrate(): array
    {
        $initial = ['bahan' => 'tersedia', 'petunjuk' => 'dibaca'];
        [$facts, $steps] = $this->infer($initial, [
            ['code' => 'CONTOH-1', 'stage' => 'contoh', 'conditions' => [[['bahan', '=', 'tersedia'], ['petunjuk', '=', 'dibaca']]], 'conclusions' => ['persiapan' => 'lengkap'], 'details' => []],
            ['code' => 'CONTOH-2', 'stage' => 'contoh', 'conditions' => [[['persiapan', '=', 'lengkap']]], 'conclusions' => ['status' => 'siap'], 'details' => []],
        ]);

        return ['initial' => $initial, 'steps' => $steps, 'conclusion' => $facts['status']];
    }

    /** @param array<string, mixed> $input */
    public function recommend(array $input): array
    {
        $questions = config('backtofit.screening_questions');
        $answers = $input['red_flags'];
        $base = [
            'input' => $input,
            'area' => config('backtofit.areas')[$input['area']] ?? ['name' => 'Di luar cakupan', 'detail' => 'Perlu penilaian tenaga kesehatan'],
            'flags' => [],
            'facts' => [],
            'trace' => [],
            'steps' => [],
        ];

        foreach ($questions as $code => $question) {
            if (($answers[$code] ?? null) === 'yes') {
                $base['flags'][] = ['code' => strtoupper($code), 'message' => $question];
            }
        }

        if ($input['area'] === 'other' && $base['flags'] === []) {
            $base['flags'][] = ['code' => 'CAKUPAN', 'message' => 'Keluhan berada di luar cakupan Back To Fit.'];
        }

        if ($base['flags'] !== []) {
            return ['status' => 'referral'] + $base;
        }

        if (! array_all(array_keys($questions), fn (string $code): bool => ($answers[$code] ?? null) === 'no')) {
            return ['status' => 'no_match'] + $base;
        }

        $rules = $this->knowledge->rules();
        $exercises = $this->catalog->all();
        $review = $this->knowledge->review($rules, $exercises);

        if ($review === null) {
            return ['status' => 'pending_review'] + $base;
        }

        $initialFacts = [
            'area' => $input['area'],
            'days' => (int) $input['days'],
            'pain' => (int) $input['pain'],
            'age' => (int) $input['age'],
            'fitness' => $input['fitness'],
            'equipment' => $input['equipment'],
        ] + $answers;

        [$facts, $steps] = $this->infer($initialFacts, $rules);
        $base['facts'] = array_diff_key($facts, $initialFacts);
        $base['trace'] = array_column($steps, 'code');
        $base['steps'] = $steps;

        if (($facts['referral'] ?? false) === true) {
            $base['flags'][] = ['code' => 'SCREENING', 'message' => 'Screening memerlukan penilaian tenaga kesehatan.'];

            return ['status' => 'referral'] + $base;
        }

        $phase = config('backtofit.phases')[$facts['phase'] ?? ''] ?? null;
        if (($facts['screening'] ?? null) !== 'clear' || $phase === null || ! isset($facts['package'])) {
            return ['status' => 'no_match'] + $base;
        }

        $selection = array_values(array_filter(
            $exercises,
            fn (array $exercise): bool => $exercise['area'] === $input['area'] && $exercise['phase'] === $facts['phase'],
        ));

        if ($selection === []) {
            return ['status' => 'no_match'] + $base;
        }

        return [
            'status' => 'recommended',
            'phase' => $phase,
            'package_code' => $facts['package'],
            'exercises' => $selection,
            'review' => (array) $review,
            'modifiers' => array_values(array_column(array_filter(
                $steps,
                fn (array $step): bool => $step['stage'] === 'penyesuaian' && isset($step['details']['title'], $step['details']['detail']),
            ), 'details')),
        ] + $base;
    }

    /** @return array{array, list<array>} */
    private function infer(array $facts, array $rules): array
    {
        $steps = [];

        while ($rules !== []) {
            $fired = false;
            foreach ($rules as $index => $rule) {
                $added = array_diff_key($rule['conclusions'], $facts);
                if ($added === [] || ! array_all(array_intersect_key($rule['conclusions'], $facts), fn (mixed $value, string $key): bool => $facts[$key] === $value)) {
                    continue;
                }

                $matched = array_find($rule['conditions'], fn (array $group): bool => $group !== []
                    && array_all($group, fn (array $condition): bool => $this->matches($facts, $condition)));

                if ($matched === null) {
                    continue;
                }

                $facts += $added;
                $steps[] = [
                    'code' => $rule['code'],
                    'stage' => $rule['stage'],
                    'matched' => array_map(fn (array $condition): array => [
                        'fact' => $condition[0],
                        'value' => $facts[$condition[0]],
                    ], $matched),
                    'added' => $added,
                    'details' => $rule['details'],
                ];
                unset($rules[$index]);
                $fired = true;
                break;
            }

            if (! $fired || ($facts['referral'] ?? false) === true) {
                break;
            }
        }

        return [$facts, $steps];
    }

    private function matches(array $facts, array $condition): bool
    {
        [$fact, $operator, $expected] = $condition;

        if (! array_key_exists($fact, $facts)) {
            return false;
        }

        $observed = $facts[$fact];

        return match ($operator) {
            '=' => $observed === $expected,
            '>=' => is_int($observed) && is_int($expected) && $observed >= $expected,
            '<=' => is_int($observed) && is_int($expected) && $observed <= $expected,
            'in' => is_array($expected) && in_array($observed, $expected, true),
            'exists' => true,
            default => false,
        };
    }
}
