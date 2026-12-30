@extends('layouts.app')

@section('title', 'Add Technician')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Add Technician</h2>
        <p class="text-muted">Create a new technician account.</p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">Technician Information</h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('manager.technicians.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label fw-semibold">Full Name</label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control"
                           required>

                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">Email</label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control"
                           required>

                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">Phone</label>

                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           class="form-control"
                           required>

                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">Password</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>

                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                </div>


                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Confirm Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           required>

                </div>


                <button type="submit" class="btn btn-warning fw-semibold">
                    Create Technician
                </button>

                <a href="{{ route('manager.technicians.index') }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

@endsection