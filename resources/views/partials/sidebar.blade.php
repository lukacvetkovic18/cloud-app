@php
    $currentUser = auth()->user();

    $usedStorage = $currentUser->usedStorage();
    $storageLimit = $currentUser->storage_limit;

    $storagePercentage = $storageLimit > 0
        ? min(100, ($usedStorage / $storageLimit) * 100)
        : 0;
@endphp

<aside class="sidebar" id="appSidebar">

    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <i class="bi bi-cloud-fill"></i>
        <span>CloudApp</span>
    </a>

    <div class="sidebar-label">WORKSPACE</div>

    <nav class="sidebar-nav">

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid"></i>
            <span>Dashboard</span>

        </a>

        <a href="{{ route('files.index') }}"
           class="sidebar-link {{ request()->routeIs('files.*') ? 'active' : '' }}">

            <i class="bi bi-folder"></i>
            <span>Files</span>

        </a>

        @can('viewAny', App\Models\User::class)

            <a href="{{ route('users.index') }}"
               class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>
                <span>Users</span>

            </a>

        @endcan

        <a href="{{ route('profile.edit') }}"
           class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">

            <i class="bi bi-person-circle"></i>
            <span>My Profile</span>

        </a>

    </nav>

    <div class="sidebar-storage">

        <div class="sidebar-label">STORAGE</div>

        <div class="progress storage-progress"
             role="progressbar"
             aria-label="Used storage"
             aria-valuenow="{{ round($storagePercentage) }}"
             aria-valuemin="0"
             aria-valuemax="100">

            <div class="progress-bar"
                 style="width: {{ $storagePercentage }}%">
            </div>

        </div>

        <div class="storage-caption">

            {{ number_format($usedStorage / 1073741824, 2) }}
            /
            {{ number_format($storageLimit / 1073741824, 2) }}
            GiB used

        </div>

        <div class="storage-caption mt-2">

            {{ number_format($currentUser->availableStorage() / 1073741824, 2) }}
            GiB available

        </div>

    </div>

</aside>