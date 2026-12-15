<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Services\RecommendationEngine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(): View
    {
        return view('home');
    }

    public function create(): View
    {
        return view('consultations.create');
    }

    public function store(StoreConsultationRequest $request, RecommendationEngine $engine): RedirectResponse
    {
        $result = $engine->recommend($request->safe()->only([
            'area', 'days', 'pain', 'age', 'fitness', 'equipment', 'red_flags',
        ]));
        $result['id'] = (string) Str::uuid();
        $result['created_at'] = now()->toIso8601String();

        $history = $request->session()->get('consultations', []);
        array_unshift($history, $result);
        $request->session()->put('consultations', array_slice($history, 0, 20));

        return redirect()->route('consultations.show', $result['id']);
    }

    public function show(Request $request, string $id): View
    {
        $result = collect($request->session()->get('consultations', []))->firstWhere('id', $id);
        abort_if($result === null, 404);

        return view('consultations.show', ['result' => $result]);
    }

    public function history(Request $request): View
    {
        return view('consultations.history', ['history' => $request->session()->get('consultations', [])]);
    }

    public function clearHistory(Request $request): RedirectResponse
    {
        $request->session()->forget('consultations');

        return redirect()->route('consultations.history')->with('status', 'Riwayat sesi ini telah dihapus.');
    }

    public function catalog(Request $request): View
    {
        $area = $request->query('area');
        $phase = $request->query('phase');
        $exercises = collect(config('backtofit.exercises'))
            ->when(array_key_exists((string) $area, config('backtofit.areas')), fn ($items) => $items->where('area', $area))
            ->when(array_key_exists((string) $phase, config('backtofit.phases')), fn ($items) => $items->where('phase', $phase));

        return view('catalog', ['exercises' => $exercises, 'area' => $area, 'phase' => $phase]);
    }
}
