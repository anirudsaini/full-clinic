@extends('layouts.app')

@section('title', 'Edit Front Desk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-0">
            Edit Front Desk
        </h3>

        <small class="text-muted">
            Update Front Desk employee information.
        </small>

    </div>

    <a href="{{ route('front-desks.index') }}" class="btn btn-secondary">
        Back
    </a>

</div>

@if ($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<div class="card shadow border-0">

    <div class="card-body">

        <form action="{{ route('front-desks.update', $frontDesk->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <!-- Name -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Full Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $frontDesk->user->name) }}"
                        required>

                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $frontDesk->user->email) }}"
                        required>

                </div>

                <!-- Phone -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Phone Number</label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', $frontDesk->phone) }}"
                        required>

                </div>

                <!-- Status -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Status</label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="1" {{ $frontDesk->status ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ !$frontDesk->status ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>

                <!-- Address -->
                <div class="col-md-12 mb-3">

                    <label class="form-label">Address</label>

                    <textarea
                        name="address"
                        rows="3"
                        class="form-control"
                        required>{{ old('address', $frontDesk->address) }}</textarea>

                </div>

            </div>

            <button type="submit" class="btn btn-primary">

                Update Front Desk

            </button>

        </form>

    </div>

</div>

@endsection