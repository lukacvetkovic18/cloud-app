<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $users = User::with('roles')
            ->withSum('files as used_storage', 'size')
            ->latest()
            ->orderByDesc('id')
            ->paginate(5);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        $user = new User();

        $roles = Role::orderBy('name')->get();

        return view('users.create', compact('user', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'storage_limit_mib' => ['required', 'integer', 'min:0', 'max:1048576'],
        ]);

        $validated['storage_limit'] = $validated['storage_limit_mib'] * 1048576;

        unset($validated['storage_limit_mib']);

        if ($request->user()->hasRole('super_admin')) {
            $request->validate([
                'roles' => ['required', 'array', 'min:1'],
                'roles.*' => ['required', 'integer', 'distinct', 'exists:roles,id'],
            ]);

            $roleIds = $request->input('roles');
        } else {
            $roleIds = [
                Role::where('name', 'user')->firstOrFail()->id
            ];
        }

        DB::transaction(function () use ($validated, $roleIds) {
            $user = User::create($validated);

            $user->roles()->sync($roleIds);
        });

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        $user->load('roles');

        $roles = Role::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(
        Request $request,
        User $user
    ): RedirectResponse {
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'storage_limit_mib' => ['required', 'integer', 'min:0', 'max:1048576'],
        ]);

        $validated['storage_limit'] = $validated['storage_limit_mib'] * 1048576;

        unset($validated['storage_limit_mib']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $canAssignRoles = $request->user()->hasRole('super_admin');

        $roleIds = null;

        if ($canAssignRoles) {
            $request->validate([
                'roles' => ['required', 'array', 'min:1'],
                'roles.*' => ['required', 'integer', 'distinct', 'exists:roles,id'],
            ]);

            $roleIds = $request->input('roles');
        }

        DB::transaction(function () use (
            $user,
            $validated,
            $roleIds
        ) {
            $user = User::lockForUpdate()->findOrFail($user->id);

            Gate::authorize('update', $user);

            if ($validated['storage_limit'] < $user->usedStorage()) {
                throw ValidationException::withMessages([
                    'storage_limit_mib' => 'Storage limit cannot be lower than used storage.',
                ]);
            }

            if ($roleIds !== null) {
                Gate::authorize('assignRoles', User::class);

                $superAdminId = Role::where('name', 'super_admin')
                    ->firstOrFail()->id;

                if (
                    $user->hasRole('super_admin')
                    && !in_array($superAdminId, $roleIds)
                ) {
                    throw ValidationException::withMessages([
                        'roles' => 'The super admin role cannot be removed from this account.',
                    ]);
                }

                $user->roles()->sync($roleIds);
            }
            
            if (
                array_key_exists('email', $validated)
                && $user->email !== $validated['email']
            ) {
                $user->email_verified_at = null;
            }

            $user->update($validated);
        });

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        DB::transaction(function () use ($user) {
            $user = User::lockForUpdate()->findOrFail($user->id);

            Gate::authorize('delete', $user);

            foreach ($user->files as $file) {
                $disk = Storage::disk($file->disk);

                if (
                    $disk->exists($file->file_path)
                    && !$disk->delete($file->file_path)
                ) {
                    throw ValidationException::withMessages([
                        'user' => 'Could not delete user files.',
                    ]);
                }

                $file->delete();
            }

            DB::table('sessions')
                ->where('user_id', $user->id)
                ->delete();

            $user->delete();
        });

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}