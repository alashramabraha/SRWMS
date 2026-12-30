@extends('layouts.app')

@section('title', 'My Feedback')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Service Feedback</h2>
        <p class="text-muted">Rate your completed services and share your experience.</p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">Completed Service Requests</h5>
        </div>

        <div class="card-body">

            @forelse($requests as $request)

                <div class="border rounded p-3 mb-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h5>{{ $request->title }}</h5>

                            <p class="text-muted mb-1">
                                {{ $request->category->name }}
                            </p>

                            <small>
                                Request #{{ $request->id }}
                            </small>
                        </div>

                        <div>

                            @if($request->feedback)

                                <span class="badge bg-success">
                                    Feedback Submitted
                                </span>

                                <p class="mt-2 mb-0">
                                    Rating: {{ $request->feedback->rating }}/5
                                </p>

                            @else

                                <a href="{{ route('customer.feedback.create', $request->id) }}"
                                   class="btn btn-warning">
                                    Give Feedback
                                </a>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-5">

                    <i class="bi bi-chat-square-text display-4 text-muted"></i>

                    <h5 class="mt-3">No Completed Services</h5>

                    <p class="text-muted">
                        Completed service requests will appear here.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection