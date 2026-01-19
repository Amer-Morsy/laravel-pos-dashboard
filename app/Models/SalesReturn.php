<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_number',
        'order_id',
        'customer_id',
        'date',
        'reason',
        'total',
        'status',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'total' => 'decimal:2',
    ];

    /**
     * Get the order associated with this return
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the customer associated with this return
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Generate unique return number
     */
    public static function generateReturnNumber(): string
    {
        $prefix = 'RET-';
        $date = now()->format('Ymd');
        $lastReturn = self::whereDate('created_at', today())->latest()->first();
        
        if ($lastReturn) {
            $lastNumber = (int) substr($lastReturn->return_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . $date . '-' . $newNumber;
    }
}
