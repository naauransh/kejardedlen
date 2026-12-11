<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamTask;
use Illuminate\Http\Request;

class TeamTaskController extends Controller
{
    public function index(Request $request, $teamId)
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

        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');
        $prioritas = $request->query('prioritas', '');

        $query = TeamTask::where('team_id', $team->id)
            ->whereNull('parent_id');

        if ($search !== '') {
            $query->where('judul', 'like', "%{$search}%");
        }

        if (in_array($status, ['belum', 'proses', 'selesai'], true)) {
            $query->where('status', $status);
        }

        if (in_array($prioritas, ['tinggi', 'sedang', 'rendah'], true)) {
            $query->where('prioritas', $prioritas);
        }

        $task = $query
            ->with('creator')
            ->withCount('subTasks')
            ->withCount([
                'subTasks as completed_subtasks_count' => function ($query) {
                    $query->where('status', 'selesai');
                }
            ])
            ->orderByRaw("CASE WHEN status = 'selesai' THEN 1 ELSE 0 END ASC")
            ->orderByRaw("FIELD(prioritas, 'tinggi', 'sedang', 'rendah')")
            ->orderBy('deadline', 'asc')
            ->paginate(6)
            ->withQueryString();

        return view('user.teamtasks.thetask', compact('team', 'task', 'search', 'status', 'prioritas'));
    }

    public function create($teamId)
    {
        $team = Team::where('id', $teamId)
            ->where(function ($query) {
                $query->where('created_by', auth()->id())
                    ->orWhereHas('members', function ($query) {
                        $query->where('user_id', auth()->id());
                    });
            })
            ->firstOrFail();

        return view('user.teamtasks.create', compact('team'));
    }



    public function store(Request $request, $teamId)
    {
        $team = Team::where('id', $teamId)
            ->where(function ($query) {
                $query->where('created_by', auth()->id())
                    ->orWhereHas('members', function ($query) {
                        $query->where('user_id', auth()->id());
                    });
            })
            ->firstOrFail();

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'deadline' => 'required|date',
            'status' => 'required|in:belum,proses,selesai',
        ]);

        TeamTask::create([
            'team_id' => $team->id,
            'created_by' => auth()->id(),
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'prioritas' => $data['prioritas'],
            'deadline' => $data['deadline'],
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('user.teamtasks.thetask', $team->id)
            ->with('success', 'Tugas berhasil ditambahkan!');
    }


    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:belum,proses,selesai'
        ]);

        $task = TeamTask::whereHas('team', function ($query) {
            $query->where('created_by', auth()->id())
                ->orWhereHas('members', function ($query) {
                    $query->where('user_id', auth()->id());
                });
        })->whereNull('parent_id')->findOrFail($id);

        $task->status = $data['status'];

        if ($data['status'] === 'selesai') {
            $task->completed_at = $task->completed_at ?? now();
        } else {
            $task->completed_at = null;
        }

        $task->completed_by = $data['status'] === 'selesai'
            ? auth()->id()
            : null;

        $task->save();

        return back()->with('success', 'Status tugas berhasil diperbarui!');
    }


    public function detail($id)
    {
        $task = TeamTask::whereHas('team', function ($query) {
            $query->where('created_by', auth()->id())
                ->orWhereHas('members', function ($query) {
                    $query->where('user_id', auth()->id());
                });
        })->with('creator')->findOrFail($id);

        $totalSubtasks = $task->subTasks()->count();

        $completedSubtasks = $task->subTasks()
            ->where('status', 'selesai')
            ->count();

        $progress = $totalSubtasks > 0
            ? round(($completedSubtasks / $totalSubtasks) * 100)
            : 0;

        return view('user.teamtasks.detail', compact(
            'task',
            'totalSubtasks',
            'completedSubtasks',
            'progress'
        ));
    }

    public function edit($id)
    {
        $task = TeamTask::whereHas('team', function ($query) {
            $query->where('created_by', auth()->id())
                ->orWhereHas('members', function ($query) {
                    $query->where('user_id', auth()->id());
                });
        })->with('subTasks')->findOrFail($id);

        return view('user.teamtasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'deadline' => 'required|date',
            'status' => 'required|in:belum,proses,selesai',
        ]);

        $task = TeamTask::whereHas('team', function ($query) {
            $query->where('created_by', auth()->id())
                ->orWhereHas('members', function ($query) {
                    $query->where('user_id', auth()->id());
                });
        })->findOrFail($id);

        $task->update($data);

        return redirect()
            ->route('user.teamtasks.thetask', $task->team_id)
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    public function delete($id)
    {
        $task = TeamTask::whereHas('team', function ($query) {
            $query->where('created_by', auth()->id())
                ->orWhereHas('members', function ($query) {
                    $query->where('user_id', auth()->id());
                });
        })->findOrFail($id);

        $teamId = $task->team_id;
        $task->delete();

        return redirect()
            ->route('user.teamtasks.thetask', $teamId)
            ->with('success', 'Tugas berhasil dihapus!');
    }

    public function storeSubtask(Request $request, $id)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
        ]);

        $parent = TeamTask::whereHas('team', function ($query) {
            $query->where('created_by', auth()->id())
                ->orWhereHas('members', function ($query) {
                    $query->where('user_id', auth()->id());
                });
        })->findOrFail($id);

        TeamTask::create([
            'team_id' => $parent->team_id,
            'created_by' => auth()->id(),
            'judul' => $data['judul'],
            'prioritas' => $parent->prioritas,
            'deadline' => $parent->deadline,
            'status' => 'belum',
            'parent_id' => $parent->id,
        ]);

        return back()->with('success', 'Subtask berhasil ditambahkan!');
    }

    public function toggleSubtask($id, $subtaskId)
    {
        $parent = TeamTask::whereHas('team', function ($query) {
            $query->where('created_by', auth()->id())
                ->orWhereHas('members', function ($query) {
                    $query->where('user_id', auth()->id());
                });
        })->findOrFail($id);

        $subtask = $parent->subTasks()->findOrFail($subtaskId);

        if ($subtask->status == 'selesai') {
            $subtask->status = 'belum';
            $subtask->completed_by = null;
        } else {
            $subtask->status = 'selesai';
            $subtask->completed_by = auth()->id();
        }

        $subtask->save();

        return back();
    }

    public function deleteSubtask($id, $subtaskId)
    {
        $parent = TeamTask::whereHas('team', function ($query) {
            $query->where('created_by', auth()->id())
                ->orWhereHas('members', function ($query) {
                    $query->where('user_id', auth()->id());
                });
        })->findOrFail($id);

        $subtask = $parent->subTasks()->findOrFail($subtaskId);
        $subtask->delete();

        return back()->with('success', 'Subtask berhasil dihapus!');
    }
}
