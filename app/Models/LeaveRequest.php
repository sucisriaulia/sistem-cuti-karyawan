<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'leave_type',
        'request_date',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'address_during_leave',
        'emergency_contact',
        'doctor_note',
        'status',
        'rejection_note',
        'cancellation_reason'
    ];

    protected $casts = [
        'request_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Relationship: LeaveRequest dimiliki oleh User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: LeaveRequest memiliki banyak approvals
    public function approvals()
    {
        return $this->hasMany(LeaveApproval::class);
    }

    // Helper method: cek apakah bisa dibatalkan
    public function canBeCancelled()
    {
        return $this->status === 'pending';
    }

    // Helper method: cek apakah sudah disetujui
    public function isApproved()
    {
        return $this->status === 'approved';
    }
}