<?php

namespace App\Http\Controllers;

use App\Services\ConsultationKnowledge;
use App\Services\ExerciseCatalog;
use Illuminate\View\View;

class AdminKnowledgeController extends Controller
{
    public function index(ConsultationKnowledge $knowledge, ExerciseCatalog $catalog): View
    {
        $rules = $knowledge->rules();
        $exercises = $catalog->all();

        return view('admin.knowledge', [
            'rules' => $rules,
            'signature' => $knowledge->signature($rules, $exercises),
            'review' => $knowledge->review($rules, $exercises),
            'references' => config('backtofit.clinical_references'),
        ]);
    }
}
