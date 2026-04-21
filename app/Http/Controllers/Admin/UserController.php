<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->orderBy('email')
            ->paginate(20);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', PasswordRule::min(10)],
        ]);

        $user = User::query()->create([
            'name' => $data['email'],
            'email' => strtolower($data['email']),
            'password' => $data['password'],
        ]);

        app(AuditLogger::class)->log('user.created', $user, 'created user');

        return redirect()->route('admin.users.index')->with('status', 'User created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', PasswordRule::min(10)],
        ]);

        $user->forceFill([
            'email' => strtolower($data['email']),
            'name' => strtolower($data['email']),
        ]);

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        app(AuditLogger::class)->log('user.updated', $user, 'updated user');

        return redirect()->route('admin.users.index')->with('status', 'User updated.');
    }

    public function destroy(Request $request, User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->withErrors(['user' => 'You cannot delete the account you are currently logged in as.']);
        }

        $email = $user->email;
        $user->delete();

        app(AuditLogger::class)->log('user.deleted', null, 'deleted user '.$email, ['email' => $email]);

        return redirect()->route('admin.users.index')->with('status', 'User deleted.');
    }
}

