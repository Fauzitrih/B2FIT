<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ExerciseRatings
{
    public function forExercise(string $exerciseCode): LengthAwarePaginator
    {
        return DB::table('exercise_ratings')
            ->join('users', 'users.id', '=', 'exercise_ratings.user_id')
            ->where('exercise_ratings.exercise_code', $exerciseCode)
            ->orderByDesc('exercise_ratings.id')
            ->paginate(20, ['exercise_ratings.id', 'exercise_ratings.rating', 'users.name', 'users.email']);
    }

    /** @param list<string> $exerciseCodes */
    public function summaries(array $exerciseCodes): Collection
    {
        return DB::table('exercise_ratings')
            ->whereIn('exercise_code', $exerciseCodes)
            ->selectRaw('exercise_code, COUNT(*) AS rating_count, AVG(rating) AS average_rating')
            ->groupBy('exercise_code')
            ->get()
            ->keyBy('exercise_code');
    }

    /** @param list<string> $exerciseCodes */
    public function forUser(User $user, array $exerciseCodes): Collection
    {
        return DB::table('exercise_ratings')
            ->where('user_id', $user->getKey())
            ->whereIn('exercise_code', $exerciseCodes)
            ->orderBy('exercise_code')
            ->pluck('rating', 'exercise_code');
    }

    public function save(User $user, string $exerciseCode, int $rating): void
    {
        $now = now();

        DB::table('exercise_ratings')->upsert([
            'user_id' => $user->getKey(),
            'exercise_code' => $exerciseCode,
            'rating' => $rating,
            'created_at' => $now,
            'updated_at' => $now,
        ], ['user_id', 'exercise_code'], ['rating', 'updated_at']);
    }

    public function update(string $exerciseCode, string $ratingId, int $rating): bool
    {
        $entry = DB::table('exercise_ratings')
            ->where('exercise_code', $exerciseCode)
            ->where('id', $ratingId);

        return $entry->update(['rating' => $rating, 'updated_at' => now()]) > 0 || $entry->exists();
    }
}
