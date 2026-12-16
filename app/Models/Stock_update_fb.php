<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock_update_fb extends Model
{
    use HasFactory;

    protected $table = 'stock_updates_fb';

    protected $fillable = [
        'user_id',
        'fb_id',
        'stock',
        'status',
        'note',
        'signature', // New field for signature image path
    ];

    // Enable timestamps (created_at and updated_at)
    public $timestamps = true;
}
