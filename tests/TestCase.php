<?php

namespace Tests;

use App\Services\ConsultationKnowledge;
use App\Services\ExerciseCatalog;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    protected function knowledgeRule(string $code, int $priority, array $conditions, array $conclusions, string $stage = 'uji', array $details = []): array
    {
        return [
            'code' => $code,
            'priority' => $priority,
            'stage' => $stage,
            'conditions' => json_encode([$conditions], JSON_THROW_ON_ERROR),
            'conclusions' => json_encode($conclusions, JSON_THROW_ON_ERROR),
            'details' => json_encode($details, JSON_THROW_ON_ERROR),
        ];
    }

    protected function installKnowledgeFixture(array $rules, bool $reviewed = true): void
    {
        DB::table('consultation_rules')->insert($rules);

        if ($reviewed) {
            $knowledge = app(ConsultationKnowledge::class);
            DB::table('consultation_knowledge_reviews')->insert([
                'signature' => $knowledge->signature($knowledge->rules(), app(ExerciseCatalog::class)->all()),
                'reviewer' => 'Data uji otomatis',
                'reference' => 'Fixture pengujian nonproduksi',
                'reviewed_on' => today()->toDateString(),
            ]);
        }
    }

    protected function samplePackageRules(): array
    {
        return [
            $this->knowledgeRule('TEST-PACKAGE', 1, [['screening', '=', 'clear'], ['phase', '=', 'acute']], ['package' => 'K01']),
            $this->knowledgeRule('TEST-CLEAR', 2, [['area', '=', 'ankle']], ['screening' => 'clear']),
            $this->knowledgeRule('TEST-PHASE', 3, [['screening', '=', 'clear']], ['phase' => 'acute']),
        ];
    }
}
