<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    // Display all registered users (Super Admin)
    public function index(): View
    {
        return view('users.index', [
            'users' => User::orderBy('name')->get(),
        ]);
    }

    // Super Admin registers Admin or Staff
    // Admin registers Staff only
    public function store(Request $r): RedirectResponse
    {
        $creator = auth()->user();

        // Only Super Admin and Admin can create accounts
        abort_unless($creator->isAdmin(), 403);

        $rules = [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            // Temporary password: length only. The strong rules apply
            // when the user sets their own password at first login.
            'password' => ['required', 'string', 'min:8'],
        ];

        // Only Super Admin can choose the role
        if ($creator->isSuperAdmin()) {
            $rules['role'] = ['required', Rule::in(['admin', 'staff'])];
        }

        $d = $r->validate($rules);

        // Admin is always restricted to creating Staff
        if (! $creator->isSuperAdmin()) {
            $d['role'] = 'staff';
        }

        // Password is hashed automatically by the User model cast
        $user = new User($d);

        // Not mass-assignable on purpose, so set it explicitly
        $user->must_change_password = true;
        $user->save();

        ActivityLog::record(
            "Added user {$user->name} as {$user->role} (temporary password)"
        );

        return back()->with('ok', 'User added. They must change the temporary password at first login.');
    }

    // Change an existing user's role
    public function updateRole(Request $r, User $user): RedirectResponse
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot change your own role.');
        abort_if($user->isSuperAdmin(), 403, 'You cannot change a Super Admin role.');

        $d = $r->validate([
            'role' => ['required', Rule::in(['admin', 'staff'])],
        ]);

        $oldRole = $user->role;

        $user->update($d);

        if ($oldRole !== $user->role) {
            ActivityLog::record(
                "Changed {$user->name}'s role from "
                . User::ROLES[$oldRole] . ' to ' . User::ROLES[$user->role]
            );
        }

        return back()->with('ok', 'Role updated successfully.');
    }
}