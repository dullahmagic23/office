<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'item_name',
        'description',
        'quantity',
        'unit_price',
        'total_price'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            if (empty($item->total_price)) {
                $item->total_price = $item->quantity * $item->unit_price;
            }
        });

        static::saved(function ($item) {
            // Update purchase total when item is saved
            $item->purchase->updateTotalAmount();
        });

        static::deleted(function ($item) {
            // Update purchase total when item is deleted
            $item->purchase->updateTotalAmount();
        });
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
}
