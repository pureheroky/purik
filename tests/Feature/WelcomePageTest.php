<?php

use App\Models\Item;
use App\Models\Pet;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

test('the welcome page shows the shop items and how many cats were adopted', function () {
    Item::factory()->count(10)->create();
    Pet::factory()->count(3)->create();

    $response = $this->get(route('home'));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('welcome')
        ->has('items', 8)
        ->where('petsCount', 3)
    );
});

test('the welcome page is cached until an item changes', function () {
    Item::factory()->create();
    $this->get(route('home'));

    DB::table('items')->insert(Item::factory()->raw());

    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('items', 1));

    Item::factory()->create();

    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('items', 3));
});

test('a new cat clears the cache of the welcome page', function () {
    Pet::factory()->create();
    $this->get(route('home'));

    Pet::factory()->create();

    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('petsCount', 2));
});

test('care actions do not clear the cache of the welcome page', function () {
    $pet = Pet::factory()->create();
    $this->get(route('home'));
    DB::table('pets')->insert(Pet::factory()->raw());

    $pet->update(['satiety' => 50]);

    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('petsCount', 1));
});
