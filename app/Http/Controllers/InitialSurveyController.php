<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Pertanyaan awal sebelum pre-test:
 *  1. Apakah pernah mendapatkan pembelajaran PPI sebelumnya?
 *  2. Apakah sudah pernah praktik di RS?
 */
class InitialSurveyController extends Controller
{
    public function show(Request $request): Response|RedirectResponse
    {
        if (! $request->user()->needsInitialSurvey()) {
            return to_route('pre-test.index');
        }

        return Inertia::render('pertanyaan-awal/Index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pernah_pembelajaran_ppi' => ['required', 'boolean'],
            'pernah_praktik_rs' => ['required', 'boolean'],
        ], [
            'required' => 'Silakan pilih salah satu jawaban.',
        ]);

        $request->user()->update($validated);

        return to_route('pre-test.index');
    }
}
