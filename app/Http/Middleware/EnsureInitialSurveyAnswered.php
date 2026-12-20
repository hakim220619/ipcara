<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mahasiswa menjawab pertanyaan awal (riwayat pembelajaran PPI & praktik RS) sebelum masuk ke pre-test.
 */
class EnsureInitialSurveyAnswered
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->needsInitialSurvey()) {
            return to_route('pertanyaan-awal.show');
        }

        return $next($request);
    }
}
