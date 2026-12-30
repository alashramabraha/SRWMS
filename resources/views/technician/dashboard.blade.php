@extends('layouts.app')

@section('title', 'Technician Dashboard')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Technician Dashboard</h2>
        <p class="text-muted">View and manage your assigned work orders.</p>
    </div>


    <!-- Statistics -->

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h3>{{ $totalJobs }}</h3>
                <p class="text-muted mb-0">Total Jobs</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h3>{{ $assignedJobs }}</h3>
                <p class="text-muted mb-0">Assigned</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h3>{{ $inProgressJobs }}</h3>
                <p class="text-muted mb-0">In Progress</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h3>{{ $completedJobs }}</h3>
                <p class="text-muted mb-0">Completed</p>
            </div>
        </div>

    </div>


    <!-- Work Orders -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">
                <a href="{{ route('technician.work-orders.index') }}">
                    My Work Orders
                </a>
            </h5>
        </div>

        <div class="card-body">

            @forelse($workOrders as $workOrder)

                <div class="border rounded p-3 mb-3">

                    <h5 class="fw-bold">
                        Work Order #{{ $workOrder->id }}
                    </h5>

                    <p>
                        <strong>Request:</strong>
                        {{ $workOrder->serviceRequest->title }}
                    </p>

                    <p>
                        <strong>Category:</strong>
                        {{ $workOrder->serviceRequest->category->name }}
                    </p>

                    <p>
                        <strong>Location:</strong>
                        {{ $workOrder->serviceRequest->location ?? 'Not provided' }}
                    </p>

                    <p>
                        <strong>Description:</strong>
                        {{ $workOrder->serviceRequest->description }}
                    </p>

                    <p>
                        <strong>Scheduled:</strong>

                        {{ $workOrder->scheduled_date
                            ? $workOrder->scheduled_date->format('d M Y, h:i A')
                            : 'Not scheduled' }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ ucfirst(str_replace('_', ' ', $workOrder->status)) }}
                    </p>


                    @if($workOrder->status != 'completed')

                        <form action="{{ route('technician.work-orders.status', $workOrder->id) }}"
                              method="POST">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Update Work Status
                                </label>

                                <select name="status" class="form-select" required>

                                    @if($workOrder->status == 'assigned')
                                        <option value="in_progress">Start Work</option>
                                    @elseif($workOrder->status == 'in_progress')
                                        <option value="completed">Complete Work</option>
                                    @endif

                                </select>

                            </div>

                            @if($workOrder->status == 'in_progress')

                                <div class="mb-3">

                                    <label class="form-label fw-semibold">
                                        Completion Notes
                                    </label>

                                    <textarea name="completion_notes"
                                              class="form-control"
                                              rows="3"
                                              placeholder="Describe the work completed..."></textarea>

                                </div>

                            @endif

                            <button type="submit" class="btn btn-warning fw-semibold">
                                Update Status
                            </button>

                        </form>

                    @else

                        <span class="badge bg-success">
                            Work Completed
                        </span>

                        <p class="mt-2">
                            <strong>Completion Notes:</strong>
                            {{ $workOrder->completion_notes ?? 'No notes provided.' }}
                        </p>

                    @endif

                </div>

            @empty

                <div class="text-center py-5">

                    <i class="bi bi-tools display-4 text-muted"></i>

                    <h5 class="mt-3">No Work Orders Assigned</h5>

                    <p class="text-muted">
                        Your assigned work orders will appear here.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection