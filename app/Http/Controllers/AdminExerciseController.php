<?php

namespace App\Http\Controllers;

use App\Services\ExerciseCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminExerciseController extends Controller
{
    public function create(): View
    {
        return view('admin.edit-exercise', ['exercise' => null, 'canEditClassification' => true]);
    }

    public function store(Request $request, ExerciseCatalog $catalog): RedirectResponse
    {
        $code = $catalog->create($this->validateDetails($request, true, requireVideo: true));

        return redirect()->route('admin.exercises.edit', $code)
            ->with('status', 'Latihan baru ditambahkan.');
    }

    public function edit(string $exercise, ExerciseCatalog $catalog): View
    {
        $entry = $catalog->all()[$exercise] ?? null;
        abort_if($entry === null, 404);

        return view('admin.edit-exercise', [
            'exercise' => $entry,
            'canEditClassification' => ! isset(config('backtofit.exercises')[$exercise]),
        ]);
    }

    public function update(Request $request, string $exercise, ExerciseCatalog $catalog): RedirectResponse
    {
        $entry = $catalog->all()[$exercise] ?? null;
        abort_if($entry === null, 404);

        $catalog->save($exercise, $this->validateDetails(
            $request,
            ! isset(config('backtofit.exercises')[$exercise]),
            requireVideo: empty($entry['video_url']),
        ));

        return redirect()->route('admin.exercises.edit', $exercise)
            ->with('status', 'Perubahan latihan disimpan.');
    }

    /** @return array{name: string, goal: string, dose: string, equipment: string, target: string, safety: string, area?: string, phase?: string, instructions?: ?string, guide_url?: ?string, image_url?: ?string, video_url?: string} */
    private function validateDetails(Request $request, bool $canEditClassification, bool $requireVideo): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:160'],
            'goal' => ['required', 'string', 'max:1000'],
            'dose' => ['required', 'string', 'max:255'],
            'equipment' => ['required', 'string', 'max:255'],
            'target' => ['required', 'string', 'max:255'],
            'safety' => ['required', 'string', 'max:1000'],
            'instructions' => ['sometimes', 'nullable', 'string', 'max:1500'],
            'video_url' => [...($requireVideo ? [] : ['sometimes']), 'required', 'url:https', 'max:500'],
            'guide_url' => ['sometimes', 'nullable', 'url:https', 'max:500'],
            'image_url' => ['sometimes', 'nullable', 'url:https', 'max:500'],
        ];

        if ($canEditClassification) {
            $rules['area'] = ['required', 'string', Rule::in(array_keys(config('backtofit.areas')))];
            $rules['phase'] = ['required', 'string', Rule::in(array_keys(config('backtofit.phases')))];
        }

        return $request->validate($rules, [
            'required' => 'Bagian ini wajib diisi.',
            'video_url.required' => 'Masukkan tautan video latihan.',
            'string' => 'Masukkan teks yang valid.',
            'max.string' => 'Gunakan paling banyak :max karakter.',
            'url' => 'Masukkan tautan HTTPS yang valid.',
            'area.in' => 'Pilih area latihan yang tersedia.',
            'phase.in' => 'Pilih fase latihan yang tersedia.',
        ]);
    }
}
