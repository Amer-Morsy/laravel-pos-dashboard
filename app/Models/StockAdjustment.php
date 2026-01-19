<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'date',
        'product_id',
        'adjustment_type',
        'quantity',
        'reason',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'quantity' => 'integer',
    ];

    /**
     * Get the product associated with this adjustment
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Generate unique reference number
     */
    public static function generateReferenceNumber(): string
    {
        $prefix = 'ADJ-';
        $date = now()->format('Ymd');
        $lastAdjustment = self::whereDate('created_at', today())->latest()->first();
        
        if ($lastAdjustment) {
            $lastNumber = (int) substr($lastAdjustment->reference_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . $date . '-' . $newNumber;
    }
}
