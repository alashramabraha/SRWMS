@extends('layouts.app')

@section('title', 'Request Details')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Request Details</h2>
            <p class="text-muted">View your service request information and progress.</p>
        </div>

        <a href="{{ route('customer.requests.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i> Back to My Requests

        </a>

    </div>


    <!-- Request Information -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-dark text-white py-3">

            <h5 class="mb-0">
                Request #{{ $request->id }}
            </h5>

        </div>

        <div class="card-body p-4">

            <h4 class="fw-bold">{{ $request->title }}</h4>

            <p class="text-muted">
                {{ $request->description }}
            </p>

            <hr>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>Category:</strong>
                    <p>{{ $request->category->name }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Location:</strong>
                    <p>{{ $request->location ?? 'Not provided' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Priority:</strong>
                    <p>{{ ucfirst($request->priority) }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Submitted On:</strong>
                    <p>{{ $request->created_at->format('d M Y, h:i A') }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Current Status:</strong>

                    <p>
                        <span class="badge bg-warning text-dark">
                            {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                        </span>
                    </p>
                </div>

            </div>

        </div>

    </div>


    <!-- Work Order Information -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">

            <h5 class="mb-0">
                <i class="bi bi-tools"></i>
                Work Order & Technician Information
            </h5>

        </div>

        <div class="card-body p-4">

            @forelse($request->workOrders as $workOrder)

                <div class="border rounded p-3 mb-3">

                    <h6 class="fw-bold">
                        Work Order #{{ $workOrder->id }}
                    </h6>

                    <p>
                        <strong>Technician:</strong>
                        {{ $workOrder->technician->name }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ ucfirst(str_replace('_', ' ', $workOrder->status)) }}
                    </p>

                    <p>
                        <strong>Scheduled Date:</strong>

                        {{ $workOrder->scheduled_date
                            ? $workOrder->scheduled_date->format('d M Y, h:i A')
                            : 'Not scheduled yet' }}
                    </p>

                    <p>
                        <strong>Completion Notes:</strong>
                        {{ $workOrder->completion_notes ?? 'No completion notes yet.' }}
                    </p>

                </div>

            @empty

                <div class="text-center py-4">

                    <i class="bi bi-hourglass-split display-5 text-muted"></i>

                    <h6 class="mt-3">Awaiting Assignment</h6>

                    <p class="text-muted mb-0">
                        Your request has not been assigned to a technician yet.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection