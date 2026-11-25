<?php

use App\Models\Pet;
use App\Models\User;
use App\Notifications\PetAdopted;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

test('guests cannot manage cats', function () {
    $response = $this->get(route('admin.pets.index'));

    $response->assertRedirect(route('login'));
});

test('players who are not admins cannot manage cats', function () {
    $player = User::factory()->create();
    $pet = Pet::factory()->create();

    $response = $this->actingAs($player)->delete(route('admin.pets.destroy', $pet));

    $response->assertForbidden();
    $this->assertModelExists($pet);
});

test('admins see all cats with their owners', function () {
    $admin = User::factory()->admin()->create();
    Pet::factory()->for(User::factory()->create(['name' => 'Bob']))->create();
    Pet::factory()->create();

    $response = $this->actingAs($admin)->get(route('admin.pets.index'));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/pets/index')
        ->has('pets', 2)
        ->has('pets.0.user')
    );
});

test('only players without a cat can get a new one', function () {
    $admin = User::factory()->admin()->create(['name' => 'Admin']);
    Pet::factory()->for(User::factory()->create(['name' => 'Bob']))->create();

    $response = $this->actingAs($admin)->get(route('admin.pets.create'));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/pets/create')
        ->has('users', 1)
        ->where('users.0.name', 'Admin')
    );
});

test('admins can give a cat to a player', function () {
    Notification::fake();
    $admin = User::factory()->admin()->create();
    $player = User::factory()->create();

    $response = $this->actingAs($admin)->post(route('admin.pets.store'), [
        'user_id' => $player->id,
        'name' => 'Tom',
    ]);

    $pet = $player->pet()->first();
    $response->assertRedirect(route('admin.pets.show', $pet));
    expect($pet->name)->toBe('Tom');
    Notification::assertSentTo($player, PetAdopted::class);
});

test('a player cannot get a second cat', function () {
    $admin = User::factory()->admin()->create();
    $pet = Pet::factory()->create();

    $response = $this->actingAs($admin)->post(route('admin.pets.store'), [
        'user_id' => $pet->user_id,
        'name' => 'Tom',
    ]);

    $response->assertSessionHasErrors(['user_id' => 'This player already has a cat.']);
    $this->assertDatabaseCount('pets', 1);
});

test('the cat page shows the needs as they are now', function () {
    $admin = User::factory()->admin()->create();
    $pet = Pet::factory()->create([
        'satiety' => 100,
        'last_decay_at' => now()->subMinutes(30),
    ]);

    $response = $this->actingAs($admin)->get(route('admin.pets.show', $pet));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/pets/show')
        ->where('pet.satiety', 94)
        ->where('pet.user.id', $pet->user_id)
    );
});

test('admins can rename a cat and refill its needs', function () {
    $admin = User::factory()->admin()->create();
    $pet = Pet::factory()->create([
        'name' => 'Rude name',
        'satiety' => 5,
        'last_decay_at' => now()->subDay(),
    ]);

    $response = $this->actingAs($admin)->put(route('admin.pets.update', $pet), [
        'name' => 'Tom',
        'satiety' => 100,
        'happiness' => 100,
        'energy' => 100,
        'cleanliness' => 100,
    ]);

    $response->assertRedirect(route('admin.pets.show', $pet));

    $this->actingAs($pet->user)->get(route('game'))->assertInertia(fn (Assert $page) => $page
        ->where('pet.name', 'Tom')
        ->where('pet.satiety', 100)
    );
});

test('the needs of a cat must be between 0 and 100', function () {
    $admin = User::factory()->admin()->create();
    $pet = Pet::factory()->create(['satiety' => 50]);

    $response = $this->actingAs($admin)->put(route('admin.pets.update', $pet), [
        'name' => $pet->name,
        'satiety' => 101,
        'happiness' => -1,
        'energy' => 100,
        'cleanliness' => 100,
    ]);

    $response->assertSessionHasErrors([
        'satiety' => 'The satiety field must not be greater than 100.',
        'happiness' => 'The happiness field must be at least 0.',
    ]);
    expect($pet->fresh()->satiety)->toBe(50);
});

test('after the cat is deleted the owner can adopt a new one', function () {
    $admin = User::factory()->admin()->create();
    $pet = Pet::factory()->create();

    $response = $this->actingAs($admin)->delete(route('admin.pets.destroy', $pet));

    $response->assertRedirect(route('admin.pets.index'));
    $this->assertModelMissing($pet);
    $this->actingAs($pet->user)->get(route('game'))->assertRedirect(route('pet.create'));
});
