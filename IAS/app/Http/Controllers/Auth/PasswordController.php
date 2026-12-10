<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                Password::defaults(),
                'confirmed',
                'different:current_password',
            ],
        ]);

        // forceFill because must_change_password is not mass-assignable.
        // The User model's "hashed" cast hashes the password automatically.
        $request->user()->forceFill([
            'password'             => $validated['password'],
            'must_change_password' => false,
        ])->save();

        ActivityLog::record('Changed password');

        return back()
            ->withFragment('update-password')
            ->with('status', 'password-updated');
    }
}