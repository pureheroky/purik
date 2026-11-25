<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class LeaderboardController extends Controller
{
    public const CACHE_MINUTES = 10;

    public function index(): Response
    {
        $pets = Cache::remember('leaderboard', now()->addMinutes(self::CACHE_MINUTES), function () {
            return Pet::with('user')
                ->orderByDesc('level')
                ->orderByDesc('experience')
                ->orderBy('created_at')
                ->take(10)
                ->get()
                ->map(fn (Pet $pet) => [
                    'id' => $pet->id,
                    'name' => $pet->name,
                    'level' => $pet->level,
                    'experience' => $pet->experience,
                    'owner_id' => $pet->user_id,
                    'owner_name' => $pet->user->name,
                ])
                ->all();
        });

        return Inertia::render('leaderboard', [
            'pets' => $pets,
            'cacheMinutes' => self::CACHE_MINUTES,
        ]);
    }
}
