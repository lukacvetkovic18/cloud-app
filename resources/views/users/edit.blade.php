@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <a href="{{ route('users.index') }}"
       class="back-link mb-4">

        <i class="bi bi-arrow-left me-2"></i>
        Back to users

    </a>

    <div class="mb-4">

        <h1 class="page-title">
            Edit User
        </h1>

        <p class="page-subtitle">
            Manage the account of {{ $user->username }}.
        </p>

    </div>

    <div class="row">

        <div class="col-xl-9">

            <div class="app-card">

                <form method="POST"
                      action="{{ route('users.update', $user) }}">

                    @include('users.partials.form')

                </form>

            </div>

        </div>

    </div>

@endsection