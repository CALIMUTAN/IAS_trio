<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Display all registered users (Super Admin)
    public function index()
    {
        return view('users.index', [
            'users' => User::orderBy('name')->get(),
        ]);
    }

    // Super Admin registers Admin or Staff
    // Admin registers Staff only
    public function store(Request $r)
    {
        $creator = auth()->user();

        // Only Super Admin and Admin can create accounts
        abort_unless(
            $creator->isSuperAdmin() || $creator->role === 'admin',
            403
        );

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ];

        // Only Super Admin can choose the role
        if ($creator->isSuperAdmin()) {
            $rules['role'] = [
                'required',
                Rule::in(['admin', 'staff'])
            ];
        }

        $d = $r->validate($rules);

        // Admin is always restricted to creating Staff
        if (!$creator->isSuperAdmin()) {
            $d['role'] = 'staff';
        }

        // Password is automatically hashed by User model
        $user = User::create($d);

        ActivityLog::record(
            "Added user {$user->name} as {$user->role}"
        );

        return back()->with('ok', 'User added successfully.');
    }

    // Change an existing user's role
    public function updateRole(Request $r, User $user)
    {
        abort_if(
            $user->id === auth()->id(),
            403,
            'You cannot change your own role.'
        );

        abort_if(
            $user->isSuperAdmin(),
            403,
            'You cannot change a Super Admin role.'
        );

        $d = $r->validate([
            'role' => [
                'required',
                Rule::in(['admin', 'staff'])
            ],
        ]);

        $user->update($d);

        ActivityLog::record(
            "Changed {$user->name}'s role to {$d['role']}"
        );

        return back()->with('ok', 'Role updated successfully.');
    }
}
