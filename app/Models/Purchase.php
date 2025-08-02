<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchasable_id',
        'purchasable_type',
        'purchase_number',
        'total_amount',
        'purchase_date',
        'status',
        'notes',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($purchase) {
            if (empty($purchase->purchase_number)) {
                $purchase->purchase_number = self::generatePurchaseNumber();
            }
        });

        static::created(function ($purchase) {
            // Create expense when purchase is created
            $purchase->createExpense();
        });

        static::updated(function ($purchase) {
            // Update expense when purchase is updated
            if ($purchase->wasChanged('total_amount') || $purchase->wasChanged('status')) {
                $purchase->updateExpense();
            }
        });
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function expense()
    {
        return $this->hasOne(Expense::class, 'purchase_id');
    }

    public function purchasable()
    {
        return $this->morphTo();
    }

    public static function generatePurchaseNumber()
    {
        $prefix = 'PUR';
        $year = date('Y');
        $month = date('m');

        $lastPurchase = self::where('purchase_number', 'like', "{$prefix}{$year}{$month}%")
            ->orderBy('purchase_number', 'desc')
            ->first();

        if ($lastPurchase) {
            $lastNumber = intval(substr($lastPurchase->purchase_number, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function createExpense()
    {
        $purchasableName = $this->purchasable ? $this->purchasable->name : '';
        return $this->expense()->create([
            'type' => 'purchase',
            'amount' => $this->total_amount,
            'date' => $this->purchase_date,
            'description' => "Purchase #{$this->purchase_number} from {$purchasableName}",
            'purchase_id' => $this->id
        ]);
    }

    public function updateExpense()
    {
        if ($this->expense) {
            $purchasableName = $this->purchasable ? $this->purchasable->name : '';
            $this->expense->update([
                'amount' => $this->total_amount,
                'description' => "Purchase #{$this->purchase_number} from {$purchasableName}"
            ]);
        }
    }

    public function calculateTotal()
    {
        return $this->items()->sum('total_price');
    }

    public function updateTotalAmount()
    {
        $this->update(['total_amount' => $this->calculateTotal()]);
    }
}
