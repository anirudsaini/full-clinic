@extends('layouts.app')

@section('title', 'Add Doctor')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-0">

            Add Doctor

        </h3>

        <small class="text-muted">

            Create a new doctor account.

        </small>

    </div>

    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">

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

        <form action="{{ route('doctors.store') }}" method="POST">

            @csrf

            <div class="row">

                <!-- Doctor Name -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Doctor Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required>

                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        required>

                </div>

                <!-- Phone -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Phone</label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        required>

                </div>

                <!-- Specialization -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Specialization</label>

                    <input
                        type="text"
                        name="specialization"
                        class="form-control"
                        value="{{ old('specialization') }}"
                        required>

                </div>

                <!-- Qualification -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Qualification</label>

                    <input
                        type="text"
                        name="qualification"
                        class="form-control"
                        value="{{ old('qualification') }}"
                        required>

                </div>

                <!-- Experience -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Experience (Years)

                    </label>

                    <input
                        type="number"
                        name="experience"
                        class="form-control"
                        value="{{ old('experience') }}"
                        required>

                </div>

                <!-- Consultation Fee -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        Consultation Fee

                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="consultation_fee"
                        class="form-control"
                        value="{{ old('consultation_fee') }}"
                        required>

                </div>

                <!-- Address -->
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

            <button class="btn btn-primary">

                Save Doctor

            </button>

        </form>

    </div>

</div>

@endsection