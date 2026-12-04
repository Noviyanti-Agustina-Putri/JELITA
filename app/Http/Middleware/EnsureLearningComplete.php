<?php

namespace App\Http\Middleware;

use App\Support\LearningProgress;
use Closure;
use Illuminate\Http\Request;

class EnsureLearningComplete
{
    public function handle(Request $request, Closure $next)
    {
        if (!LearningProgress::allComplete((int) $request->session()->get('auth_siswa_id'))) {
            $message = 'Selesaikan semua bagian materi dan kuis untuk membuka permainan.';
            return $request->expectsJson()
                ? response()->json(['message' => $message], 403)
                : redirect()->route('mini-game')->with('locked_message', $message);
        }
        return $next($request);
    }
}
