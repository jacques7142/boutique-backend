<?php

// app/Models/Sale.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_number',
        'user_id',
        'total_amount',
        'tax_amount',
        'discount_amount',
        'payment_method',
        'status',
        'sale_date',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'sale_date' => 'datetime',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function return()
    {
        return $this->hasOne(ProductReturn::class);
    }

    // Generate unique sale number
    public static function generateSaleNumber()
    {
        $prefix = 'VTE';
        $date = date('Ymd');
        $lastSale = self::whereDate('created_at', today())->latest()->first();
        $number = $lastSale ? intval(substr($lastSale->sale_number, -4)) + 1 : 1;
        
        return $prefix . $date . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}