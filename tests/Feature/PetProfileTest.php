<?php

use App\Models\Pet;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests can see the page of a cat', function () {
    $pet = Pet::factory()->for(User::factory()->create(['name' => 'Bob']))->create(['name' => 'Tom', 'level' => 3]);

    $response = $this->get(route('pets.show', $pet));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('pets/show')
        ->where('pet.name', 'Tom')
        ->where('pet.user.name', 'Bob')
        ->where('requiredExperience', 150)
    );
});

test('the page of a cat does not share the email of the owner', function () {
    $pet = Pet::factory()->create();

    $response = $this->get(route('pets.show', $pet));

    $response->assertInertia(fn (Assert $page) => $page
        ->has('pet.user.name')
        ->missing('pet.user.email')
    );
});

test('the page of a cat shows the needs after the decay', function () {
    $pet = Pet::factory()->create(['satiety' => 50, 'happiness' => 50]);

    $this->travel(30)->minutes();

    $response = $this->get(route('pets.show', $pet));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('pet.satiety', 44)
        ->where('pet.happiness', 47)
    );
});
