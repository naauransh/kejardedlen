<?php

namespace App\Http\Controllers;

use App\Models\TeamInvitation;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeamInvitationController extends Controller
{
    public function accept($invitationId)
    {
        $invitation = TeamInvitation::where('id', $invitationId)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();

        DB::transaction(function () use ($invitation) {
            TeamMember::firstOrCreate(
                [
                    'team_id' => $invitation->team_id,
                    'user_id' => $invitation->user_id,
                ],
                [
                    'role' => 'member',
                ]
            );

            $invitation->update([
                'status' => 'accepted',
            ]);
        });

        return redirect()->route('user.teamtasks.index')->with('success', 'Undangan berhasil diterima!');
    }

    public function reject($invitationId) 
    {
        $invitation = TeamInvitation::where('id', $invitationId)
        ->where('user_id', auth()->id())
        ->where('status', 'pending')
        ->firstOrFail();

        $invitation->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Undang berhasil ditolak!');
    }
}
