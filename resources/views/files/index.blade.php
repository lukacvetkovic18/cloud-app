@extends('layouts.app')

@section('title', 'Files')

@section('content')

    {{-- Page heading --}}
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>
            <h1 class="page-title">
                {{ $canViewAll ? 'All Files' : 'My Files' }}
            </h1>

            <p class="page-subtitle">
                Upload, download and manage your files.
            </p>
        </div>

        <a href="{{ route('files.create') }}"
           class="btn btn-primary px-4">

            <i class="bi bi-plus-lg me-2"></i>
            New File

        </a>

    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="app-card h-100">

                <div class="stat-icon stat-blue">
                    <i class="bi bi-folder"></i>
                </div>

                <div class="stat-label">Total Files</div>

                <div class="stat-value">
                    {{ $files->total() }}
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="app-card h-100">

                <div class="stat-icon stat-purple">
                    <i class="bi bi-hdd"></i>
                </div>

                <div class="stat-label">My Used Storage</div>

                <div class="stat-value">
                    {{ number_format($usedStorage / 1048576, 2) }}
                    <small>MiB</small>
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="app-card h-100">

                <div class="stat-icon stat-green">
                    <i class="bi bi-cloud-check"></i>
                </div>

                <div class="stat-label">My Available Storage</div>

                <div class="stat-value">
                    {{ number_format($availableStorage / 1073741824, 2) }}
                    <small>GiB</small>
                </div>

            </div>
        </div>

    </div>

    {{-- Files table --}}
    <div class="app-card p-0">

        <div class="p-4 border-bottom">

            <h5 class="mb-1 fw-semibold">Files</h5>

            <p class="text-secondary small mb-0">
                {{ $files->total() }} files available
            </p>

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

                    @forelse ($files as $file)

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

                                        <div class="text-secondary small">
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

                            <td>

                                <div class="d-flex justify-content-end gap-2">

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

                                    @can('delete', $file)

                                        <form
                                            method="POST"
                                            action="{{ route('files.destroy', $file) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this file?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-button action-delete"
                                                title="Delete file"
                                                aria-label="Delete file"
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
                            <td colspan="{{ $canViewAll ? 5 : 4 }}">

                                <div class="empty-state">

                                    <i class="bi bi-folder2-open"></i>

                                    <h5>No files yet</h5>

                                    <p class="text-secondary">
                                        Upload a file to get started.
                                    </p>

                                    <a href="{{ route('files.create') }}"
                                       class="btn btn-primary">

                                        <i class="bi bi-plus-lg me-2"></i>
                                        Upload File

                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($files->hasPages())

            <div class="p-3 border-top">

                {{ $files->links() }}

            </div>

        @endif

    </div>

@endsection