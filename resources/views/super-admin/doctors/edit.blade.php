@extends('layouts.app')

@section('title', 'Edit Doctor')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-0">
            Edit Doctor
        </h3>

        <small class="text-muted">
            Update doctor information.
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

        <form action="{{ route('doctors.update',$doctor->id) }}"
              method="POST">

            @csrf

            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Doctor Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name',$doctor->user->name) }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email',$doctor->user->email) }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Phone</label>

                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone',$doctor->phone) }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Specialization</label>

                    <input type="text"
                           name="specialization"
                           class="form-control"
                           value="{{ old('specialization',$doctor->specialization) }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Qualification</label>

                    <input type="text"
                           name="qualification"
                           class="form-control"
                           value="{{ old('qualification',$doctor->qualification) }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Experience</label>

                    <input type="number"
                           name="experience"
                           class="form-control"
                           value="{{ old('experience',$doctor->experience) }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Consultation Fee</label>

                    <input type="number"
                           step="0.01"
                           name="consultation_fee"
                           class="form-control"
                           value="{{ old('consultation_fee',$doctor->consultation_fee) }}"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Status</label>

                    <select name="status" class="form-select">

                        <option value="1"
                            {{ $doctor->status ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                            {{ !$doctor->status ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>

                <div class="col-md-12 mb-3">

                    <label>Address</label>

                    <textarea name="address"
                              rows="3"
                              class="form-control"
                              required>{{ old('address',$doctor->address) }}</textarea>

                </div>

            </div>

            <button class="btn btn-primary">

                Update Doctor

            </button>

        </form>

    </div>

</div>

@endsection