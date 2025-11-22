<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveQuota extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'year',
        'total_quota',
        'used_quota',
        'remaining_quota'
    ];

    // Relationship: LeaveQuota dimiliki oleh User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper method: kurangi quota
    public function deductQuota($days)
    {
        $this->used_quota += $days;
        $this->remaining_quota -= $days;
        $this->save();
    }

    // Helper method: kembalikan quota
    public function restoreQuota($days)
    {
        $this->used_quota -= $days;
        $this->remaining_quota += $days;
        $this->save();
    }
}