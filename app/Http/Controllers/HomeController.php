<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Pet;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $data = Cache::remember('welcome', now()->addHour(), fn () => [
            'items' => Item::orderBy('id')->take(8)->get(['id', 'name', 'image_path'])->toArray(),
            'petsCount' => Pet::count(),
        ]);

        return Inertia::render('welcome', $data);
    }
}
