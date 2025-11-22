<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_request_id',
        'approver_id',
        'approver_role',
        'status',
        'notes',
        'approved_at'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    // Relationship: LeaveApproval dimiliki oleh LeaveRequest
    public function leaveRequest()
    {
        return $this->belongsTo(LeaveRequest::class);
    }

    // Relationship: LeaveApproval dimiliki oleh User (approver)
    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}