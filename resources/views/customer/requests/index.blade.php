@extends('layouts.app')

@section('title', 'My Service Requests')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">My Service Requests</h2>
            <p class="text-muted">View and track your submitted requests.</p>
        </div>

        <a href="{{ route('customer.requests.create') }}"
           class="btn btn-warning fw-semibold">

            <i class="bi bi-plus-circle"></i>
            New Request

        </a>

    </div>


    <!-- Requests Table Card -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-list-check"></i>
                Request History
            </h5>
        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th>Request ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Submitted On</th>
                            <th>Action</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse($requests as $request)

                            <tr>

                                <td class="fw-semibold">
                                    #{{ $request->id }}
                                </td>

                                <td>
                                    {{ $request->title }}
                                </td>

                                <td>
                                    {{ $request->category->name }}
                                </td>

                                <td>

                                    @if($request->priority == 'high')
                                        <span class="badge bg-danger">High</span>

                                    @elseif($request->priority == 'normal')
                                        <span class="badge bg-warning text-dark">Normal</span>

                                    @else
                                        <span class="badge bg-secondary">Low</span>
                                    @endif

                                </td>


                                <td>

                                    @if($request->status == 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @elseif($request->status == 'assigned')
                                        <span class="badge bg-info text-dark">
                                            Assigned
                                        </span>

                                    @elseif($request->status == 'in_progress')
                                        <span class="badge bg-primary">
                                            In Progress
                                        </span>

                                    @elseif($request->status == 'completed')
                                        <span class="badge bg-success">
                                            Completed
                                        </span>

                                    @elseif($request->status == 'cancelled')
                                        <span class="badge bg-danger">
                                            Cancelled
                                        </span>

                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    @endif

                                </td>


                                <td>
                                    {{ $request->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    <a href="{{ route('customer.requests.show', $request->id) }}"
                                        class="btn btn-sm btn-outline-dark">

                                        <i class="bi bi-eye"></i> View Details

                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-inbox display-4 text-muted"></i>

                                    <h5 class="mt-3">No Requests Found</h5>

                                    <p class="text-muted">
                                        You haven't submitted any service requests yet.
                                    </p>

                                    <a href="{{ route('customer.requests.create') }}"
                                       class="btn btn-warning">

                                        Submit Your First Request

                                    </a>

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