@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Welcome section --}}
    <div class="mb-4">

        <h1 class="page-title">
            Welcome back, {{ $user->first_name }}!
        </h1>

        <p class="page-subtitle">
            Here's an overview of your CloudApp workspace.
        </p>

    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        {{-- Total files --}}
        <div class="{{ $canManageUsers ? 'col-xl-3 col-sm-6' : 'col-md-4' }}">

            <div class="app-card h-100">

                <div class="stat-icon stat-blue">
                    <i class="bi bi-folder"></i>
                </div>

                <div class="stat-label">
                    {{ $canViewAll ? 'Total Files' : 'My Files' }}
                </div>

                <div class="stat-value">
                    {{ $totalFiles }}
                </div>

            </div>

        </div>

        {{-- Total users --}}
        @if ($canManageUsers)

            <div class="col-xl-3 col-sm-6">

                <div class="app-card h-100">

                    <div class="stat-icon stat-purple">
                        <i class="bi bi-people"></i>
                    </div>

                    <div class="stat-label">
                        Registered Users
                    </div>

                    <div class="stat-value">
                        {{ $totalUsers }}
                    </div>

                </div>

            </div>

        @endif

        {{-- Used storage --}}
        <div class="{{ $canManageUsers ? 'col-xl-3 col-sm-6' : 'col-md-4' }}">

            <div class="app-card h-100">

                <div class="stat-icon stat-orange">
                    <i class="bi bi-hdd"></i>
                </div>

                <div class="stat-label">
                    My Used Storage
                </div>

                <div class="stat-value">
                    {{ number_format($usedStorage / 1048576, 2) }}
                    <small>MiB</small>
                </div>

            </div>

        </div>

        {{-- Available storage --}}
        <div class="{{ $canManageUsers ? 'col-xl-3 col-sm-6' : 'col-md-4' }}">

            <div class="app-card h-100">

                <div class="stat-icon stat-green">
                    <i class="bi bi-cloud-check"></i>
                </div>

                <div class="stat-label">
                    My Available Storage
                </div>

                <div class="stat-value">
                    {{ number_format($availableStorage / 1073741824, 2) }}
                    <small>GiB</small>
                </div>

            </div>

        </div>

    </div>

    {{-- Storage and quick actions --}}
    <div class="row g-4 mb-4">

        {{-- Storage overview --}}
        <div class="col-xl-7">

            <div class="app-card h-100">

                <h5 class="fw-semibold mb-1">
                    My Storage Overview
                </h5>

                <p class="text-secondary small mb-4">
                    Monitor your personal storage allocation.
                </p>

                <div class="dashboard-storage-value">

                    {{ number_format($availableStorage / 1073741824, 2) }}
                    <small>GiB available</small>

                </div>

                <div class="d-flex justify-content-between
                            small text-secondary mb-2">

                    <span>Storage usage</span>

                    <span>{{ round($storagePercentage, 1) }}%</span>

                </div>

                <div class="progress dashboard-storage-progress"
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

                <div class="d-flex justify-content-between
                            flex-wrap gap-2 mt-3 small">

                    <span class="text-secondary">

                        {{ number_format($usedStorage / 1048576, 2) }}
                        MiB used

                    </span>

                    <span class="fw-semibold">

                        {{ number_format($storageLimit / 1073741824, 2) }}
                        GiB total

                    </span>

                </div>

            </div>

        </div>

        {{-- Quick actions --}}
        <div class="col-xl-5">

            <div class="app-card h-100">

                <h5 class="fw-semibold mb-1">
                    Quick Actions
                </h5>

                <p class="text-secondary small mb-4">
                    Access frequently used features.
                </p>

                <div class="d-flex flex-column gap-2">

                    @can('create', App\Models\File::class)

                        <a href="{{ route('files.create') }}"
                           class="quick-action">

                            <div class="quick-action-icon">

                                <i class="bi bi-cloud-arrow-up"></i>

                            </div>

                            <div class="flex-grow-1">

                                <div class="fw-semibold">
                                    Upload a File
                                </div>

                                <small class="text-secondary">
                                    Add a file to your storage
                                </small>

                            </div>

                            <i class="bi bi-chevron-right"></i>

                        </a>

                    @endcan

                    @if ($canManageUsers)

                        <a href="{{ route('users.index') }}"
                           class="quick-action">

                            <div class="quick-action-icon">

                                <i class="bi bi-people"></i>

                            </div>

                            <div class="flex-grow-1">

                                <div class="fw-semibold">
                                    Manage Users
                                </div>

                                <small class="text-secondary">
                                    Manage accounts and storage
                                </small>

                            </div>

                            <i class="bi bi-chevron-right"></i>

                        </a>

                    @endif

                    <a href="{{ route('profile.edit') }}"
                       class="quick-action">

                        <div class="quick-action-icon">

                            <i class="bi bi-person-gear"></i>

                        </div>

                        <div class="flex-grow-1">

                            <div class="fw-semibold">
                                Edit Profile
                            </div>

                            <small class="text-secondary">
                                Update account settings
                            </small>

                        </div>

                        <i class="bi bi-chevron-right"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

    {{-- Recent files --}}
    <div class="app-card p-0">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3
                    p-4 border-bottom">

            <div>

                <h5 class="fw-semibold mb-1">
                    Recent Files
                </h5>

                <p class="text-secondary small mb-0">
                    Your workspace's latest uploads.
                </p>

            </div>

            <a href="{{ route('files.index') }}"
               class="btn btn-outline-primary btn-sm">

                View All Files
                <i class="bi bi-arrow-right ms-2"></i>

            </a>

        </div>

        <div class="table-responsive">

            <table class="table app-table align-middle mb-0">

                <thead>

                    <tr>

                        <th>Name</th>
                        <th>Added</th>
                        <th>Size</th>

                        @if ($canViewAll)
                            <th>Added By</th>
                        @endif

                        <th class="text-end">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($recentFiles as $file)

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <div class="file-type-icon">

                                        <img
                                            src="{{ asset($file->allowedExtension->icon) }}"
                                            alt="{{ strtoupper($file->allowedExtension->name) }}"
                                            class="file-icon"
                                        >

                                    </div>

                                    <div class="file-name-wrapper">

                                        <div class="file-name">

                                            {{ $file->original_name }}

                                        </div>

                                        <div class="small text-secondary">

                                            {{ strtoupper($file->allowedExtension->name) }}

                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td class="text-secondary text-nowrap">

                                {{ $file->created_at->format('d M Y, H:i') }}

                            </td>

                            <td class="text-nowrap">

                                {{ number_format($file->size / 1048576, 2) }}
                                MiB

                            </td>

                            @if ($canViewAll)

                                <td>
                                    {{ $file->user->username }}
                                </td>

                            @endif

                            <td class="text-end">

                                @can('download', $file)

                                    <a
                                        href="{{ route('files.download', $file) }}"
                                        class="action-button action-download"
                                        title="Download file"
                                        aria-label="Download file"
                                    >

                                        <i class="bi bi-download"></i>

                                    </a>

                                @endcan

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="{{ $canViewAll ? 5 : 4 }}">

                                <div class="empty-state">

                                    <i class="bi bi-folder2-open"></i>

                                    <h5>No recent files</h5>

                                    <p class="text-secondary">
                                        Upload your first file to get started.
                                    </p>

                                    @can('create', App\Models\File::class)

                                        <a href="{{ route('files.create') }}"
                                           class="btn btn-primary">

                                            <i class="bi bi-plus-lg me-2"></i>
                                            Upload File

                                        </a>

                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection