<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamTask;
use Illuminate\Http\Request;

class TeamTaskController extends Controller
{
    public function index($teamId)
    {
        $team = Team::where('id', $teamId)
        ->where(function ($query) {
            $query->where('created_by', auth()->id())
            ->orWhereHas('members', function ($query) {
                $query->where('user_id', auth()->id());
            });
        })
        ->with('members.user')
        ->firstOrFail();

        $task = TeamTask::where('team_id', $team->id)
            ->whereNull('parent_id')
            ->with('creator')
            ->withCount('subTasks')
            ->withCount([
                'subTasks as completed_subtasks_count' => function ($query) {
                    $query->where('status', 'selesai');
                }
            ])
            ->orderByRaw("FIELD(prioritas, 'tinggi', 'sedang', 'rendah')")
            ->orderBy('deadline', 'asc')
            ->get();

        return view('user.teamtasks.thetask', compact('team', 'task'));
    }
}
