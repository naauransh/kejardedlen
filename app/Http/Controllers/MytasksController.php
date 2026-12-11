<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Mytasks;
use Illuminate\Http\Request;

class MytasksController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');
        $prioritas = $request->query('prioritas', '');

        $query = Mytasks::where('user_id', auth()->id())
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

        return view('user.mytasks.index', compact('task', 'search', 'status', 'prioritas'));
    }

    public function create(Request $request)
    {
        return view('user.mytasks.create');
    }

    public function store(Request $request)
    {
        // 1. validasi data
        $data = $request->validate([
            'judul' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'deadline' => 'required|date',
            'status' => 'required|in:belum,proses,selesai',
        ]);

        // 2. membuat data tugas baru
        $task = new Mytasks();

        // 3. mengisi data tugas
        $task->judul = $data['judul'];
        $task->deskripsi = $data['deskripsi'] ?? null;
        $task->prioritas = $data['prioritas'];
        $task->deadline = $data['deadline'];
        $task->status = $data['status'];
        $task->user_id = auth()->id();

        // 4. menyimpan data
        $task->save();

        // 5. kembali ke halaman tugas
        return redirect()->route('user.mytasks.index')
            ->with('success', 'Tugas Berhasil Ditambahkan');
    }

    public function detail($id)
    {
        $task = Mytasks::where('user_id', auth()->id())->findOrFail($id);

        $totalSubtasks = $task->subTasks()->count();

        $completedSubtasks = $task->subTasks()
            ->where('status', 'selesai')
            ->count();

        $progress = $totalSubtasks > 0 ? round(($completedSubtasks / $totalSubtasks) * 100) : 0;

        return view('user.mytasks.detail', compact(
            'task',
            'totalSubtasks',
            'completedSubtasks',
            'progress'
        ));
    }

    public function edit($id)
    {
        $task = Mytasks::where('user_id', auth()->id())->with('subTasks')->findOrfail($id);
        return view('user.mytasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        // 1. validasi data
        $data = $request->validate([
            'judul' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'deadline' => 'required|date',
            'status' => 'required|in:belum,proses,selesai',
            'subtasks' => 'nullable|array',
            'subtasks.*' => 'required|string|max:255',
        ]);

        // 2. membuat data tugas baru
        $task = Mytasks::where('user_id', auth()->id())->findOrfail($id);

        // 3. mengisi data tugas
        $task->judul = $data['judul'];
        $task->deskripsi = $data['deskripsi'] ?? null;
        $task->prioritas = $data['prioritas'];
        $task->deadline = $data['deadline'];
        $task->status = $data['status'];
        $task->user_id = auth()->id();

        // 4. menyimpan data
        $task->save();

        foreach ($data['subtasks'] ?? [] as $subtaskId => $judul) {
            $task->subTasks()
                ->where('id', $subtaskId)
                ->update(['judul' => $judul]);
        }

        // 5. kembali ke halaman tugas
        return redirect()->route('user.mytasks.index')
            ->with('success', 'Tugas Berhasil Ditambahkan');
    }

    public function delete($id)
    {
        // 1. cari tugas user yang sedang login
        $task = Mytasks::where('user_id', auth()->id())->findOrfail($id);

        // 2. hapus tugas
        $task->delete();

        // 3. kembali kehalaman tugas
        return redirect()->route('user.mytasks.index')
            ->with('success', 'Tugas Berhasil Dihapus');
    }

    public function storeSubtask(Request $request, $id)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:100',
        ]);

        $parent = Mytasks::where('user_id', auth()->id())
            ->findOrFail($id);

        Mytasks::create([
            'judul' => $data['judul'],
            'deskripsi' => null,
            'prioritas' => $parent->prioritas,
            'deadline' => $parent->deadline,
            'status' => 'belum',
            'user_id' => auth()->id(),
            'parent_id' => $parent->id,
        ]);

        return redirect()->route('user.mytasks.detail', $parent->id);
    }

    public function deleteSubtask($id, $subtaskId)
    {
        $parent = Mytasks::where('user_id', auth()->id())->findOrFail($id);

        $subtask = Mytasks::where('user_id', auth()->id())
            ->where('parent_id', $parent->id)
            ->findOrFail($subtaskId);

        $subtask->delete();

        return redirect()->route('user.mytasks.edit', $parent->id);
    }

    public function toggleSubtask($id, $subtaskId)
    {
        $parent = Mytasks::where('user_id', auth()->id())
            ->findOrFail($id);

        $subtask = Mytasks::where('user_id', auth()->id())
            ->where('parent_id', $parent->id)
            ->findOrFail($subtaskId);

        $subtask->status = $subtask->status == 'selesai' ? 'belum' : 'selesai';

        $subtask->save();

        return redirect()->route('user.mytasks.detail', $parent->id);
    }


    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:belum,proses,selesai'
        ]);

        $task = Mytasks::where('user_id', auth()->id())
            ->whereNull('parent_id')
            ->findOrFail($id);

        $task->status = $data['status'];

        if ($data['status'] === 'selesai') {
            $task->completed_at = $task->completed_at ?? now();
        } else {
            $task->completed_at = null;
        }

        $task->save();

        return redirect()->route('user.mytasks.index');
    }
}
