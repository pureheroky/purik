<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Pet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ItemController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/items/index', [
            'items' => Item::orderBy('id')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/items/create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:500'],
            'category' => ['required', Rule::in(Item::CATEGORIES)],
            'price' => ['required', 'integer', 'min:1', 'max:1000'],
            'effect_stat' => ['required', Rule::in(Pet::STATS)],
            'effect_value' => ['required', 'integer', 'min:1', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,gif,webp', 'max:1024'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->storeImage($request->file('image'));
        }

        $item = Item::create($validated);

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$item->name} was added to the shop."]);

        return to_route('admin.items.show', $item);
    }

    public function show(Item $item): Response
    {
        return Inertia::render('admin/items/show', [
            'item' => $item,
            'ownersCount' => $item->inventoryItems()->count(),
        ]);
    }

    public function edit(Item $item): Response
    {
        return Inertia::render('admin/items/edit', [
            'item' => $item,
        ]);
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:500'],
            'category' => ['required', Rule::in(Item::CATEGORIES)],
            'price' => ['required', 'integer', 'min:1', 'max:1000'],
            'effect_stat' => ['required', Rule::in(Pet::STATS)],
            'effect_value' => ['required', 'integer', 'min:1', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,gif,webp', 'max:1024'],
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($item);
            $validated['image_path'] = $this->storeImage($request->file('image'));
        }

        $item->update($validated);

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$item->name} was saved."]);

        return to_route('admin.items.show', $item);
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();
        $this->deleteImage($item);

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$item->name} was removed from the shop."]);

        return to_route('admin.items.index');
    }

    private function storeImage(UploadedFile $image): string
    {
        return '/storage/'.$image->store('items', 'public');
    }

    /**
     * Only uploaded pictures are deleted. The pictures of the seeded items live in public/images.
     */
    private function deleteImage(Item $item): void
    {
        if ($item->image_path !== null && str_starts_with($item->image_path, '/storage/')) {
            Storage::disk('public')->delete(Str::after($item->image_path, '/storage/'));
        }
    }
}
