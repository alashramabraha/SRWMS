@extends('layouts.guest')

@section('title', 'Register')

@section('content')

<div class="auth-page">

    <div class="auth-container">

        <div class="auth-brand-panel">

            <img src="{{ asset('images/service.png') }}"
                 alt="SRWMS Logo">

            <h2>SRWMS</h2>

            <h5>Service Request & Work Order Management System</h5>

            <p class="mt-3">
                Register to submit and track your
                service requests with ease.
            </p>

        </div>

    </div>

</div>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center">
                    <h3>Create Account</h3>
                </div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.submit') }}">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                required
                            >
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Email Address</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="{{ old('phone') }}"
                            >
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required
                            >
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                required
                            >
                        </div>


                        <button type="submit" class="btn btn-primary w-100">
                            Register
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        Already have an account?
                        <a href="{{ route('login') }}">Login</a>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection