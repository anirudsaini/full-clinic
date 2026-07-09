@extends('layouts.app')

@section('title', 'Edit Patient')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-0">
            Edit Patient
        </h3>

        <small class="text-muted">
            Update patient information.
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

        <form action="{{ route('patients.update', $patient->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <!-- Patient Name -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Patient Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $patient->name) }}"
                        required>

                </div>

                <!-- Gender -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Gender</label>

                    <select
                        name="gender"
                        class="form-select"
                        required>

                        <option value="Male"
                            {{ $patient->gender == 'Male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option value="Female"
                            {{ $patient->gender == 'Female' ? 'selected' : '' }}>
                            Female
                        </option>

                        <option value="Other"
                            {{ $patient->gender == 'Other' ? 'selected' : '' }}>
                            Other
                        </option>

                    </select>

                </div>

                <!-- Age -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Age</label>

                    <input
                        type="number"
                        name="age"
                        class="form-control"
                        value="{{ old('age', $patient->age) }}"
                        required>

                </div>

                <!-- Phone -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Phone</label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', $patient->phone) }}"
                        required>

                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $patient->email) }}">

                </div>

                <!-- Blood Group -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Blood Group</label>

                    <select
                        name="blood_group"
                        class="form-select">

                        <option value="">Select Blood Group</option>

                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $group)

                            <option value="{{ $group }}"
                                {{ $patient->blood_group == $group ? 'selected' : '' }}>

                                {{ $group }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Status -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">Status</label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="1"
                            {{ $patient->status ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                            {{ !$patient->status ? 'selected' : '' }}>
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
                        required>{{ old('address', $patient->address) }}</textarea>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-primary">

                Update Patient

            </button>

        </form>

    </div>

</div>

@endsection