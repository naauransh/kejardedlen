<?php

namespace App\Http\Controllers;


use App\Models\Team;
use App\Models\TeamInvitation;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::where('created_by', auth()->id())
            ->orWhereHas('members', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->withCount('members')
            ->latest()
            ->paginate(6, ['*'], 'teams_page');


        $invitations = TeamInvitation::with('team', 'inviter')
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->latest()
            ->paginate(6, ['*'], 'invitations_page');

        return view('user.teamtasks.index', compact('teams', 'invitations'));
    }

    public function create()
    {
        return view('user.teamtasks.createteam');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $team = Team::create([
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? '',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('user.teamtasks.index')->with('success', 'Kelompok berhasil dibuat!');
    }

    public function invite($teamId)
    {
        $team = Team::where('id', $teamId)
            ->where('created_by', auth()->id())
            ->firstOrFail();

        $pendingInvitations = TeamInvitation::with('user')
            ->where('team_id', $team->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('user.teamtasks.invite', compact('team', 'pendingInvitations'));
    }

    public function storeInvite(Request $request, $teamId)
    {
        $team = Team::where('id', $teamId)
            ->where('created_by', auth()->id())
            ->firstOrFail();

        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $data['email'])
            ->firstOrFail();

        if ($team->members()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Anggota tersebut sudah bergabung!');
        }

        $invitation = TeamInvitation::where('team_id', $team->id)
            ->where('user_id', $user->id)
            ->first();

        if ($invitation && $invitation->status == 'pending') {
            return back()->with('error', 'Undangan masih menunggu respons!');
        }

        if ($invitation) {
            $invitation->update([
                'invited_by' => auth()->id(),
                'status' => 'pending',
            ]);
        } else {
            TeamInvitation::create([
                'team_id' => $team->id,
                'user_id' => $user->id,
                'invited_by' => auth()->id(),
                'status' => 'pending',
            ]);
        }
        return back()->with('success', 'Undangan berhasil dikirim!');
    }

    public function manageMember($teamId)
    {
        $team = Team::where('id', $teamId)
            ->where(function ($query) {
                $query->where('created_by', auth()->id())
                    ->orWhereHas('members', function ($query) {
                        $query->where('user_id', auth()->id());
                    });
            })
            ->with('creator', 'members.user')
            ->firstOrFail();

        return view('user.teamtasks.managemember', compact('team'));
    }

    public function update(Request $request, $teamId)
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
        ]);

        $team->update($data);

        return back()->with('success', 'Kelompok berhasil diperbaharui!');
    }

    public function removeMember($teamId, $userId)
    {
        $team = Team::findOrFail($teamId);

        $member = TeamMember::where('team_id', $teamId)
            ->where('user_id', $userId)
            ->firstOrFail();

        if ($team->created_by != auth()->id() && $member->user_id != auth()->id()) {
            abort(403);
        }

        $member->delete();

        if ($team->created_by == auth()->id()) {
            return back()->with('success', 'Anggota berhasil dikeluarkan!');
        }

        return redirect()
            ->route('user.teamtasks.index')
            ->with('success', 'Kamu berhasil keluar dari kelompok!');
    }

    public function destroy($teamId)
    {
        $team = Team::findOrFail($teamId);

        if ($team->created_by != auth()->id()) {
            abort(403);
        }

        $team->delete();

        return redirect()->route('user.teamtasks.index')->with('success', 'Kelompok berhasil dihapus!');
    }
}
