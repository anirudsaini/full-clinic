@extends('layouts.app')

@section('title', 'Add Patient')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-0">
            Add Patient
        </h3>

        <small class="text-muted">
            Register a new patient.
        </small>

    </div>

    <a href="{{ route('patients.index') }}" class="btn btn-secondary">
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

        <form action="{{ route('patients.store') }}" method="POST">

            @csrf

            <div class="row">

                <!-- Patient Name -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Patient Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           required>

                </div>

                <!-- Gender -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Gender</label>

                    <select name="gender"
                            class="form-select"
                            required>

                        <option value="">Select Gender</option>

                        <option value="Male">Male</option>

                        <option value="Female">Female</option>

                        <option value="Other">Other</option>

                    </select>

                </div>

                <!-- Age -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Age</label>

                    <input type="number"
                           name="age"
                           class="form-control"
                           value="{{ old('age') }}"
                           required>

                </div>

                <!-- Mobile -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Mobile Number</label>

                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone') }}"
                           required>

                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}">

                </div>

                <!-- Blood Group -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Blood Group</label>

                    <select name="blood_group"
                            class="form-select">

                        <option value="">Select Blood Group</option>

                        <option>A+</option>
                        <option>A-</option>
                        <option>B+</option>
                        <option>B-</option>
                        <option>AB+</option>
                        <option>AB-</option>
                        <option>O+</option>
                        <option>O-</option>

                    </select>

                </div>

                <!-- Address -->
                <div class="col-md-12 mb-3">

                    <label class="form-label">Address</label>

                    <textarea name="address"
                              rows="3"
                              class="form-control"
                              required>{{ old('address') }}</textarea>

                </div>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                Save Patient

            </button>

        </form>

    </div>

</div>

@endsection