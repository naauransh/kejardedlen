<?php

namespace App\Http\Controllers;

use App\Models\Mytasks;
use App\Models\Team;
use App\Models\TeamTask;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalMyTasks = Mytasks::where('user_id', $userId)
            ->whereNull('parent_id')
            ->count();

        $teamId = Team::where('created_by', $userId)
            ->orWhereHas('members', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->pluck('id');

        $totalTeamTasks = TeamTask::whereIn('team_id', $teamId)
            ->WhereNull('parent_id')->count();

        // Data status My Task
        $myTaskStatus = Mytasks::where('user_id', $userId)
            ->whereNull('parent_id')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Data status Team Task
        $teamTaskStatus = TeamTask::whereIn('team_id', $teamId)
            ->whereNull('parent_id')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Gabungkan data untuk diagram
        $chartData = [
            'semua' => [
                'belum' => ($myTaskStatus['belum'] ?? 0) + ($teamTaskStatus['belum'] ?? 0),
                'proses' => ($myTaskStatus['proses'] ?? 0) + ($teamTaskStatus['proses'] ?? 0),
                'selesai' => ($myTaskStatus['selesai'] ?? 0) + ($teamTaskStatus['selesai'] ?? 0),
            ],
            'my-task' => [
                'belum' => $myTaskStatus['belum'] ?? 0,
                'proses' => $myTaskStatus['proses'] ?? 0,
                'selesai' => $myTaskStatus['selesai'] ?? 0,
            ],
            'team-task' => [
                'belum' => $teamTaskStatus['belum'] ?? 0,
                'proses' => $teamTaskStatus['proses'] ?? 0,
                'selesai' => $teamTaskStatus['selesai'] ?? 0,
            ],
        ];

        // Hitung My Task yang terlambat
        $overdueMyTasks = Mytasks::where('user_id', $userId)
            ->whereNull('parent_id')
            ->where('status', '!=', 'selesai')
            ->whereDate('deadline', '<', today())
            ->count();

        // Hitung Team Task yang terlambat
        $overdueTeamTasks = TeamTask::whereIn('team_id', $teamId)
            ->whereNull('parent_id')
            ->where('status', '!=', 'selesai')
            ->whereDate('deadline', '<', today())
            ->count();

        // Total tugas terlambat
        $totalOverdueTasks = $overdueMyTasks + $overdueTeamTasks;


        // Ambil My Task yang mendekati deadline
        $upcomingMyTasks = Mytasks::where('user_id', $userId)
            ->whereNull('parent_id')
            ->where('status', '!=', 'selesai')
            ->whereDate('deadline', '>=', today())
            ->whereDate('deadline', '<=', today()->addDays(3))
            ->get()
            ->map(function ($task) {
                $task->jenis_tugas = 'Tugas Saya';
                return $task;
            });

        // Ambil Team Task yang mendekati deadline
        $upcomingTeamTasks = TeamTask::whereIn('team_id', $teamId)
            ->whereNull('parent_id')
            ->where('status', '!=', 'selesai')
            ->whereDate('deadline', '>=', today())
            ->whereDate('deadline', '<=', today()->addDays(3))
            ->get()
            ->map(function ($task) {
                $task->jenis_tugas = 'Tugas Kelompok';
                return $task;
            });

        // Gabungkan dan urutkan berdasarkan deadline
        $upcomingTasks = $upcomingMyTasks
            ->concat($upcomingTeamTasks)
            ->sortBy('deadline')
            ->values();

        $hasMoreUpcomingTasks = $upcomingTasks->count() > 6;

        $upcomingTasks = $upcomingTasks->take(6);

        // diagram batang untuk menampilkan jumlah tugas yang diselesaikan selama 7 hari terakhir

        // Ambil jumlah My Task yang selesai per tanggal
        $completedMyTasks = Mytasks::where('user_id', $userId)
            ->whereNull('parent_id')
            ->whereNotNull('completed_at')
            ->whereBetween('completed_at', [
                today()->subDays(6)->startOfDay(),
                now()
            ])
            ->selectRaw('DATE(completed_at) as tanggal, COUNT(*) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        // Ambil jumlah Team Task yang selesai per tanggal
        $completedTeamTasks = TeamTask::whereIn('team_id', $teamId)
            ->whereNull('parent_id')
            ->whereNotNull('completed_at')
            ->whereBetween('completed_at', [
                today()->subDays(6)->startOfDay(),
                now()
            ])
            ->selectRaw('DATE(completed_at) as tanggal, COUNT(*) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        // Gabungkan jumlah tugas dari kedua jenis
        $barChartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $tanggal = $date->toDateString();

            $barChartData[] = [
                'hari' => $date->locale('id')->translatedFormat('D'),
                'tanggal' => $tanggal,
                'total' => ($completedMyTasks[$tanggal] ?? 0)
                    + ($completedTeamTasks[$tanggal] ?? 0),
            ];
        }


        return view('user.dashboard', compact('totalMyTasks', 'totalTeamTasks', 'chartData', 'totalOverdueTasks', 'upcomingTasks', 'hasMoreUpcomingTasks', 'barChartData'));
    }
}
