@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <div class="mb-4">

        <a href="{{ route('users.index') }}"
           class="back-link mb-3">

            <i class="bi bi-arrow-left me-2"></i>
            Back to Users

        </a>

        <h1 class="page-title">
            Edit User
        </h1>

        <p class="page-subtitle">
            Manage account information, roles and storage allocation.
        </p>

    </div>

    <div class="row">

        <div class="col-xl-9">

            <div class="app-card">

                <form method="POST"
                      action="{{ route('users.update', $user) }}">

                    @csrf
                    @method('PATCH')

                    @include('users.partials.form', [
                        'isEdit' => true,
                    ])

                </form>

            </div>

        </div>

    </div>

@endsection