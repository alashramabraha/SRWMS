@extends('layouts.app')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">Work Order Details</h2>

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

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-dark text-white">
            Work Order #{{ $workOrder->id }}
        </div>

        <div class="card-body">

            <p>
                <strong>Service:</strong>
                {{ $workOrder->serviceRequest->title ?? 'N/A' }}
            </p>

            <p>
                <strong>Category:</strong>
                {{ $workOrder->serviceRequest->category->name ?? 'N/A' }}
            </p>

            <p>
                <strong>Description:</strong>
                {{ $workOrder->serviceRequest->description ?? 'N/A' }}
            </p>

            <p>
                <strong>Location:</strong>
                {{ $workOrder->serviceRequest->location ?? 'N/A' }}
            </p>

            <p>
                <strong>Priority:</strong>
                {{ $workOrder->serviceRequest->priority ?? 'N/A' }}
            </p>

            <p>
                <strong>Current Status:</strong>

                <span class="badge bg-secondary">
                    {{ ucfirst(str_replace('_', ' ', $workOrder->status)) }}
                </span>

            </p>

            <p>
                <strong>Assigned Date:</strong>
                {{ $workOrder->assigned_at ?? 'N/A' }}
            </p>

            <p>
                <strong>Completion Notes:</strong>
                {{ $workOrder->completion_notes ?? 'Not completed yet.' }}
            </p>

        </div>

    </div>


    @if($workOrder->status != 'completed')

        <div class="card shadow-sm">

            <div class="card-header">
                Update Work Order
            </div>

            <div class="card-body">

                <form action="{{ route('technician.work-orders.status', $workOrder->id) }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Update Status
                        </label>

                        <select name="status" class="form-select" required>

                            @if($workOrder->status == 'assigned')
                                <option value="in_progress">
                                    In Progress
                                </option>
                            @elseif($workOrder->status == 'in_progress')
                                <option value="completed">
                                    Completed
                                </option>
                            @endif

                        </select>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Completion Notes
                        </label>

                        <textarea name="completion_notes"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Enter completion details...">{{ old('completion_notes') }}</textarea>

                    </div>


                    <button type="submit" class="btn btn-success">
                        Update Work Order
                    </button>

                </form>

            </div>

        </div>

    @else

        <div class="alert alert-success">
            This work order has been completed.
        </div>

    @endif


    <a href="{{ route('technician.work-orders.index') }}"
       class="btn btn-secondary mt-3">
        Back to Work Orders
    </a>

</div>

@endsection