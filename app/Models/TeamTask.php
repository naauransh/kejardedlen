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
    'completed_by',
];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function parentTask()
    {
        return $this->belongsTo(TeamTask::class, 'parent_id');
    }

    public function subTasks()
    {
        return $this->hasMany(TeamTask::class, 'parent_id');
    }
    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
}
