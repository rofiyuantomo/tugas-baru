<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'penitip_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'initial_stock',
        'image',
        'status',
        'commission_rate',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'commission_rate' => 'decimal:2',
    ];

    public function penitip(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penitip_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function soldCount(): int
    {
        return $this->initial_stock - $this->stock;
    }

    public function totalSales(): float
    {
        return $this->soldCount() * $this->price;
    }

    public function commissionAmount(): float
    {
        return $this->totalSales() * ($this->commission_rate / 100);
    }

    public function netEarnings(): float
    {
        return $this->totalSales() - $this->commissionAmount();
    }

    public function averageRating(): float
    {
        return $this->reviews()->avg('rating') ?? 0;
    }
}
