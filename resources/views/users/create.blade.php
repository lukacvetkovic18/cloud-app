@extends('layouts.app')

@section('title', 'Create User')

@section('content')

    <div class="mb-4">

        <a href="{{ route('users.index') }}"
           class="back-link mb-3">

            <i class="bi bi-arrow-left me-2"></i>
            Back to Users

        </a>

        <h1 class="page-title">
            Create User
        </h1>

        <p class="page-subtitle">
            Add a new user to your CloudApp workspace.
        </p>

    </div>

    <div class="row">

        <div class="col-xl-9">

            <div class="app-card">

                <form method="POST"
                      action="{{ route('users.store') }}">

                    @csrf

                    @include('users.partials.form', [
                        'isEdit' => false,
                    ])

                </form>

            </div>

        </div>

    </div>

@endsection