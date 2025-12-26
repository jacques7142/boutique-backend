<?php

// app/Models/ProductReturn.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductReturn extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'sale_id',
        'user_id',
        'refund_amount',
        'reason',
        'status',
        'return_date',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'return_date' => 'datetime',
    ];

    // Relations
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}