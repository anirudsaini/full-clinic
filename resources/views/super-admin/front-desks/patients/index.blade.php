@extends('layouts.app')

@section('title', 'Patients')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-0">
            Patient Management
        </h3>

        <small class="text-muted">
            Manage all patients.
        </small>

    </div>

    <a href="{{ route('patients.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Add Patient
    </a>

</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<div class="card shadow border-0">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-primary">

                    <tr>

                        <th>#</th>
                        <th>Patient Code</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Phone</th>
                        <th>Blood Group</th>
                        <th>Status</th>
                        <th width="180">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($patients as $patient)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $patient->patient_code }}</td>

                        <td>{{ $patient->name }}</td>

                        <td>{{ $patient->gender }}</td>

                        <td>{{ $patient->age }}</td>

                        <td>{{ $patient->phone }}</td>

                        <td>{{ $patient->blood_group ?? '-' }}</td>

                        <td>

                            @if($patient->status)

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

                            <a href="{{ route('patients.edit',$patient->id) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="{{ route('patients.destroy',$patient->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this patient?')">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="9" class="text-center">

                            No Patients Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $patients->links() }}

        </div>

    </div>

</div>

@endsection
