<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use stdClass;

class ConsultationHistory
{
    /** @param array{id: string, status: string, created_at: string, package_code?: string} $result */
    public function saveSummary(User $user, array $result): void
    {
        DB::table('consultation_results')->insert([
            'reference' => $result['id'],
            'user_id' => $user->getKey(),
            'summary' => Crypt::encryptString(json_encode([
                'status' => $result['status'],
                'created_at' => $result['created_at'],
                'package_code' => $result['package_code'] ?? null,
            ], JSON_THROW_ON_ERROR)),
        ]);
    }

    public function summaries(User $user): Paginator
    {
        return $this->ownedBy($user)->orderByDesc('id')->simplePaginate(15, ['reference', 'summary'])
            ->through($this->decode(...));
    }

    public function find(User $user, string $reference): ?array
    {
        $row = $this->ownedBy($user)->where('reference', $reference)->first(['reference', 'summary']);

        return $row === null ? null : $this->decode($row);
    }

    public function clear(User $user): void
    {
        $this->ownedBy($user)->delete();
    }

    private function ownedBy(User $user): Builder
    {
        return DB::table('consultation_results')->where('user_id', $user->getKey());
    }

    private function decode(stdClass $row): array
    {
        return ['id' => $row->reference] + json_decode(Crypt::decryptString($row->summary), true, flags: JSON_THROW_ON_ERROR);
    }
}
