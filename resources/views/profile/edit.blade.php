<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
</head>
<body>

    <h1>My Profile</h1>

    <a href="{{ route('dashboard') }}">Dashboard</a>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @foreach ($errors->all() as $error)
        <p style="color: red;">{{ $error }}</p>
    @endforeach

    <h3>Storage Information</h3>

    <p>
        Total:
        {{ round($user->storage_limit / 1048576, 2) }} MiB
    </p>

    <p>
        Used:
        {{ round($usedStorage / 1048576, 2) }} MiB
    </p>

    <p>
        Available:
        {{ round($availableStorage / 1048576, 2) }} MiB
    </p>

    <p>
        Roles:
        {{ $user->roles->pluck('name')->implode(', ') }}
    </p>

    <h3>Edit Profile</h3>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div>
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username', $user->username) }}"
                required
            >
        </div>

        <div>
            <label for="first_name">First Name</label>
            <input
                type="text"
                id="first_name"
                name="first_name"
                value="{{ old('first_name', $user->first_name) }}"
                required
            >
        </div>

        <div>
            <label for="last_name">Last Name</label>
            <input
                type="text"
                id="last_name"
                name="last_name"
                value="{{ old('last_name', $user->last_name) }}"
                required
            >
        </div>

        <div>
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $user->email) }}"
            >
        </div>

        <div>
            <label for="address">Address</label>
            <input
                type="text"
                id="address"
                name="address"
                value="{{ old('address', $user->address) }}"
            >
        </div>

        <h3>Password Settings</h3>

        <div>
            <label for="current_password">Current Password</label>
            <input
                type="password"
                id="current_password"
                name="current_password"
                autocomplete="current-password"
                required
            >
        </div>

        <div>
            <label for="password">New Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                autocomplete="new-password"
            >
        </div>

        <div>
            <label for="password_confirmation">
                Confirm New Password
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
            >
        </div>

        <p>Leave the new password fields blank to keep your password.</p>

        <button type="submit">Save Changes</button>
    </form>

</body>
</html>