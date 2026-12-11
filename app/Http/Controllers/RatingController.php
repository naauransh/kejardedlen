<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:200',
        ]);

        $user = auth()->user();

        // Cek apakah user sudah pernah memberi rating
        if ($user->ratings()->exists()) {
            return back()->with('error', 'Kamu sudah pernah memberikan rating.');
        }

        // Simpan rating
        Rating::create([
            'user_id' => $user->id,
            'rating' => $request->rating,
            'ulasan' => $request->ulasan,
        ]);

        return back()->with('success', 'Terima kasih sudah memberikan rating!');
    }
}
