<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\TeamMember;

class Team extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'created_by',
    ];

    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}