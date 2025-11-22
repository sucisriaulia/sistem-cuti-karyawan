<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // ← WAJIB ADA
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'full_name',
        'role',
        'division_id',
        'phone',
        'address',
        'photo',
        'is_active',
        'join_date',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'join_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    // ========== RELATIONSHIPS ==========

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function leaveQuota()
    {
        return $this->hasOne(LeaveQuota::class)->where('year', date('Y'));
    }

    public function approvals()
    {
        return $this->hasMany(LeaveApproval::class, 'approver_id');
    }

    // ========== HELPER METHODS ==========

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isKetua()
    {
        return $this->role === 'ketua_divisi';
    }

    public function isHRD()
    {
        return $this->role === 'hrd';
    }

    public function isKaryawan()
    {
        return $this->role === 'karyawan';
    }

    // Cek apakah user ini adalah ketua dari user lain
    public function isLeaderOf($userId)
    {
        if (!$this->isKetua()) {
            return false;
        }

        $member = User::find($userId);
        return $member && $member->division_id === $this->division_id;
    }
}
