<?php

namespace App\Models;

use App\Enums\ProductType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'type',
        'name',
        'slug',
        'description',
        'image',
        'base_price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
            'base_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function priceLists()
    {
        return $this->hasMany(PriceList::class);
    }

    public function activePriceList()
    {
        return $this->hasOne(PriceList::class)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            })
            ->latest();
    }

    public function getCurrentPriceAttribute(): float
    {
        $priceList = $this->activePriceList;
        return $priceList ? (float) $priceList->price : (float) $this->base_price;
    }
}
