<?php

namespace Tests\Feature;

use App\Services\RecommendationEngine;
use Tests\TestCase;

class RecommendationTest extends TestCase
{
    public function test_catalog_contains_all_27_exercises_and_filters_by_area_and_phase(): void
    {
        $this->get('/katalog')->assertOk()->assertSee('EX27');
        $this->get('/katalog?area=ankle&phase=acute')
            ->assertOk()
            ->assertSee('EX01')
            ->assertSee('EX03')
            ->assertDontSee('EX04');

        $this->assertCount(27, config('backtofit.exercises'));
    }

    public function test_each_area_and_phase_selects_the_matching_three_exercises(): void
    {
        $engine = app(RecommendationEngine::class);
        $scenarios = [
            ['ankle', 1, 2, 'K01', 'EX01', 'EX03'],
            ['ankle', 7, 3, 'K02', 'EX04', 'EX06'],
            ['ankle', 21, 2, 'K03', 'EX07', 'EX09'],
            ['back', 1, 2, 'K04', 'EX10', 'EX12'],
            ['back', 7, 3, 'K05', 'EX13', 'EX15'],
            ['back', 21, 2, 'K06', 'EX16', 'EX18'],
            ['hamstring', 1, 2, 'K07', 'EX19', 'EX21'],
            ['hamstring', 7, 3, 'K08', 'EX22', 'EX24'],
            ['hamstring', 21, 2, 'K09', 'EX25', 'EX27'],
        ];

        foreach ($scenarios as [$area, $days, $pain, $package, $first, $last]) {
            $result = $engine->recommend($this->validInput(['area' => $area, 'days' => $days, 'pain' => $pain]));

            $this->assertSame('recommended', $result['status']);
            $this->assertSame($package, $result['package_code']);
            $this->assertSame([$first, sprintf('EX%02d', (int) substr($first, 2) + 1), $last], array_column($result['exercises'], 'code'));
        }
    }

    public function test_red_flag_stops_recommendation_before_phase_and_package_selection(): void
    {
        foreach (['rf01', 'rf02', 'rf03', 'rf04', 'rf05', 'rf06'] as $flag) {
            $input = $this->validInput();
            $input['red_flags'][$flag] = 'yes';
            $result = app(RecommendationEngine::class)->recommend($input);

            $this->assertSame('referral', $result['status']);
            $this->assertContains('R-'.strtoupper($flag), $result['trace']);
            $this->assertArrayNotHasKey('exercises', $result);
        }
    }

    public function test_severe_pain_is_blocked_even_without_a_checked_flag(): void
    {
        $result = app(RecommendationEngine::class)->recommend($this->validInput(['pain' => 8]));

        $this->assertSame('referral', $result['status']);
        $this->assertContains('R-RF04', $result['trace']);
    }

    public function test_all_four_program_adjustments_can_apply_together(): void
    {
        $result = app(RecommendationEngine::class)->recommend($this->validInput([
            'days' => 8,
            'pain' => 5,
            'age' => 60,
            'fitness' => 'beginner',
            'equipment' => 'home',
        ]));

        $this->assertSame('K02', $result['package_code']);
        $this->assertSame(['MOD01', 'MOD02', 'MOD03', 'MOD04'], array_column($result['modifiers'], 'code'));
    }

    public function test_referral_result_never_displays_an_exercise_package(): void
    {
        $input = $this->validInput();
        $input['red_flags']['rf02'] = 'yes';
        $this->post('/konsultasi', $input)->assertRedirect();

        $id = session('consultations')[0]['id'];
        $this->get('/hasil/'.$id)
            ->assertOk()
            ->assertSee('Sebaiknya periksa ke tenaga kesehatan')
            ->assertDontSee('Ankle Pumps');
    }

    public function test_consultation_saves_result_in_session_and_can_be_opened(): void
    {
        $response = $this->post('/konsultasi', $this->validInput());

        $response->assertRedirect();
        $response->assertSessionHas('consultations.0.package_code', 'K01');
        $id = session('consultations')[0]['id'];
        $this->get('/hasil/'.$id)->assertOk()->assertSee('Ankle Pumps');
    }

    public function test_form_requires_an_explicit_answer_to_every_safety_question(): void
    {
        $input = $this->validInput();
        unset($input['red_flags']['rf03']);

        $this->post('/konsultasi', $input)->assertSessionHasErrors('red_flags.rf03');
    }

    public function test_history_can_be_cleared(): void
    {
        $this->post('/konsultasi', $this->validInput())->assertRedirect();
        $this->get('/riwayat')->assertSee('Fase akut');
        $this->delete('/riwayat')->assertRedirect('/riwayat');
        $this->get('/riwayat')->assertSee('Belum ada konsultasi');
    }

    /** @param array<string, mixed> $changes */
    private function validInput(array $changes = []): array
    {
        return array_replace([
            'area' => 'ankle',
            'days' => 1,
            'pain' => 2,
            'age' => 28,
            'fitness' => 'active',
            'equipment' => 'simple',
            'red_flags' => array_fill_keys(['rf01', 'rf02', 'rf03', 'rf04', 'rf05', 'rf06'], 'no'),
            'acknowledged' => '1',
        ], $changes);
    }
}
