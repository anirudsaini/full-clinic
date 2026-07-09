@extends('layouts.app')

@section('title', 'Front Desk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-0">
            Front Desk Management
        </h3>

        <small class="text-muted">
            Manage all front desk employees.
        </small>

    </div>

    <a href="{{ route('front-desks.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Front Desk
    </a>

</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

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

                        <th>#</th>

                        <th>Employee Code</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Phone</th>

                        <th>Status</th>

                        <th width="180">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($frontDesks as $frontDesk)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $frontDesk->employee_code }}</td>

                        <td>{{ $frontDesk->user->name }}</td>

                        <td>{{ $frontDesk->user->email }}</td>

                        <td>{{ $frontDesk->phone }}</td>

                        <td>

                            @if($frontDesk->status)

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

                            <a href="{{ route('front-desks.edit',$frontDesk->id) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="{{ route('front-desks.destroy',$frontDesk->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf

                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this employee?')">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="text-center">

                            No Front Desk Employee Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            {{ $frontDesks->links() }}

        </div>

    </div>

</div>

@endsection