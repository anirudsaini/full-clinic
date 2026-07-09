@extends('layouts.app')

@section('title', 'Add Front Desk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-0">
            Add Front Desk
        </h3>

        <small class="text-muted">
            Create a new Front Desk employee.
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

        <form action="{{ route('front-desks.store') }}" method="POST">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Address
                    </label>

                    <textarea
                        name="address"
                        rows="3"
                        class="form-control"
                        required>{{ old('address') }}</textarea>

                </div>

            </div>

            <button type="submit" class="btn btn-primary">

                Save Front Desk

            </button>

        </form>

    </div>

</div>

@endsection