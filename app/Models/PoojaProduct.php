<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoojaProduct extends Model
{
    use HasFactory;

    protected $table = 'pooja_products';

    protected $fillable = [
        'name',
        'price',
        'cost',
        'category',
        'description',
        'quantity',
        'min_quantity',
        'image',
        'status',
    ];


    public function salesItems()
    {
        return $this->hasMany(Sales_item::class, 'items_id');
    }
}
