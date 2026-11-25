<?php

use App\Models\InventoryItem;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('guests cannot manage items', function () {
    $response = $this->get(route('admin.items.index'));

    $response->assertRedirect(route('login'));
});

test('players who are not admins cannot manage items', function () {
    $player = User::factory()->create();
    $item = Item::factory()->create();

    $response = $this->actingAs($player)->delete(route('admin.items.destroy', $item));

    $response->assertForbidden();
    $this->assertModelExists($item);
});

test('admins see all items', function () {
    $admin = User::factory()->admin()->create();
    Item::factory()->count(3)->create();

    $response = $this->actingAs($admin)->get(route('admin.items.index'));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/items/index')
        ->has('items', 3)
    );
});

test('admins can open the new item page', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.items.create'));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page->component('admin/items/create'));
});

test('admins can add an item to the shop', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.items.store'), [
        'name' => 'Fish',
        'description' => 'Fresh from the river.',
        'category' => 'food',
        'price' => 15,
        'effect_stat' => 'satiety',
        'effect_value' => 25,
    ]);

    $item = Item::firstWhere('name', 'Fish');
    $response->assertRedirect(route('admin.items.show', $item));
    $this->assertDatabaseHas('items', [
        'name' => 'Fish',
        'category' => 'food',
        'price' => 15,
        'effect_stat' => 'satiety',
        'effect_value' => 25,
        'image_path' => null,
    ]);
});

test('the picture of a new item is uploaded', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.items.store'), Item::factory()->raw([
        'image' => UploadedFile::fake()->image('fish.png', 32, 32),
    ]));

    $item = Item::first();
    expect($item->image_path)->toStartWith('/storage/items/');
    Storage::disk('public')->assertExists(str_replace('/storage/', '', $item->image_path));
});

test('only pictures can be uploaded', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.items.store'), Item::factory()->raw([
        'image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
    ]));

    $response->assertSessionHasErrors(['image' => 'The image field must be an image.']);
    $this->assertDatabaseCount('items', 0);
});

test('an item with wrong values is not added', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.items.store'), [
        'name' => '',
        'description' => '',
        'category' => 'weapon',
        'price' => 0,
        'effect_stat' => 'speed',
        'effect_value' => 101,
    ]);

    $response->assertSessionHasErrors([
        'name' => 'The name field is required.',
        'description' => 'The description field is required.',
        'category' => 'The selected category is invalid.',
        'price' => 'The price field must be at least 1.',
        'effect_stat' => 'The selected effect stat is invalid.',
        'effect_value' => 'The effect value field must not be greater than 100.',
    ]);
    $this->assertDatabaseCount('items', 0);
});

test('the item page shows how many players own the item', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create();
    InventoryItem::factory()->count(2)->for($item)->create();

    $response = $this->actingAs($admin)->get(route('admin.items.show', $item));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/items/show')
        ->where('item.id', $item->id)
        ->where('ownersCount', 2)
    );
});

test('admins can open the edit page of an item', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create();

    $response = $this->actingAs($admin)->get(route('admin.items.edit', $item));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/items/edit')
        ->where('item.id', $item->id)
    );
});

test('admins can change an item', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create(['name' => 'Apple', 'price' => 10]);

    $response = $this->actingAs($admin)->put(route('admin.items.update', $item), Item::factory()->raw([
        'name' => 'Golden apple',
        'price' => 30,
    ]));

    $response->assertRedirect(route('admin.items.show', $item));
    expect($item->fresh())
        ->name->toBe('Golden apple')
        ->price->toBe(30);
});

test('a new picture replaces the old one', function () {
    Storage::fake('public');
    Storage::disk('public')->put('items/old.png', 'old picture');
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create(['image_path' => '/storage/items/old.png']);

    $this->actingAs($admin)->put(route('admin.items.update', $item), Item::factory()->raw([
        'image' => UploadedFile::fake()->image('new.png', 32, 32),
    ]));

    Storage::disk('public')->assertMissing('items/old.png');
    Storage::disk('public')->assertExists(str_replace('/storage/', '', $item->fresh()->image_path));
});

test('an item keeps its picture when no new file is chosen', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create(['image_path' => '/images/items/apple.png']);

    $this->actingAs($admin)->put(route('admin.items.update', $item), Item::factory()->raw([
        'name' => 'Green apple',
    ]));

    expect($item->fresh()->image_path)->toBe('/images/items/apple.png');
});

test('an item cannot be changed to wrong values', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create(['price' => 10]);

    $response = $this->actingAs($admin)->put(route('admin.items.update', $item), Item::factory()->raw([
        'price' => -5,
    ]));

    $response->assertSessionHasErrors(['price' => 'The price field must be at least 1.']);
    expect($item->fresh()->price)->toBe(10);
});

test('deleting an item also removes it from the inventories', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create();
    $inventoryItem = InventoryItem::factory()->for($item)->create();

    $response = $this->actingAs($admin)->delete(route('admin.items.destroy', $item));

    $response->assertRedirect(route('admin.items.index'));
    $this->assertModelMissing($item);
    $this->assertModelMissing($inventoryItem);
});

test('deleting an item also deletes its uploaded picture', function () {
    Storage::fake('public');
    Storage::disk('public')->put('items/fish.png', 'picture');
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create(['image_path' => '/storage/items/fish.png']);

    $this->actingAs($admin)->delete(route('admin.items.destroy', $item));

    Storage::disk('public')->assertMissing('items/fish.png');
});
