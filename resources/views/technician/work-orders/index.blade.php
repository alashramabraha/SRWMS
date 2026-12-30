@extends('layouts.app')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">My Work Orders</h2>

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

    <div class="card shadow-sm">
        <div class="card-body">

            @if($workOrders->count() > 0)

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Service</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Assigned Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($workOrders as $workOrder)

                                <tr>

                                    <td>{{ $workOrder->id }}</td>

                                    <td>
                                        {{ $workOrder->serviceRequest->title ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $workOrder->serviceRequest->priority ?? 'N/A' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucfirst(str_replace('_', ' ', $workOrder->status)) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $workOrder->assigned_at ?? 'N/A' }}
                                    </td>

                                    <td>
                                        <a href="{{ route('technician.work-orders.show', $workOrder->id) }}"
                                           class="btn btn-sm btn-primary">
                                            View Details
                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="alert alert-info mb-0">
                    No work orders have been assigned to you yet.
                </div>

            @endif

        </div>
    </div>

    <a href="{{ route('technician.dashboard') }}"
       class="btn btn-secondary mt-3">
        Back to Dashboard
    </a>

</div>

@endsection