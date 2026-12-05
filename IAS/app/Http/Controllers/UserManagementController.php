<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // Display users depending on the logged-in role
    public function index()
    {
        $role = auth()->user()->role;

        if ($role === 'super_admin') {

            $users = User::whereIn('role', ['admin', 'staff'])
                ->latest()
                ->get();

            return view('superadmin.admins', compact('users'));

        } elseif ($role === 'admin') {

            $users = User::where('role', 'staff')
                ->latest()
                ->get();

            return view('admin.users', compact('users'));
        }

        abort(403, 'Unauthorized access.');
    }


    // Register an account
    public function store(Request $request)
    {
        $currentRole = auth()->user()->role;

        // Super Admin can register Admin or Staff
        if ($currentRole === 'super_admin') {

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:users,email'
                ],
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed'
                ],
                'role' => [
                    'required',
                    Rule::in(['admin', 'staff'])
                ],
            ]);

            $assignedRole = $validated['role'];

        }

        // Admin can register Staff only
        elseif ($currentRole === 'admin') {

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:users,email'
                ],
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed'
                ],
            ]);

            // Admin cannot choose another role
            $assignedRole = 'staff';

        }

        else {
            abort(403, 'You cannot register accounts.');
        }


        // Create account
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $assignedRole,
        ]);


        return redirect()
            ->route('users.index')
            ->with('ok', 'Account successfully registered!');
    }
}
