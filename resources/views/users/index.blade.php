@extends('layouts.app')

@section('title', 'Users')

@section('content')

    {{-- Page heading --}}
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>
            <h1 class="page-title">User Management</h1>

            <p class="page-subtitle">
                Manage user accounts, roles and storage.
            </p>
        </div>

        @can('create', App\Models\User::class)

            <a href="{{ route('users.create') }}"
               class="btn btn-primary px-4">

                <i class="bi bi-person-plus me-2"></i>
                New User

            </a>

        @endcan

    </div>

    {{-- User table --}}
    <div class="app-card p-0">

        <div class="p-4 border-bottom">

            <h5 class="mb-1 fw-semibold">All Users</h5>

            <p class="text-secondary small mb-0">
                {{ $users->total() }} registered accounts
            </p>

        </div>

        <div class="table-responsive">

            <table class="table app-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Storage Usage</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($users as $user)

                        @php
                            $used = (int) $user->used_storage;

                            $limit = $user->storage_limit;

                            $available = max(0, $limit - $used);

                            $percentage = $limit > 0
                                ? min(100, ($used / $limit) * 100)
                                : 0;
                        @endphp

                        <tr>

                            {{-- User information --}}
                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <div class="table-avatar">
                                        {{ mb_strtoupper(mb_substr($user->first_name, 0, 1)) }}
                                    </div>

                                    <div>

                                        <div class="fw-semibold">
                                            {{ $user->first_name }}
                                            {{ $user->last_name }}
                                        </div>

                                        <div class="text-secondary small">
                                            {{ '@' . $user->username }}
                                        </div>

                                    </div>

                                </div>

                            </td>

                            {{-- Email --}}
                            <td class="text-secondary">
                                {{ $user->email ?? '—' }}
                            </td>

                            {{-- Roles --}}
                            <td>

                                <div class="d-flex flex-wrap gap-1">

                                    @foreach ($user->roles as $role)

                                        <span class="role-badge role-{{ $role->name }}">

                                            {{ ucwords(str_replace('_', ' ', $role->name)) }}

                                        </span>

                                    @endforeach

                                </div>

                            </td>

                            {{-- Storage --}}
                            <td>

                                <div class="user-storage">

                                    <div class="d-flex justify-content-between
                                                gap-2 small mb-2">

                                        <span class="fw-semibold">
                                            {{ number_format($used / 1073741824, 2) }}
                                            /
                                            {{ number_format($limit / 1073741824, 2) }}
                                            GiB
                                        </span>

                                        <span class="text-secondary">
                                            {{ round($percentage) }}%
                                        </span>

                                    </div>

                                    <div class="progress user-storage-progress"
                                         role="progressbar"
                                         aria-label="Used storage"
                                         aria-valuenow="{{ round($percentage) }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">

                                        <div
                                            class="progress-bar
                                                {{ $percentage >= 90 ? 'bg-danger' : ($percentage >= 75 ? 'bg-warning' : '') }}"
                                            style="width: {{ $percentage }}%"
                                        ></div>

                                    </div>

                                    <div class="small text-secondary mt-2">

                                        {{ number_format($available / 1073741824, 2) }}
                                        GiB available

                                    </div>

                                </div>

                            </td>

                            {{-- Actions --}}
                            <td>

                                <div class="d-flex justify-content-end gap-2">

                                    @can('update', $user)

                                        <a
                                            href="{{ route('users.edit', $user) }}"
                                            class="action-button action-download"
                                            title="Edit user"
                                            aria-label="Edit user"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </a>

                                    @endcan

                                    @can('delete', $user)

                                        <form
                                            method="POST"
                                            action="{{ route('users.destroy', $user) }}"
                                            onsubmit="return confirm('Delete this user and all their files?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-button action-delete"
                                                title="Delete user"
                                                aria-label="Delete user"
                                            >

                                                <i class="bi bi-trash3"></i>

                                            </button>

                                        </form>

                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">

                                <div class="empty-state">

                                    <i class="bi bi-people"></i>

                                    <h5>No users found</h5>

                                    <p class="text-secondary">
                                        Create a new user to get started.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($users->hasPages())

            <div class="p-3 border-top">

                {{ $users->links() }}

            </div>

        @endif

    </div>

@endsection