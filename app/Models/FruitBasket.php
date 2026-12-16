<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FruitBasket extends Model
{
    use HasFactory;

    protected $table = 'fruit_baskets';

    protected $fillable = [
        'name',
        'price',
        'qty',
        'category',
        'description',
        'status',
        'total_fruit_cost'
    ];

    public function fruits()
    {
        return $this->belongsToMany(Fruit::class, 'fruit_basket_fruit')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function salesItems()
    {
        return $this->hasMany(Sales_item_fb::class, 'fb_id');
    }
}
