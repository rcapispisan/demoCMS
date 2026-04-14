<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AcceptInvitationController extends Controller
{
    public function show(string $token)
    {
        $invitation = Invitation::query()
            ->whereNull('accepted_at')
            ->where('token_hash', hash('sha256', $token))
            ->firstOrFail();

        return view('auth.invite-accept', [
            'token' => $token,
            'email' => $invitation->email,
        ]);
    }

    public function store(Request $request, string $token)
    {
        $invitation = Invitation::query()
            ->whereNull('accepted_at')
            ->where('token_hash', hash('sha256', $token))
            ->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', PasswordRule::min(10)],
        ]);

        $user = User::query()->firstOrCreate(
            ['email' => $invitation->email],
            ['name' => $data['name'], 'password' => Hash::make($data['password'])]
        );

        if (! $user->wasRecentlyCreated) {
            $user->forceFill([
                'name' => $data['name'],
                'password' => Hash::make($data['password']),
                'remember_token' => Str::random(60),
            ])->save();
        }

        $invitation->forceFill(['accepted_at' => Carbon::now()])->save();

        return redirect()->route('login')->with('status', 'Invitation accepted. You can now log in.');
    }
}

