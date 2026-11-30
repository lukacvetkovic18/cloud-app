@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

    @php
        $storagePercentage = $user->storage_limit > 0
            ? min(100, ($usedStorage / $user->storage_limit) * 100)
            : 0;
    @endphp

    {{-- Page heading --}}
    <div class="mb-4">
        <h1 class="page-title">My Profile</h1>

        <p class="page-subtitle">
            Manage your personal information and account settings.
        </p>
    </div>

    <div class="row">
        <div class="col-xl-9">

            {{-- Account overview --}}
            <div class="app-card mb-4">

                <div class="d-flex align-items-center gap-4 flex-wrap">

                    <div class="profile-avatar">
                        {{ mb_strtoupper(mb_substr($user->first_name, 0, 1)) }}{{ mb_strtoupper(mb_substr($user->last_name, 0, 1)) }}
                    </div>

                    <div>

                        <h4 class="fw-semibold mb-1">
                            {{ $user->first_name }}
                            {{ $user->last_name }}
                        </h4>

                        <p class="text-secondary mb-2">
                            {{ '@' . $user->username }}
                        </p>

                        <div class="d-flex flex-wrap gap-2">

                            @foreach ($user->roles as $role)

                                <span class="role-badge role-{{ $role->name }}">
                                    {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                </span>

                            @endforeach

                        </div>

                    </div>

                </div>

                <hr class="my-4">

                {{-- Storage overview --}}
                <div class="d-flex justify-content-between mb-3">

                    <h6 class="fw-semibold mb-0">
                        Storage Usage
                    </h6>

                    <span class="text-secondary small">
                        {{ round($storagePercentage, 1) }}%
                    </span>

                </div>

                <div class="progress profile-storage-progress"
                     role="progressbar"
                     aria-label="Used storage"
                     aria-valuenow="{{ round($storagePercentage) }}"
                     aria-valuemin="0"
                     aria-valuemax="100">

                    <div
                        class="progress-bar {{ $storagePercentage >= 90 ? 'bg-danger' : ($storagePercentage >= 75 ? 'bg-warning' : '') }}"
                        style="width: {{ $storagePercentage }}%"
                    ></div>

                </div>

                <div class="row g-3 mt-2">

                    <div class="col-4">

                        <div class="stat-label">
                            Used
                        </div>

                        <div class="profile-storage-value">
                            {{ number_format($usedStorage / 1073741824, 2) }}
                            <small>GiB</small>
                        </div>

                    </div>

                    <div class="col-4">

                        <div class="stat-label">
                            Available
                        </div>

                        <div class="profile-storage-value text-success">
                            {{ number_format($availableStorage / 1073741824, 2) }}
                            <small>GiB</small>
                        </div>

                    </div>

                    <div class="col-4">

                        <div class="stat-label">
                            Total
                        </div>

                        <div class="profile-storage-value">
                            {{ number_format($user->storage_limit / 1073741824, 2) }}
                            <small>GiB</small>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Profile form --}}
            <form method="POST" action="{{ route('profile.update') }}">

                @csrf
                @method('PATCH')

                {{-- Personal information --}}
                <div class="app-card mb-4">

                    <h5 class="form-section-title">

                        <i class="bi bi-person me-2 text-primary"></i>
                        Personal Information

                    </h5>

                    <p class="text-secondary small mb-4">
                        Update your account details.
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

                {{-- Password settings --}}
                <div class="app-card mb-4">

                    <h5 class="form-section-title">

                        <i class="bi bi-shield-lock me-2 text-primary"></i>
                        Security & Password

                    </h5>

                    <p class="text-secondary small mb-4">
                        Confirm your current password to save changes.
                        You can optionally set a new password.
                    </p>

                    <div class="row g-3">

                        <div class="col-12">

                            <label for="current_password"
                                   class="form-label">
                                Current Password
                            </label>

                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                class="form-control"
                                placeholder="Enter your current password"
                                autocomplete="current-password"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label for="password" class="form-label">
                                New Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Optional"
                                autocomplete="new-password"
                                minlength="8"
                            >

                        </div>

                        <div class="col-md-6">

                            <label for="password_confirmation"
                                   class="form-label">
                                Confirm New Password
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Optional"
                                autocomplete="new-password"
                            >

                        </div>

                    </div>

                    <div class="profile-security-note mt-4">

                        <i class="bi bi-info-circle"></i>

                        <span>
                            Leave the new password fields blank
                            if you want to keep your existing password.
                        </span>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('dashboard') }}"
                           class="btn btn-outline-secondary">

                            Cancel

                        </a>

                        <button type="submit"
                                class="btn btn-primary px-4">

                            <i class="bi bi-check-lg me-2"></i>
                            Save Changes

                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>

@endsection