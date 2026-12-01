<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\User;
use App\Models\AllowedExtension;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class FileController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', File::class);

        $user = $request->user();

        $canViewAll = $user->hasAnyRole([
            'super_admin',
            'admin',
        ]);

        $query = File::with([
            'user',
            'allowedExtension',
        ]);

        if (!$canViewAll) {
            $query->where('user_id', $user->id);
        }

        $files = $query->latest()
            ->orderByDesc('id')
            ->paginate(5);

        return view('files.index', [
            'files' => $files,
            'canViewAll' => $canViewAll,
            'usedStorage' => $user->usedStorage(),
            'availableStorage' => $user->availableStorage(),
            'storageLimit' => $user->storage_limit,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', File::class);

        $allowedExtensions = AllowedExtension::orderBy('name')
            ->get();

        return view('files.create', [
            'allowedExtensions' => $allowedExtensions,
            'availableStorage' => $request->user()->availableStorage(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', File::class);

        $request->validate([
            'file' => ['required', 'file', 'max:102400'],
        ]);

        $uploadedFile = $request->file('file');

        $originalName = $uploadedFile->getClientOriginalName();

        if (mb_strlen($originalName) > 255) {
            throw ValidationException::withMessages([
                'file' => 'The filename cannot exceed 255 characters.',
            ]);
        }

        $extension = strtolower(
            $uploadedFile->getClientOriginalExtension()
        );

        $allowedExtension = AllowedExtension::where(
            'name',
            $extension
        )->first();

        if (!$allowedExtension) {
            throw ValidationException::withMessages([
                'file' => 'This file extension is not allowed.',
            ]);
        }

        $request->validate([
            'file' => ['mimes:' . $allowedExtension->name],
        ]);

        $size = $uploadedFile->getSize();
        $userId = $request->user()->id;

        $path = null;

        try {
            DB::transaction(function () use (
                $userId,
                $uploadedFile,
                $allowedExtension,
                $size,
                &$path
            ) {
                $user = User::lockForUpdate()->findOrFail($userId);

                if ($size > $user->availableStorage()) {
                    throw ValidationException::withMessages([
                        'file' => 'Not enough available storage.',
                    ]);
                }

                $path = $uploadedFile->store(
                    'uploads/' . $user->id,
                    'local'
                );

                if (!$path) {
                    throw ValidationException::withMessages([
                        'file' => 'File could not be uploaded.',
                    ]);
                }

                $user->files()->create([
                    'allowed_extension_id' => $allowedExtension->id,
                    'original_name' => $uploadedFile->getClientOriginalName(),
                    'file_path' => $path,
                    'disk' => 'local',
                    'mime_type' => $uploadedFile->getMimeType(),
                    'size' => $size,
                ]);
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        return redirect()->route('files.index')
            ->with('success', 'File uploaded successfully.');
    }

    public function download(File $file): StreamedResponse
    {
        Gate::authorize('download', $file);

        $disk = Storage::disk($file->disk);

        if (!$disk->exists($file->file_path)) {
            abort(404, 'File not found in storage.');
        }

        return $disk->download(
            $file->file_path,
            $file->original_name
        );
    }

    public function destroy(File $file): RedirectResponse
    {
        Gate::authorize('delete', $file);

        $disk = Storage::disk($file->disk);

        if ($disk->exists($file->file_path)) {
            if (!$disk->delete($file->file_path)) {
                return back()->withErrors([
                    'file' => 'File could not be deleted.',
                ]);
            }
        }

        $file->delete();

        return redirect()->route('files.index')
            ->with('success', 'File deleted successfully.');
    }
}