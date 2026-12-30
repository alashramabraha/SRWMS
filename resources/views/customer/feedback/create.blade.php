@extends('layouts.app')

@section('title', 'Submit Feedback')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Submit Feedback</h2>
        <p class="text-muted">Share your experience with our service team.</p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">Request #{{ $serviceRequest->id }}</h5>
        </div>

        <div class="card-body p-4">

            <h5>{{ $serviceRequest->title }}</h5>

            <p class="text-muted">
                {{ $serviceRequest->category->name }}
            </p>

            <hr>

            <form action="{{ route('customer.feedback.store', $serviceRequest->id) }}"
                  method="POST">

                @csrf

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Rate Your Experience
                    </label>

                    <select name="rating"
                            class="form-select @error('rating') is-invalid @enderror"
                            required>

                        <option value="">Select Rating</option>
                        <option value="1">1 - Poor</option>
                        <option value="2">2 - Fair</option>
                        <option value="3">3 - Good</option>
                        <option value="4">4 - Very Good</option>
                        <option value="5">5 - Excellent</option>

                    </select>

                    @error('rating')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Comments
                    </label>

                    <textarea name="comments"
                              rows="4"
                              class="form-control"
                              placeholder="Share your experience...">{{ old('comments') }}</textarea>

                    @error('comments')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                </div>

                <button type="submit" class="btn btn-warning fw-semibold">
                    Submit Feedback
                </button>

                <a href="{{ route('customer.feedback.index') }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

@endsection