<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'stock',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function addStock(int $quantity): void
    {
        $this->increment('stock', $quantity);
    }

    public function reduceStock(int $quantity): void
    {
        $this->decrement('stock', $quantity);
    }
}
