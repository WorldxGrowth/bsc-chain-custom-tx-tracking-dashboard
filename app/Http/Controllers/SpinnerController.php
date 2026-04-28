<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SpinnerController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $lastScore = DB::table('spinner_scores')
            ->where('user_id', $userId)
            ->latest()
            ->value('score');

        $highestScore = DB::table('spinner_scores')
            ->where('user_id', $userId)
            ->max('score');

        return view('spinner', compact('lastScore', 'highestScore'));
    }

    public function play(Request $request)
    {
        // Real unpredictable score
        $score = rand(50, 1200);

        DB::table('spinner_scores')->insert([
            'user_id' => Auth::id(),
            'score' => $score,
            'created_at' => now(),
        ]);

        $highestScore = DB::table('spinner_scores')
            ->where('user_id', Auth::id())
            ->max('score');

        return response()->json([
            'score' => $score,
            'highest' => $highestScore,
        ]);
    }
}
