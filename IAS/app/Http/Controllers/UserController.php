<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', [
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        // The password is hashed automatically by the 'hashed' cast on the User model.
        $user = User::create($d);
        ActivityLog::record("Added user {$user->name} as {$user->role}");

        return back()->with('ok', 'User added.');
    }

    public function updateRole(Request $r, User $user)
    {
        // Prevents a super admin from locking themselves out
        abort_if($user->id === auth()->id(), 403, 'You cannot change your own role.');

        $d = $r->validate([
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        $user->update($d);
        ActivityLog::record("Changed {$user->name}'s role to {$d['role']}");

        return back()->with('ok', 'Role updated.');
    }
}