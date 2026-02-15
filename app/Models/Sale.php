<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'user_id',
        'total_amount',
        'subtotal',
        'tax_amount',
        'discount',
        'items_json',
    ];

    protected $casts = [
        'items_json' => 'array',
    ];

    /**
     * Get the user (cashier) who made the sale.
     * IMPORTANT: This relationship points to your custom Register model.
     */
    public function cashier()
    {
        return $this->belongsTo(Register::class, 'user_id');
    }
}