<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ConsultationHistory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class ConsultationHistoryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_account_stores_only_an_encrypted_summary_with_explicit_consent(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('consultations.store'), $this->answers() + ['save_summary' => '1']);

        $response->assertRedirect();
        $this->assertDatabaseCount('consultation_results', 1);
        $stored = DB::table('consultation_results')->where('user_id', $user->id)->first();
        $plaintext = Crypt::decryptString($stored->summary);
        $this->assertSame([
            'status' => 'pending_review',
            'created_at' => session('consultation_preview.result.created_at'),
            'package_code' => null,
        ], json_decode($plaintext, true, flags: JSON_THROW_ON_ERROR));
        $this->assertStringNotContainsString('pending_review', $stored->summary);
        $this->withSession(['consultation_preview' => null])
            ->get(route('consultations.show', $stored->reference))
            ->assertOk()
            ->assertSee('Ringkasan tersimpan')
            ->assertDontSee('Lihat jawaban screening');
    }

    public function test_submission_without_consent_does_not_create_account_history(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('consultations.store'), $this->answers());

        $response->assertRedirect();
        $this->assertDatabaseCount('consultation_results', 0);
        $this->get($response->headers->get('Location'))->assertOk()->assertSee('tersedia sementara');
    }

    public function test_another_account_cannot_list_read_or_delete_the_owners_summary(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();
        $reference = (string) Str::uuid();
        app(ConsultationHistory::class)->saveSummary($owner, [
            'id' => $reference,
            'created_at' => now()->toIso8601String(),
            'status' => 'referral',
        ]);

        $this->actingAs($anotherUser)->get(route('consultations.history'))
            ->assertOk()->assertDontSee($reference)->assertDontSee('Perlu evaluasi medis');
        $this->get(route('consultations.show', $reference))->assertNotFound();
        $this->delete(route('consultations.clear-history'))->assertRedirectToRoute('consultations.history');
        $this->assertDatabaseHas('consultation_results', ['user_id' => $owner->id, 'reference' => $reference]);

        $this->actingAs($owner)->get(route('consultations.history'))->assertOk()->assertSee('Perlu evaluasi medis');
        $this->delete(route('consultations.clear-history'))->assertRedirectToRoute('consultations.history');
        $this->assertDatabaseCount('consultation_results', 0);
    }

    private function answers(): array
    {
        return [
            'area' => 'ankle',
            'days' => 4,
            'pain' => 2,
            'age' => 29,
            'fitness' => 'active',
            'equipment' => 'simple',
            'red_flags' => array_fill_keys(array_keys(config('backtofit.screening_questions')), 'no'),
            'acknowledged' => '1',
        ];
    }
}
