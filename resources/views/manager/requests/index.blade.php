@extends('layouts.app')

@section('title', 'Manage Service Requests')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Service Requests</h2>
        <p class="text-muted">Manage all customer service requests.</p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">All Requests</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($requests as $request)

                            <tr>
                                <td>#{{ $request->id }}</td>

                                <td>{{ $request->customer->name }}</td>

                                <td>{{ $request->title }}</td>

                                <td>{{ $request->category->name }}</td>

                                <td>{{ ucfirst($request->priority) }}</td>

                                <td>
                                    <span class="badge bg-warning text-dark">
                                        {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('manager.requests.show', $request->id) }}"
                                       class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    No service requests found.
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