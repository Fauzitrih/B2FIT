<?php

namespace App\Http\Controllers;

use App\Services\ExerciseCatalog;
use App\Services\ExerciseRatings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminRatingController extends Controller
{
    public function index(string $exercise, ExerciseCatalog $catalog, ExerciseRatings $ratings): View
    {
        $entry = $catalog->all()[$exercise] ?? null;
        abort_if($entry === null, 404);

        return view('admin.ratings', [
            'exercise' => $entry,
            'ratings' => $ratings->forExercise($exercise),
        ]);
    }

    public function update(Request $request, string $exercise, string $rating, ExerciseCatalog $catalog, ExerciseRatings $ratings): RedirectResponse
    {
        abort_unless(isset($catalog->all()[$exercise]), 404);

        $validated = $request->validateWithBag(
            'rating_'.$rating,
            ['rating' => ['required', 'integer', 'between:1,5']],
            ['rating.*' => 'Pilih rating dari 1 sampai 5 bintang.'],
        );

        abort_unless($ratings->update($exercise, $rating, (int) $validated['rating']), 404);

        $page = $request->integer('page', 1);

        return redirect()->route('admin.ratings.index', ['exercise' => $exercise, 'page' => $page > 1 ? $page : null])
            ->with('status', 'Rating diperbarui.');
    }
}
