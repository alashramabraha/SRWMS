@extends('layouts.app')

@section('title', 'Request Details')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Request #{{ $request->id }}</h2>
            <p class="text-muted">Review customer request information.</p>
        </div>

        <a href="{{ route('manager.requests.index') }}"
           class="btn btn-outline-secondary">
            Back to Requests
        </a>

    </div>

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Customer Information</h5>
        </div>

        <div class="card-body">

            <p><strong>Name:</strong> {{ $request->customer->name }}</p>

            <p><strong>Email:</strong> {{ $request->customer->email }}</p>

            <p><strong>Phone:</strong> {{ $request->customer->phone ?? 'Not provided' }}</p>

        </div>

    </div>


    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Service Request Information</h5>
        </div>

        <div class="card-body">

            <p><strong>Title:</strong> {{ $request->title }}</p>

            <p><strong>Category:</strong> {{ $request->category->name }}</p>

            <p><strong>Description:</strong> {{ $request->description }}</p>

            <p><strong>Location:</strong> {{ $request->location ?? 'Not provided' }}</p>

            <p><strong>Priority:</strong> {{ ucfirst($request->priority) }}</p>

            <p><strong>Status:</strong>
                {{ ucfirst(str_replace('_', ' ', $request->status)) }}
            </p>

            <p><strong>Submitted:</strong>
                {{ $request->created_at->format('d M Y, h:i A') }}
            </p>

        </div>

    </div>


    @if($request->status == 'pending')

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">Assign Technician</h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('manager.requests.assign', $request->id) }}"
                method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Select Technician
                    </label>

                    <select name="technician_id" class="form-select" required>

                        <option value="">Choose a technician</option>

                        @foreach($technicians as $technician)

                            <option value="{{ $technician->id }}">
                                {{ $technician->name }} - {{ $technician->email }}
                            </option>

                        @endforeach

                    </select>

                    @error('technician_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Scheduled Date
                    </label>

                    <input type="datetime-local"
                        name="scheduled_date"
                        class="form-control"
                        value="{{ old('scheduled_date') }}">

                    @error('scheduled_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                </div>

                <button type="submit" class="btn btn-warning fw-semibold">
                    <i class="bi bi-person-check"></i>
                    Assign Technician
                </button>

            </form>

        </div>

    </div>

    @endif


    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Existing Work Orders</h5>
        </div>

        <div class="card-body">

            @forelse($request->workOrders as $workOrder)

                <div class="border rounded p-3 mb-3">

                    <p><strong>Work Order:</strong> #{{ $workOrder->id }}</p>

                    <p><strong>Technician:</strong> {{ $workOrder->technician->name }}</p>

                    <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $workOrder->status)) }}</p>

                </div>

            @empty

                <p class="text-muted mb-0">
                    No technician has been assigned yet.
                </p>

            @endforelse

        </div>

    </div>

</div>

@endsection