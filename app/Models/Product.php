<?php

// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'barcode',
        'image',
        'category_id',
        'min_stock_alert',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'min_stock_alert' => 'integer',
    ];

    // Relations
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Helpers
    public function isLowStock()
    {
        return $this->quantity <= $this->min_stock_alert;
    }

    public function decrementStock($quantity)
    {
        $this->decrement('quantity', $quantity);
    }

    public function incrementStock($quantity)
    {
        $this->increment('quantity', $quantity);
    }
}
