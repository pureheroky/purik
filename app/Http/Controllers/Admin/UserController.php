<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    use PasswordValidationRules, ProfileValidationRules;

    public function index(): Response
    {
        return Inertia::render('admin/users/index', [
            'users' => User::with('pet')->orderBy('name')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/users/create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            'coins' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_admin' => ['boolean'],
        ]);

        $user = new User($validated);
        $user->coins = $validated['coins'];
        $user->is_admin = $request->boolean('is_admin');
        $user->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$user->name} was added."]);

        return to_route('admin.users.show', $user);
    }

    public function show(User $user): Response
    {
        $user->load(['pet', 'inventoryItems.item']);

        return Inertia::render('admin/users/show', [
            'user' => $user,
        ]);
    }

    public function edit(User $user): Response
    {
        return Inertia::render('admin/users/edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            ...$this->profileRules($user->id),
            'coins' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_admin' => ['boolean'],
        ]);

        if ($user->is($request->user()) && ! $request->boolean('is_admin')) {
            throw ValidationException::withMessages([
                'is_admin' => "You can't take away your own admin rights.",
            ]);
        }

        $user->fill($validated);
        $user->coins = $validated['coins'];
        $user->is_admin = $request->boolean('is_admin');
        $user->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$user->name} was saved."]);

        return to_route('admin.users.show', $user);
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete-user', $user);

        $user->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$user->name} was deleted together with their cat and items."]);

        return to_route('admin.users.index');
    }
}
