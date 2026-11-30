@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-4">

        <h1 class="page-title">
            Welcome, {{ auth()->user()->first_name }}
        </h1>

        <p class="page-subtitle">
            Manage your files and cloud storage.
        </p>

    </div>

    <div class="app-card">

        <h5 class="mb-3">Your workspace</h5>

        <p class="text-secondary">
            Access your files, manage your storage
            and update your account.
        </p>

        <a href="{{ route('files.index') }}"
           class="btn btn-primary">

            <i class="bi bi-folder me-2"></i>
            Manage Files

        </a>

    </div>

@endsection