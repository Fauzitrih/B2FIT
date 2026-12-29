<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Services\ConsultationHistory;
use App\Services\RecommendationEngine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
        return view('consultations.create', ['questions' => config('backtofit.screening_questions')]);
    }

    public function method(RecommendationEngine $engine): View
    {
        return view('consultations.method', ['example' => $engine->demonstrate()]);
    }

    public function store(StoreConsultationRequest $request, RecommendationEngine $engine, ConsultationHistory $consultations): RedirectResponse
    {
        $result = $engine->recommend($request->safe()->only([
            'area', 'days', 'pain', 'age', 'fitness', 'equipment', 'red_flags',
        ]));
        $result['id'] = (string) Str::uuid();
        $result['created_at'] = now()->toIso8601String();

        $user = $request->user();
        if ($user !== null) {
            $saveSummary = $request->boolean('save_summary');

            if ($saveSummary) {
                $consultations->saveSummary($user, $result);
            }

            $request->session()->put('consultation_preview', [
                'owner' => $user->getKey(),
                'result' => $result,
                'saved' => $saveSummary,
            ]);

            return redirect()->route('consultations.show', $result['id']);
        }

        $history = $request->session()->get('consultations', []);
        array_unshift($history, $result);
        $request->session()->put('consultations', array_slice($history, 0, 20));

        return redirect()->route('consultations.show', $result['id']);
    }

    public function show(Request $request, string $id, ConsultationHistory $consultations): Response
    {
        $user = $request->user();
        if ($user !== null) {
            $preview = $request->session()->get('consultation_preview', []);
            if (($preview['owner'] ?? null) === $user->getKey() && ($preview['result']['id'] ?? null) === $id) {
                return response()->view('consultations.show', [
                    'result' => $preview['result'],
                    'saved' => $preview['saved'],
                ])->header('Cache-Control', 'private, no-store');
            }

            $summary = $consultations->find($user, $id);
            abort_if($summary === null, 404);

            return response()->view('consultations.show', ['result' => $summary, 'summaryOnly' => true])
                ->header('Cache-Control', 'private, no-store');
        }

        $result = collect($request->session()->get('consultations', []))->firstWhere('id', $id);
        abort_if($result === null, 404);

        return response()->view('consultations.show', ['result' => $result])->header('Cache-Control', 'private, no-store');
    }

    public function history(Request $request, ConsultationHistory $consultations): Response
    {
        $user = $request->user();

        return response()->view('consultations.history', [
            'history' => $user === null ? $request->session()->get('consultations', []) : $consultations->summaries($user),
            'accountHistory' => $user !== null,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function clearHistory(Request $request, ConsultationHistory $consultations): RedirectResponse
    {
        if ($request->user() !== null) {
            $consultations->clear($request->user());
            $request->session()->forget('consultation_preview');

            return redirect()->route('consultations.history')->with('status', 'Riwayat akun telah dihapus.');
        }

        $request->session()->forget('consultations');

        return redirect()->route('consultations.history')->with('status', 'Riwayat sesi ini telah dihapus.');
    }
}
