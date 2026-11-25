<?php

use App\Models\InventoryItem;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('guests cannot manage players', function () {
    $response = $this->get(route('admin.users.index'));

    $response->assertRedirect(route('login'));
});

test('players who are not admins cannot manage players', function () {
    $player = User::factory()->create();
    $otherPlayer = User::factory()->create();

    $response = $this->actingAs($player)->delete(route('admin.users.destroy', $otherPlayer));

    $response->assertForbidden();
    $this->assertModelExists($otherPlayer);
});

test('admins see all players with their cats', function () {
    $admin = User::factory()->admin()->create(['name' => 'Admin']);
    Pet::factory()->for(User::factory()->create(['name' => 'Bob']))->create(['name' => 'Tom']);

    $response = $this->actingAs($admin)->get(route('admin.users.index'));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/users/index')
        ->has('users', 2)
        ->where('users.1.name', 'Bob')
        ->where('users.1.pet.name', 'Tom')
    );
});

test('admins can add a player', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'Alice',
        'email' => 'alice@example.com',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
        'coins' => 500,
        'is_admin' => '1',
    ]);

    $alice = User::firstWhere('email', 'alice@example.com');
    $response->assertRedirect(route('admin.users.show', $alice));
    expect($alice)
        ->name->toBe('Alice')
        ->coins->toBe(500)
        ->is_admin->toBeTrue()
        ->and(Hash::check('secret-password', $alice->password))->toBeTrue();
});

test('a player with missing values is not added', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.users.store'), []);

    $response->assertSessionHasErrors([
        'name' => 'The name field is required.',
        'email' => 'The email field is required.',
        'password' => 'The password field is required.',
        'coins' => 'The coins field is required.',
    ]);
    $this->assertDatabaseCount('users', 1);
});

test('the player page shows the cat and the items of the player', function () {
    $admin = User::factory()->admin()->create();
    $player = User::factory()->create();
    Pet::factory()->for($player)->create(['name' => 'Tom']);
    InventoryItem::factory()->for($player)->create(['quantity' => 3]);

    $response = $this->actingAs($admin)->get(route('admin.users.show', $player));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/users/show')
        ->where('user.pet.name', 'Tom')
        ->has('user.inventory_items', 1)
        ->where('user.inventory_items.0.quantity', 3)
        ->has('user.inventory_items.0.item')
    );
});

test('admins can give coins to a player and make them an admin', function () {
    $admin = User::factory()->admin()->create();
    $player = User::factory()->create(['coins' => 10]);

    $response = $this->actingAs($admin)->put(route('admin.users.update', $player), [
        'name' => $player->name,
        'email' => $player->email,
        'coins' => 200,
        'is_admin' => '1',
    ]);

    $response->assertRedirect(route('admin.users.show', $player));
    expect($player->fresh())
        ->coins->toBe(200)
        ->is_admin->toBeTrue();
});

test('a player cannot get an email that another player already uses', function () {
    $admin = User::factory()->admin()->create();
    $player = User::factory()->create();
    User::factory()->create(['email' => 'taken@example.com']);

    $response = $this->actingAs($admin)->put(route('admin.users.update', $player), [
        'name' => $player->name,
        'email' => 'taken@example.com',
        'coins' => 100,
    ]);

    $response->assertSessionHasErrors(['email' => 'The email has already been taken.']);
});

test('admins cannot take away their own admin rights', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->put(route('admin.users.update', $admin), [
        'name' => $admin->name,
        'email' => $admin->email,
        'coins' => 100,
    ]);

    $response->assertSessionHasErrors(['is_admin' => "You can't take away your own admin rights."]);
    expect($admin->fresh()->is_admin)->toBeTrue();
});

test('deleting a player also deletes their cat and items', function () {
    $admin = User::factory()->admin()->create();
    $player = User::factory()->create();
    $pet = Pet::factory()->for($player)->create();
    $inventoryItem = InventoryItem::factory()->for($player)->create();

    $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $player));

    $response->assertRedirect(route('admin.users.index'));
    $this->assertModelMissing($player);
    $this->assertModelMissing($pet);
    $this->assertModelMissing($inventoryItem);
});

test('admins cannot delete themselves', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

    $response->assertForbidden();
    $this->assertModelExists($admin);
});
