<?php

use App\Models\Pet;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests see the cats with the highest level first', function () {
    Pet::factory()->create(['name' => 'Low', 'level' => 1]);
    Pet::factory()->for(User::factory()->create(['name' => 'Bob']))->create(['name' => 'Top', 'level' => 5]);
    Pet::factory()->create(['name' => 'Middle', 'level' => 3]);

    $response = $this->get(route('leaderboard'));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('leaderboard')
        ->where('pets.0.name', 'Top')
        ->where('pets.0.owner_name', 'Bob')
        ->where('pets.1.name', 'Middle')
        ->where('pets.2.name', 'Low')
    );
});

test('cats with the same level are sorted by XP', function () {
    Pet::factory()->create(['name' => 'Less XP', 'level' => 2, 'experience' => 10]);
    Pet::factory()->create(['name' => 'More XP', 'level' => 2, 'experience' => 40]);

    $response = $this->get(route('leaderboard'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('pets.0.name', 'More XP')
        ->where('pets.1.name', 'Less XP')
    );
});

test('only the top 10 cats are shown', function () {
    Pet::factory()->count(12)->create();

    $response = $this->get(route('leaderboard'));

    $response->assertInertia(fn (Assert $page) => $page->has('pets', 10));
});

test('the leaderboard is cached for 10 minutes', function () {
    Pet::factory()->create(['name' => 'Old leader', 'level' => 2]);
    $this->get(route('leaderboard'));

    Pet::factory()->create(['name' => 'New leader', 'level' => 9]);

    $this->get(route('leaderboard'))->assertInertia(fn (Assert $page) => $page
        ->has('pets', 1)
        ->where('pets.0.name', 'Old leader')
    );

    $this->travel(11)->minutes();

    $this->get(route('leaderboard'))->assertInertia(fn (Assert $page) => $page
        ->has('pets', 2)
        ->where('pets.0.name', 'New leader')
    );
});
