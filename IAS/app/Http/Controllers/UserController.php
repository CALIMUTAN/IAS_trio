<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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
        abort_unless($r->user()->isSuperAdmin(), 403);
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

    public function suspend(Request $r, User $user): RedirectResponse
    {
        $actor = $r->user();

        abort_unless($actor->isAdmin(), 403);

        abort_if(
            $user->id === $actor->id || $user->isSuperAdmin(),
            403,
            'This account is protected.'
        );

        abort_unless(
            $actor->isSuperAdmin() || $user->role === 'staff',
            403,
            'You can only suspend Staff accounts.'
        );

        if ($user->is_suspended) {
            return back()->withErrors([
                'account' => 'This account is already suspended.',
            ]);
        }

        DB::transaction(function () use ($user) {
            $user->is_suspended = true;
            $user->setRememberToken(Str::random(60));
            $user->save();

            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }

          ActivityLog::recordAuth(
                'Suspended',
                auth()->id(),
                "Suspended account: {$user->name} ({$user->email})"
            );
        });

        return back()->with('ok', 'Account suspended successfully.');
    }

    public function reactivate(Request $r, User $user): RedirectResponse
    {
        $actor = $r->user();

        abort_unless($actor->isAdmin(), 403);

        abort_if(
            $user->id === $actor->id || $user->isSuperAdmin(),
            403,
            'This account is protected.'
        );

        abort_unless(
            $actor->isSuperAdmin() || $user->role === 'staff',
            403,
            'You can only reactivate Staff accounts.'
        );

        if (! $user->is_suspended) {
            return back()->withErrors([
                'account' => 'This account is already active.',
            ]);
        }

        DB::transaction(function () use ($user) {
            $user->is_suspended = false;
            $user->save();

            ActivityLog::record(
                "Reactivated account: {$user->name} ({$user->email})"
            );
        });

        return back()->with('ok', 'Account reactivated successfully.');
    }

    public function destroy(Request $r, User $user): RedirectResponse
    {
        abort_unless($r->user()->isSuperAdmin(), 403);

        abort_if(
            $user->id === $r->user()->id || $user->isSuperAdmin(),
            403,
            'This account is protected.'
        );

        DB::transaction(function () use ($user) {
            $user->setRememberToken(Str::random(60));
            $user->save();

            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }

            ActivityLog::record(
                "Deleted account: {$user->name} ({$user->email})"
            );

            $user->delete();
        });

        return back()->with('ok', 'Account deleted successfully.');
    }
}