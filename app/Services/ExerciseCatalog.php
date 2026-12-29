<?php

namespace App\Services;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExerciseCatalog
{
    /**
     * @return array<string, array{code: string, area: string, phase: string, name: string, goal: string, dose: string, equipment: string, target: string, safety: string, instructions: ?string, guide_url: ?string, image_url: ?string, video_url: ?string}>
     */
    public function all(): array
    {
        $exercises = config('backtofit.exercises');
        $edits = DB::table('exercise_catalog_edits')
            ->orderBy('exercise_code')
            ->get(['exercise_code', 'area', 'phase', 'name', 'goal', 'dose', 'equipment', 'target', 'safety', 'instructions', 'guide_url', 'image_url', 'video_url']);

        foreach ($edits as $edit) {
            $code = $edit->exercise_code;
            $details = (array) $edit;
            unset($details['exercise_code']);
            if (isset($exercises[$code])) {
                unset($details['area'], $details['phase']);
                $exercises[$code] = array_replace($exercises[$code], array_filter($details, fn (?string $value): bool => $value !== null));
            } elseif ($edit->area !== null && $edit->phase !== null) {
                $exercises[$code] = ['code' => $code] + $details;
            }
        }

        return $exercises;
    }

    /** @param array{area: string, phase: string, name: string, goal: string, dose: string, equipment: string, target: string, safety: string, instructions?: ?string, guide_url?: ?string, image_url?: ?string, video_url: string} $details */
    public function create(array $details): string
    {
        return retry(3, function () use ($details): string {
            $code = 'EX-'.Str::upper(Str::random(13));
            $now = now();

            DB::table('exercise_catalog_edits')->insert(
                ['exercise_code' => $code, 'created_at' => $now, 'updated_at' => $now] + $details,
            );

            return $code;
        }, when: fn (\Throwable $exception): bool => $exception instanceof UniqueConstraintViolationException);
    }

    /** @param array{name: string, goal: string, dose: string, equipment: string, target: string, safety: string, area?: string, phase?: string, instructions?: ?string, guide_url?: ?string, image_url?: ?string, video_url?: string} $details */
    public function save(string $code, array $details): void
    {
        $now = now();

        DB::table('exercise_catalog_edits')->upsert(
            ['exercise_code' => $code, 'created_at' => $now, 'updated_at' => $now] + $details,
            ['exercise_code'],
            [...array_keys($details), 'updated_at'],
        );
    }
}
