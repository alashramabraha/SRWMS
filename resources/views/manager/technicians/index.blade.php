@extends('layouts.app')

@section('title', 'Manage Technicians')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Technician Management</h2>
            <p class="text-muted">Manage your maintenance team.</p>
        </div>

        <a href="{{ route('manager.technicians.create') }}"
           class="btn btn-warning fw-semibold">

            <i class="bi bi-person-plus"></i>
            Add Technician

        </a>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">Technicians</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Account Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($technicians as $technician)

                            <tr>

                                <td>#{{ $technician->id }}</td>

                                <td>{{ $technician->name }}</td>

                                <td>{{ $technician->email }}</td>

                                <td>{{ $technician->phone ?? 'N/A' }}</td>

                                <td>

                                    @if($technician->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif

                                </td>

                                <td>

                                    <form action="{{ route('manager.technicians.toggle', $technician->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm {{ $technician->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">

                                            {{ $technician->is_active ? 'Deactivate' : 'Activate' }}

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    No technicians found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection