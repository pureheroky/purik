<?php

namespace App\Models;

use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

#[Fillable(['name', 'description', 'category', 'price', 'effect_stat', 'effect_value', 'image_path'])]
class Item extends Model
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory;

    public const CATEGORIES = ['food', 'toy', 'hygiene', 'energy'];

    /**
     * The welcome page shows the shop items, so its cache is cleared when they change.
     */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('welcome'));
        static::deleted(fn () => Cache::forget('welcome'));
    }

    /**
     * @return HasMany<InventoryItem, $this>
     */
    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }
}
