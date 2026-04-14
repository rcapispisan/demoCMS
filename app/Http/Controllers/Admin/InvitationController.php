<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\User;
use App\Notifications\InviteUserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function create()
    {
        $invitations = Invitation::query()->latest()->limit(20)->get();

        return view('admin.users.invite', compact('invitations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower($data['email']);

        $rawToken = Str::random(48);
        $tokenHash = hash('sha256', $rawToken);

        $invitation = Invitation::query()->updateOrCreate(
            ['email' => $email],
            [
                'token_hash' => $tokenHash,
                'invited_by_user_id' => Auth::id(),
                'accepted_at' => null,
                'updated_at' => Carbon::now(),
            ]
        );

        // Ensure there's a user record so "forgot password" works immediately.
        User::query()->firstOrCreate(
            ['email' => $email],
            ['name' => $email, 'password' => Str::random(64)]
        );

        $recipient = User::query()->where('email', $email)->first();
        if ($recipient) {
            $recipient->notify(new InviteUserNotification($rawToken));
        }

        return back()->with('status', 'Invitation sent (or updated).');
    }
}

