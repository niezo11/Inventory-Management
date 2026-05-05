<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id', 'type', 'quantity', 'remarks', 'created_by'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($movement) {
            $product = $movement->product;
            if ($movement->type === 'stock_in') {
                $product->increment('quantity', $movement->quantity);
            } else {
                $quantity = $movement->quantity;
                if ($product->quantity >= $quantity) {
                    $product->decrement('quantity', $quantity);
                } else {
                    throw new \Exception('Insufficient stock for this movement.');
                }
            }
        });

        static::deleting(function ($movement) {
            $product = $movement->product;
            if ($movement->type === 'stock_in') {
                $product->decrement('quantity', $movement->quantity);
            } else {
                $product->increment('quantity', $movement->quantity);
            }
        });
    }
}
