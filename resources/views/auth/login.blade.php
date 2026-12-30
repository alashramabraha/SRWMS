@extends('layouts.guest')

@section('title', 'Login')

@section('content')

<div class="auth-page">

    <div class="auth-container">

        <!-- Branding -->
        <div class="auth-brand-panel">

            <img src="{{ asset('images/service.png') }}"
                 alt="SRWMS Logo">

            <h2>SRWMS</h2>

            <h5>Service Request & Work Order Management System</h5>

            <p class="mt-3">
                Efficient service management,
                transparent communication
                and reliable maintenance operations.
            </p>

        </div>

    </div>
    
</div>    

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center">
                    <h3>Login</h3>
                </div>

                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.submit') }}">

                        @csrf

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
                            <label class="form-label">Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required
                            >
                        </div>


                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        Don't have an account?
                        <a href="{{ route('register') }}">Register</a>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection