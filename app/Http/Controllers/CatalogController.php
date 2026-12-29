<?php

namespace App\Http\Controllers;

use App\Services\ExerciseCatalog;
use App\Services\ExerciseRatings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request, ExerciseCatalog $catalog, ExerciseRatings $ratings): View
    {
        $filters = $this->filters($request);
        $exercises = collect($catalog->all());

        foreach ($filters as $field => $value) {
            $exercises = $exercises->where($field, $value);
        }

        $exerciseCodes = $exercises->keys()->all();
        $user = $request->user();
        $ratingSummaries = $ratings->summaries($exerciseCodes);

        if ($request->query('sort') === 'top') {
            $filters['sort'] = 'top';
            $exercises = $exercises->sortBy([
                fn (array $left, array $right): int => ($ratingSummaries->get($right['code'])->average_rating ?? 0) <=> ($ratingSummaries->get($left['code'])->average_rating ?? 0),
                fn (array $left, array $right): int => ($ratingSummaries->get($right['code'])->rating_count ?? 0) <=> ($ratingSummaries->get($left['code'])->rating_count ?? 0),
                ['code', 'asc'],
            ]);
        }

        return view('catalog', [
            'exercises' => $exercises,
            'filters' => $filters,
            'ratingSummaries' => $ratingSummaries,
            'userRatings' => $user?->can('rate-exercises') ? $ratings->forUser($user, $exerciseCodes) : collect(),
        ]);
    }

    public function rate(Request $request, string $exercise, ExerciseCatalog $catalog, ExerciseRatings $ratings): RedirectResponse
    {
        abort_unless(isset($catalog->all()[$exercise]), 404);

        $filters = $this->filters($request);
        if ($request->query('sort') === 'top') {
            $filters['sort'] = 'top';
        }
        $catalogUrl = route('catalog', $filters).'#latihan-'.$exercise;

        $validated = $request->validateWithBag(
            $exercise,
            ['rating' => ['required', 'integer', 'between:1,5']],
            ['rating.*' => 'Pilih rating dari 1 sampai 5 bintang.'],
        );

        $ratings->save($request->user(), $exercise, (int) $validated['rating']);

        return redirect($catalogUrl)->with('rated_exercise', $exercise);
    }

    /** @return array<string, string> */
    private function filters(Request $request): array
    {
        $filters = [];

        foreach (['area' => 'areas', 'phase' => 'phases'] as $filter => $options) {
            $value = $request->query($filter);

            if (is_string($value) && array_key_exists($value, config('backtofit.'.$options))) {
                $filters[$filter] = $value;
            }
        }

        return $filters;
    }
}
