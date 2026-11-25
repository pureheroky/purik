<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Models\User;
use App\Notifications\PetAdopted;
use App\Services\PetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PetController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/pets/index', [
            'pets' => Pet::with('user')->orderBy('name')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/pets/create', [
            'users' => User::doesntHave('pet')->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id', 'unique:pets,user_id'],
            'name' => ['required', 'string', 'max:50'],
        ], [
            'user_id.unique' => 'This player already has a cat.',
        ]);

        $user = User::findOrFail($request->integer('user_id'));

        $pet = $user->pet()->create([
            'name' => $validated['name'],
            'last_decay_at' => now(),
        ]);

        $user->notify(new PetAdopted($pet));

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$user->name} now has a cat named {$pet->name}. We sent them an email."]);

        return to_route('admin.pets.show', $pet);
    }

    public function show(Pet $pet, PetService $petService): Response
    {
        $petService->applyDecay($pet);
        $pet->load('user');

        return Inertia::render('admin/pets/show', [
            'pet' => $pet,
            'requiredExperience' => $pet->requiredExperience(),
        ]);
    }

    public function edit(Pet $pet, PetService $petService): Response
    {
        $petService->applyDecay($pet);

        return Inertia::render('admin/pets/edit', [
            'pet' => $pet,
        ]);
    }

    public function update(Request $request, Pet $pet, PetService $petService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'satiety' => ['required', 'integer', 'min:0', 'max:'.Pet::MAX_STAT],
            'happiness' => ['required', 'integer', 'min:0', 'max:'.Pet::MAX_STAT],
            'energy' => ['required', 'integer', 'min:0', 'max:'.Pet::MAX_STAT],
            'cleanliness' => ['required', 'integer', 'min:0', 'max:'.Pet::MAX_STAT],
        ]);

        $petService->applyDecay($pet);
        $pet->update($validated);

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$pet->name} was saved."]);

        return to_route('admin.pets.show', $pet);
    }

    public function destroy(Pet $pet): RedirectResponse
    {
        $pet->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$pet->name} was deleted. The owner can adopt a new cat."]);

        return to_route('admin.pets.index');
    }
}
