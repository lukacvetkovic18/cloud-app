@csrf

@if ($user->exists)
    @method('PATCH')
@endif

{{-- Personal information --}}

<div class="form-section">

    <h5 class="form-section-title">
        Personal Information
    </h5>

    <p class="text-secondary small mb-4">
        Basic information about the user account.
    </p>

    <div class="row g-3">

        <div class="col-md-6">

            <label for="first_name" class="form-label">
                First Name
            </label>

            <input
                type="text"
                id="first_name"
                name="first_name"
                class="form-control"
                value="{{ old('first_name', $user->first_name) }}"
                required
            >

        </div>

        <div class="col-md-6">

            <label for="last_name" class="form-label">
                Last Name
            </label>

            <input
                type="text"
                id="last_name"
                name="last_name"
                class="form-control"
                value="{{ old('last_name', $user->last_name) }}"
                required
            >

        </div>

        <div class="col-md-6">

            <label for="username" class="form-label">
                Username
            </label>

            <input
                type="text"
                id="username"
                name="username"
                class="form-control"
                value="{{ old('username', $user->username) }}"
                required
            >

        </div>

        <div class="col-md-6">

            <label for="email" class="form-label">
                Email Address
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="{{ old('email', $user->email) }}"
            >

        </div>

        <div class="col-12">

            <label for="address" class="form-label">
                Address
            </label>

            <input
                type="text"
                id="address"
                name="address"
                class="form-control"
                value="{{ old('address', $user->address) }}"
            >

        </div>

    </div>

</div>

<hr class="my-4">

{{-- Password settings --}}

<div class="form-section">

    <h5 class="form-section-title">
        Password Settings
    </h5>

    <p class="text-secondary small mb-4">

        {{ $user->exists
            ? 'Leave the password fields blank to keep the current password.'
            : 'Set a password for the new user account.' }}

    </p>

    <div class="row g-3">

        <div class="col-md-6">

            <label for="password" class="form-label">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                minlength="8"
                autocomplete="new-password"
                @required(!$user->exists)
            >

        </div>

        <div class="col-md-6">

            <label for="password_confirmation"
                   class="form-label">

                Confirm Password

            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                autocomplete="new-password"
                @required(!$user->exists)
            >

        </div>

    </div>

</div>

<hr class="my-4">

{{-- Storage allocation --}}

<div class="form-section">

    <h5 class="form-section-title">
        Storage Allocation
    </h5>

    <p class="text-secondary small mb-4">
        Set the maximum storage available to this user.
    </p>

    <div class="row">

        <div class="col-md-6">

            <label for="storage_limit_mib" class="form-label">
                Storage Limit
            </label>

            <div class="input-group">

                <input
                    type="number"
                    id="storage_limit_mib"
                    name="storage_limit_mib"
                    class="form-control"
                    min="0"
                    max="1048576"
                    step="1"
                    value="{{ old(
                        'storage_limit_mib',
                        ceil(($user->storage_limit ?? 3221225472) / 1048576)
                    ) }}"
                    required
                >

                <span class="input-group-text">
                    MiB
                </span>

            </div>

            <div class="form-text">
                1024 MiB = 1 GiB
            </div>

        </div>

    </div>

</div>

{{-- Assigned roles --}}

@can('assignRoles', App\Models\User::class)

    <hr class="my-4">

    <div class="form-section">

        <h5 class="form-section-title">
            Assigned Roles
        </h5>

        <p class="text-secondary small mb-4">
            Select one or more roles for this account.
        </p>

        @php
            $selectedRoles = old(
                'roles',
                $user->exists
                    ? $user->roles->pluck('id')->all()
                    : $roles->where('name', 'user')->pluck('id')->all()
            );

            $roleDescriptions = [
                'super_admin' => 'Full application administration.',
                'admin' => 'Manage users and files.',
                'user' => 'Manage personal files and profile.',
            ];
        @endphp

        <div class="d-flex flex-column gap-2">

            @foreach ($roles as $role)

                @php
                    $protectedRole = $user->exists
                        && $role->name === 'super_admin'
                        && $user->hasRole('super_admin');
                @endphp

                @if ($protectedRole)

                    <input
                        type="hidden"
                        name="roles[]"
                        value="{{ $role->id }}"
                    >

                @endif

                <label class="role-option">

                    <input
                        type="checkbox"
                        class="form-check-input"
                        name="roles[]"
                        value="{{ $role->id }}"
                        @checked($protectedRole || in_array($role->id, $selectedRoles))
                        @disabled($protectedRole)
                    >

                    <div>

                        <span class="role-badge role-{{ $role->name }}">

                            {{ ucwords(str_replace('_', ' ', $role->name)) }}

                        </span>

                        <div class="text-secondary small mt-1">

                            {{ $roleDescriptions[$role->name] ?? '' }}

                        </div>

                    </div>

                </label>

            @endforeach

        </div>

    </div>

@endcan

<hr class="my-4">

{{-- Form actions --}}

<div class="d-flex justify-content-end gap-2">

    <a href="{{ route('users.index') }}"
       class="btn btn-outline-secondary">

        Cancel

    </a>

    <button type="submit" class="btn btn-primary px-4">

        <i class="bi bi-check-lg me-2"></i>

        {{ $user->exists ? 'Save Changes' : 'Create User' }}

    </button>

</div>