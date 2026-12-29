<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use stdClass;

class ConsultationKnowledge
{
    /** @return list<array{code: string, priority: int, stage: string, conditions: array, conclusions: array, details: array}> */
    public function rules(): array
    {
        return DB::table('consultation_rules')->orderBy('priority')->orderBy('code')->get()
            ->map(fn (stdClass $rule): array => [
                'code' => $rule->code,
                'priority' => (int) $rule->priority,
                'stage' => $rule->stage,
                'conditions' => json_decode($rule->conditions, true, flags: JSON_THROW_ON_ERROR),
                'conclusions' => json_decode($rule->conclusions, true, flags: JSON_THROW_ON_ERROR),
                'details' => json_decode($rule->details ?? '{}', true, flags: JSON_THROW_ON_ERROR),
            ])->all();
    }

    public function signature(array $rules, array $exercises): string
    {
        return hash('sha256', json_encode([
            'rules' => $rules,
            'questions' => config('backtofit.screening_questions'),
            'areas' => config('backtofit.areas'),
            'phases' => config('backtofit.phases'),
            'exercises' => $exercises,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public function review(array $rules, array $exercises): ?stdClass
    {
        if ($rules === []) {
            return null;
        }

        return DB::table('consultation_knowledge_reviews')
            ->where('signature', $this->signature($rules, $exercises))
            ->whereDate('reviewed_on', '<=', today())
            ->first(['reviewer', 'reference', 'reviewed_on']);
    }
}
