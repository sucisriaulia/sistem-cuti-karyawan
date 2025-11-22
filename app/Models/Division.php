<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'leader_id',
        'established_date'
    ];

    protected $casts = [
        'established_date' => 'date',
    ];

    // Relationship: Division memiliki satu leader (User)
    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    // Relationship: Division memiliki banyak members (Users)
    public function members()
    {
        return $this->hasMany(User::class, 'division_id');
    }
}