<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        $role = $user->role;

        $profile = [
            'full_name' => $this->getFullName($user),
            'email' => $user->email,
            'role' => ucfirst($role ?? 'user'),
            'phone' => null,
            'address' => null,
            'first_name' => null,
            'last_name' => null,
            'specialization' => null,
        ];

        $record = match ($role) {
            'admin' => $user->admin,
            'manager' => $user->manager,
            'employee' => $user->employee,
            'customer' => $user->customer,
            default => null,
        };

        if ($record) {
            $profile['phone'] = $record->phone ?? null;
            $profile['address'] = $record->address ?? null;
            $profile['first_name'] = $record->First_name ?? null;
            $profile['last_name'] = $record->Last_name ?? null;
            $profile['specialization'] = $record->specialization ?? null;
        }

        return view('profile.index', [
            'user' => $user,
            'record' => $record,
            'profile' => $profile,
        ]);
    }

    public function editPassword()
    {
        return view('profile.change-password');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'new_password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
                Password::min(8),
            ],
        ], [
            'current_password.required' => 'The current password is required.',
            'current_password.current_password' => 'The current password is incorrect.',
            'new_password.required' => 'The new password is required.',
            'new_password.min' => 'The new password must be at least 8 characters.',
            'new_password.confirmed' => 'The new password confirmation does not match.',
            'new_password.different' => 'The new password must be different from the current password.',
        ]);

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return redirect()->route('profile.index')->with('success', 'Password changed successfully.');
    }

    protected function getFullName($user): string
    {
        $role = $user->role;

        $record = match ($role) {
            'admin' => $user->admin,
            'manager' => $user->manager,
            'employee' => $user->employee,
            'customer' => $user->customer,
            default => null,
        };

        if ($record) {
            $firstName = $record->First_name ?? '';
            $lastName = $record->Last_name ?? '';

            $fullName = trim($firstName . ' ' . $lastName);

            if ($fullName !== '') {
                return $fullName;
            }
        }

        return $user->email;
    }
}