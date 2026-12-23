<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'content',
        'active',
        'menu_id',
        'price',
        'price_sale',
        'thumb',
    ];

    /**
     * What the customer pays: the sale price when there is one.
     */
    public function finalPrice(): int
    {
        return (int) ($this->price_sale ?: $this->price);
    }

    /**
     * Products without a price are shown in the shop but cannot be ordered online.
     */
    public function isPurchasable(): bool
    {
        return $this->finalPrice() > 0;
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
