<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Mytasks extends Model
{
    protected $table = 'mytasks';
    protected $fillable = [
        'judul',
        'deskripsi',
        'prioritas',
        'deadline',
        'status',
        'user_id',
        'parent_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function parentTasks()
    {
        return $this->belongsTo(Mytasks::class, 'parent_id');
    }

    public function subTasks()
    {
        return $this->hasMany(Mytasks::class, 'parent_id');
    }
}
