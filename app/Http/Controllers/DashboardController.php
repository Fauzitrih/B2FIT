<?php

namespace App\Http\Controllers;

use App\Services\ExerciseCatalog;
use App\Services\ExerciseRatings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, ExerciseCatalog $catalog, ExerciseRatings $ratings): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->can('view-admin')) {
            return redirect()->route('admin.dashboard');
        }

        $exercises = $catalog->all();

        return view('dashboard', [
            'user' => $user,
            'exercises' => $exercises,
            'userRatings' => $ratings->forUser($user, array_keys($exercises)),
        ]);
    }

    public function admin(ExerciseCatalog $catalog, ExerciseRatings $ratings): View
    {
        $exercises = $catalog->all();

        return view('admin', [
            'exercises' => $exercises,
            'ratingSummaries' => $ratings->summaries(array_keys($exercises)),
        ]);
    }
}
