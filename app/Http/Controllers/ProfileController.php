<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'usedStorage' => $user->usedStorage(),
            'availableStorage' => $user->availableStorage(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],

            'first_name' => [
                'required',
                'string',
                'max:255',
            ],

            'last_name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'current_password' => [
                'required',
                'string',
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        if (!Hash::check(
            $validated['current_password'],
            $user->password
        )) {
            throw ValidationException::withMessages([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        unset($validated['current_password']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        if ($user->email !== ($validated['email'] ?? null)) {
            $user->email_verified_at = null;
        }

        $user->fill($validated);
        $user->save();

        $request->session()->regenerate();

        return redirect()->route('profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
}