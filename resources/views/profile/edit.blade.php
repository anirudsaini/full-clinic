@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="mb-4">

        <h3 class="fw-bold">

            My Profile

        </h3>

        <p class="text-muted">

            Manage your account settings.

        </p>

    </div>

    <!-- Update Profile -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <strong>

                Update Profile Information

            </strong>

        </div>

        <div class="card-body">

            @include('profile.partials.update-profile-information-form')

        </div>

    </div>

    <!-- Change Password -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <strong>

                Change Password

            </strong>

        </div>

        <div class="card-body">

            @include('profile.partials.update-password-form')

        </div>

    </div>

    <!-- Delete Account -->
    {{-- <div class="card shadow-sm">

        <div class="card-header bg-danger text-white">

            <strong>

                Delete Account

            </strong>

        </div>

        <div class="card-body">

            @include('profile.partials.delete-user-form')

        </div>

    </div>

</div> --}}

@endsection