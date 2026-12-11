<?php

namespace App\Http\Controllers;

use App\Models\Mytasks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        $totalTasks = Mytasks::where('user_id', $user->id)->count();

        $processTasks = Mytasks::where('user_id', $user->id)
            ->where('status', 'proses')
            ->count();

        $completedTasks = Mytasks::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->count();

        return view('user.profile', compact(
            'user',
            'totalTasks',
            'processTasks',
            'completedTasks'
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        // Validasi nama dan email
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        // Ganti password jika password baru diisi
        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => ['required', 'current_password'],
                'new_password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $user->password = Hash::make($request->new_password);
        }

        // Simpan perubahan
        $user->save();

        return redirect()->route('profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
