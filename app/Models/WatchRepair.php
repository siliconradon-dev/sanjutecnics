<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class WatchRepair extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_no',
        'customer_name',
        'customer_mobile',
        'item_description',
        'repair_description',
        'image',
        'job_fee',
        'advance_fee',
        'status',
        'start_date',
        'completion_date',
        'created_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'completion_date' => 'date',
        'job_fee' => 'decimal:2',
        'advance_fee' => 'decimal:2'
    ];

    // Generate unique job number
    public static function generateJobNo()
    {
        $prefix = 'MR' . date('y');
        $lastJob = self::where('job_no', 'like', $prefix . '%')
                      ->orderBy('job_no', 'desc')
                      ->first();
        
        if ($lastJob) {
            $lastNumber = intval(substr($lastJob->job_no, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    // Relationship with User
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Get remaining balance
    public function getRemainingBalanceAttribute()
    {
        return $this->job_fee - $this->advance_fee;
    }

    // Status badge color
    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'Pending' => 'bg-yellow-100 text-yellow-800',
            'Complete' => 'bg-green-100 text-green-800',
            'Impossible' => 'bg-red-100 text-red-800',
            'Returned' => 'bg-blue-100 text-blue-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }
}
