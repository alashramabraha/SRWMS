@extends('layouts.app')

@section('title', 'New Service Request')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">New Service Request</h2>
            <p class="text-muted">Submit a request for maintenance or services.</p>
        </div>

        <a href="{{ route('customer.requests.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> My Requests
        </a>
    </div>


    <!-- Request Form Card -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-clipboard-plus"></i>
                Request Details
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('customer.requests.store') }}"
                  method="POST">

                @csrf

                <!-- Service Category -->
                <div class="mb-3">
                    <label for="category_id" class="form-label fw-semibold">
                        Service Category
                    </label>

                    <select name="category_id"
                            id="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">

                        <option value="">Select a category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <!-- Request Title -->
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">
                        Request Title
                    </label>

                    <input type="text"
                           name="title"
                           id="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title') }}"
                           placeholder="e.g. Electrical wiring problem">

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <!-- Description -->
                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">
                        Description
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Describe the problem in detail...">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <!-- Location -->
                <div class="mb-3">
                    <label for="location" class="form-label fw-semibold">
                        Location
                    </label>

                    <input type="text"
                           name="location"
                           id="location"
                           class="form-control @error('location') is-invalid @enderror"
                           value="{{ old('location') }}"
                           placeholder="Enter the service location">

                    @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <!-- Priority -->
                <div class="mb-4">
                    <label for="priority" class="form-label fw-semibold">
                        Priority
                    </label>

                    <select name="priority"
                            id="priority"
                            class="form-select @error('priority') is-invalid @enderror">

                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>
                            Low
                        </option>

                        <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>
                            Normal
                        </option>

                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>
                            High
                        </option>

                    </select>

                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <!-- Submit -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('customer.dashboard') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-warning fw-semibold">
                        <i class="bi bi-send"></i>
                        Submit Request
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection