<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales_item_fb extends Model
{
    use HasFactory;

    protected $table = 'sales_items_fb';

    protected $fillable = [
        'fb_id',
        'sales_id',
        'quantity',
        'discount_type',
        'discount',
        'return_quantity', // 'permanent' : 'non-permanent'
        'status',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sales_id');
    }
    public function item()
    {
        return $this->belongsTo(FruitBasket::class, 'items_id');
    }
}
