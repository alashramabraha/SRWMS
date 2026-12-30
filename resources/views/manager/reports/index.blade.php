@extends('layouts.app')

@section('title', 'System Reports')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">System Reports</h2>
        <p class="text-muted">Overview of service operations and performance.</p>
    </div>


    <!-- Statistics -->

    <div class="row g-3 mb-4">

        @php
            $cards = [
                ['Total Requests', $totalRequests],
                ['Pending', $pendingRequests],
                ['Assigned', $assignedRequests],
                ['In Progress', $inProgressRequests],
                ['Completed', $completedRequests],
                ['Customers', $totalCustomers],
                ['Technicians', $totalTechnicians],
                ['Average Rating', number_format($averageRating, 1) . ' / 5'],
            ];
        @endphp

        @foreach($cards as $card)

            <div class="col-md-3">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <h3 class="fw-bold">{{ $card[1] }}</h3>

                        <p class="text-muted mb-0">
                            {{ $card[0] }}
                        </p>

                    </div>

                </div>

            </div>

        @endforeach

    </div>


    <!-- Technician Performance -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">Technician Performance</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th>Technician</th>
                            <th>Total Assigned Jobs</th>
                            <th>Completed Jobs</th>
                            <th>Completion Rate</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($technicianPerformance as $technician)

                            @php
                                $total = $technician->assigned_work_orders_count;
                                $completed = $technician->completed_work_orders_count;

                                $rate = $total > 0
                                    ? ($completed / $total) * 100
                                    : 0;
                            @endphp

                            <tr>

                                <td>{{ $technician->name }}</td>

                                <td>{{ $total }}</td>

                                <td>{{ $completed }}</td>

                                <td>

                                    <div class="progress" style="height: 10px;">

                                        <div class="progress-bar bg-success"
                                             style="width: {{ $rate }}%;">
                                        </div>

                                    </div>

                                    <small>{{ number_format($rate, 1) }}%</small>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    No technician data available.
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