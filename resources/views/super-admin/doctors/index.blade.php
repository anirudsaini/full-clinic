@extends('layouts.app')

@section('title', 'Doctors')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-0">

            Doctor Management

        </h3>

        <small class="text-muted">

            Manage all doctors from here.

        </small>

    </div>

    <a href="{{ route('doctors.create') }}" class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Add Doctor

    </a>

</div>

{{-- Success Message --}}
@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

{{-- Error Message --}}
@if(session('error'))

<div class="alert alert-danger">

    {{ session('error') }}

</div>

@endif

<div class="card shadow border-0">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary">

                    <tr>

                        <th width="80">#</th>

                        <th>Doctor Code</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Phone</th>

                        <th>Specialization</th>

                        <th>Status</th>

                        <th width="180">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($doctors as $doctor)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $doctor->doctor_code }}

                        </td>

                        <td>

                            {{ $doctor->user->name }}

                        </td>

                        <td>

                            {{ $doctor->user->email }}

                        </td>

                        <td>

                            {{ $doctor->phone }}

                        </td>

                        <td>

                            {{ $doctor->specialization }}

                        </td>

                        <td>

                            @if($doctor->status)

                                <span class="badge bg-success">

                                    Active

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Inactive

                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('doctors.edit',$doctor->id) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="{{ route('doctors.destroy',$doctor->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf

                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete this doctor?')"
                                    class="btn btn-danger btn-sm">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="text-center">

                            No Doctors Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $doctors->links() }}

        </div>

    </div>

</div>

@endsection