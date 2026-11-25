<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Services\PetService;
use Inertia\Inertia;
use Inertia\Response;

class PetProfileController extends Controller
{
    /**
     * The public page of a cat. Only the id and name of the owner are loaded, so their email is not shared.
     */
    public function show(Pet $pet, PetService $petService): Response
    {
        $petService->applyDecay($pet);
        $pet->load('user:id,name');

        return Inertia::render('pets/show', [
            'pet' => $pet,
            'requiredExperience' => $pet->requiredExperience(),
        ]);
    }
}
