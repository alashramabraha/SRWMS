@extends('layouts.app')

@section('title', 'Manager Dashboard')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Manager Dashboard</h2>
        <p class="text-muted">Monitor and manage service operations.</p>
    </div>

    <div class="row g-3 mb-4">

        @php
            $cards = [
                ['Total Requests', $totalRequests, 'bi-clipboard-data'],
                ['Pending Requests', $pendingRequests, 'bi-hourglass-split'],
                ['Assigned Requests', $assignedRequests, 'bi-person-check'],
                ['Completed Requests', $completedRequests, 'bi-check-circle'],
                ['Customers', $totalCustomers, 'bi-people'],
                ['Technicians', $totalTechnicians, 'bi-tools'],
            ];
        @endphp

        @foreach($cards as $card)

            <div class="col-md-4 col-lg-2">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <i class="bi {{ $card[2] }} fs-3 text-warning"></i>

                        <h3 class="fw-bold mt-2">{{ $card[1] }}</h3>

                        <p class="text-muted mb-0">{{ $card[0] }}</p>

                    </div>

                </div>

            </div>

        @endforeach

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">Recent Service Requests</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Request</th>
                            <th>Category</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentRequests as $request)

                            <tr>
                                <td>#{{ $request->id }}</td>
                                <td>{{ $request->customer->name }}</td>
                                <td>{{ $request->title }}</td>
                                <td>{{ $request->category->name }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $request->status)) }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    No requests available.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <a href="{{ route('manager.requests.index') }}"
       class="btn btn-warning mt-3 fw-semibold">
        Manage All Requests
    </a>

</div>

@endsection