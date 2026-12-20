<?php

namespace App\Http\Controllers;

use App\Models\MaterialProgress;
use App\Models\Recommendation;
use App\Models\Test;
use App\Models\TestAttempt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Dashboard mahasiswa yang ringkas: progres materi wajib, skor pre/post-test, dan daftar materi wajib.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return to_route('admin.dashboard');
        }

        $pre = $this->latestAttempt($user, Test::KIND_PRE_TEST);
        $post = $this->latestAttempt($user, Test::KIND_POST_TEST);

        $done = MaterialProgress::query()
            ->where('user_id', $user->id)
            ->where('status', 'selesai')
            ->get()
            ->keyBy('material_id');

        // Materi wajib (modul prioritas lalu materi wajib pelengkap) beserta status belajarnya.
        $materials = Recommendation::query()
            ->with(['material:id,title,slug,is_published', 'topic:id,code,title'])
            ->where('user_id', $user->id)
            ->orderBy('priority')
            ->get()
            ->filter(fn (Recommendation $r) => $r->material?->is_published)
            ->unique('material_id')
            ->values()
            ->map(fn (Recommendation $r) => [
                'title' => $r->material->title,
                'slug' => $r->material->slug,
                'code' => $r->topic?->code,
                'status' => match (true) {
                    ($done[$r->material_id]->mastery_status ?? null) === 'mastery' => 'tuntas',
                    isset($done[$r->material_id]) => 'latihan',
                    default => 'belum',
                },
            ]);

        $next = $materials->firstWhere('status', '!=', 'tuntas');

        return Inertia::render('Dashboard', [
            'stats' => [
                'preTestDone' => $pre !== null,
            ],
            'preTest' => $pre ? [
                'score' => (float) $pre->score,
                'is_passed' => (bool) $pre->is_passed,
            ] : null,
            'postTest' => [
                'score' => $post ? (float) $post->score : null,
                'is_passed' => (bool) $post?->is_passed,
                'unlocked' => $user->canTakePostTest(),
            ],
            'progress' => $user->materialCompletion(),
            'materials' => $materials,
            'nextMaterial' => $next ? ['title' => $next['title'], 'slug' => $next['slug']] : null,
        ]);
    }

    private function latestAttempt(User $user, string $kind): ?TestAttempt
    {
        return TestAttempt::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereHas('test', fn ($q) => $q->where('kind', $kind))
            ->latest('id')
            ->first();
    }
}
