@extends('layouts.app')

@section('title', 'Customer Dashboard | SRWMS')

@section('content')

<!-- Dashboard Heading -->

<div class="dashboard-header mb-4">

    <div>
        <h2>Welcome, {{ $customer->name }}!</h2>

        <p>
            Manage your service requests and track their progress.
        </p>
    </div>

    <a href="{{ route('customer.requests.create') }}" class="btn btn-new-request">
        <i class="bi bi-plus-circle me-2"></i>
        New Service Request
    </a>

</div>


<!-- Statistics Cards -->

<div class="row g-4 mb-4">

    <!-- Total Requests -->

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon navy-icon">
                <i class="bi bi-clipboard-data"></i>
            </div>

            <div>
                <p>Total Requests</p>
                <h3>{{ $totalRequests }}</h3>
            </div>

        </div>

    </div>


    <!-- Pending Requests -->

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon gold-icon">
                <i class="bi bi-clock-history"></i>
            </div>

            <div>
                <p>Pending</p>
                <h3>{{ $pendingRequests }}</h3>
            </div>

        </div>

    </div>


    <!-- In Progress -->

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon blue-icon">
                <i class="bi bi-arrow-repeat"></i>
            </div>

            <div>
                <p>In Progress</p>
                <h3>{{ $inProgressRequests }}</h3>
            </div>

        </div>

    </div>


    <!-- Completed -->

    <div class="col-md-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon green-icon">
                <i class="bi bi-check-circle"></i>
            </div>

            <div>
                <p>Completed</p>
                <h3>{{ $completedRequests }}</h3>
            </div>

        </div>

    </div>

</div>


<!-- Recent Requests -->

<div class="recent-requests-card">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4>Recent Service Requests</h4>
            <p class="text-muted mb-0">
                Your latest submitted requests.
            </p>
        </div>

        <a href="#" class="view-all-link">
            View All
        </a>

    </div>


    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>


            <tbody>

                @forelse($recentRequests as $request)

                    <tr>

                        <td>#{{ $request->id }}</td>

                        <td>{{ $request->title }}</td>

                        <td>
                            {{ $request->category->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ ucfirst($request->priority) }}
                        </td>

                        <td>

                            <span class="status-badge status-{{ str_replace('_', '-', $request->status) }}">
                                {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                            </span>

                        </td>

                        <td>
                            {{ $request->created_at->format('d M Y') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-5">

                            <i class="bi bi-inbox empty-icon"></i>

                            <p class="mt-3 mb-0">
                                You haven't submitted any service requests yet.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection