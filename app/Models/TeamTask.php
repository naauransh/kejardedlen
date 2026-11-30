<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamTask extends Model
{
    protected $fillable = [
        'team_id',
        'created_by',
        'judul',
        'deskripsi',
        'prioritas',
        'deadline',
        'status',
        'parent_id',
    ];

    public function team()
    {
        return $this->bslongsTo(Team::class);
    }

    public function creator()
    {
        return $this->belonsTo(User::class, 'created_by');
    }

    public function parentTask()
    {
        return $this->belongsTo(TeamTask::class, 'parent_id');
    }

    public function subTasks()
    {
        return $this->hasMany(teamTask::class, 'parent_id');
    }
}
