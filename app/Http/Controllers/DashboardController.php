<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', File::class);

        $user = $request->user();

        $canViewAll = $user->hasAnyRole([
            'super_admin',
            'admin',
        ]);

        $canManageUsers = Gate::allows('viewAny', User::class);

        $fileQuery = File::query();

        if (!$canViewAll) {
            $fileQuery->where('user_id', $user->id);
        }

        $totalFiles = (clone $fileQuery)->count();

        $recentFiles = (clone $fileQuery)
            ->with(['user', 'allowedExtension'])
            ->latest()
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $totalUsers = $canManageUsers
            ? User::count()
            : null;

        $usedStorage = $user->usedStorage();

        $storageLimit = $user->storage_limit;

        $availableStorage = max(
            0,
            $storageLimit - $usedStorage
        );

        $storagePercentage = $storageLimit > 0
            ? min(100, ($usedStorage / $storageLimit) * 100)
            : 0;

        return view('dashboard', compact(
            'user',
            'canViewAll',
            'canManageUsers',
            'totalFiles',
            'recentFiles',
            'totalUsers',
            'usedStorage',
            'storageLimit',
            'availableStorage',
            'storagePercentage'
        ));
    }
}