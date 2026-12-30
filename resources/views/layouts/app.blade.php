<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title', 'SRWMS | Service Management')</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet">

<!-- Application CSS and JS -->
@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="srwms-body">

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg srwms-navbar">

    <div class="container-fluid px-4">

        <a class="navbar-brand srwms-brand" href="/">
            <span class="brand-icon">
                <i class="bi bi-tools"></i>
            </span>
            SRWMS
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">

            <span class="text-light">
                <i class="bi bi-person-circle me-1"></i>
                {{ auth()->user()->name ?? 'User' }}

                <small class="ms-1 text-warning">
                    ({{ ucfirst(auth()->user()->role ?? 'Guest') }})
                </small>
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-logout">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </button>
            </form>

        </div>

    </div>

</nav>


<!-- Main Application Container -->
<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->
        <aside class="col-md-3 col-lg-2 srwms-sidebar">

            <div class="sidebar-heading">
                MENU
            </div>


            {{-- CUSTOMER NAVIGATION --}}
            @if(auth()->user()->role === 'customer')

                <a href="{{ route('customer.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>

                <a href="{{ route('customer.requests.index') }}"
                   class="sidebar-link {{ request()->routeIs('customer.requests.*') ? 'active' : '' }}">

                    <i class="bi bi-clipboard-check"></i>
                    My Requests

                </a>

                <a href="{{ route('customer.requests.create') }}"
                   class="sidebar-link">

                    <i class="bi bi-plus-circle"></i>
                    Submit Request

                </a>

                <a href="{{ route('customer.feedback.index') }}"
                   class="sidebar-link {{ request()->routeIs('customer.feedback.*') ? 'active' : '' }}">

                    <i class="bi bi-chat-left-text"></i>
                    Feedback

                </a>


            {{-- MANAGER NAVIGATION --}}
            @elseif(auth()->user()->role === 'manager')

                <a href="{{ route('manager.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>

                <a href="{{ route('manager.requests.index') }}"
                   class="sidebar-link {{ request()->routeIs('manager.requests.*') ? 'active' : '' }}">

                    <i class="bi bi-clipboard-check"></i>
                    All Requests

                </a>

                <a href="{{ route('manager.customers.index') }}"
                   class="sidebar-link {{ request()->routeIs('manager.customers.*') ? 'active' : '' }}">

                    <i class="bi bi-people"></i>
                    Customers

                </a>

                <a href="{{ route('manager.technicians.index') }}"
                   class="sidebar-link {{ request()->routeIs('manager.technicians.*') ? 'active' : '' }}">

                    <i class="bi bi-person-gear"></i>
                    Technicians

                </a>

                <a href="{{ route('manager.technicians.create') }}"
                   class="sidebar-link">

                    <i class="bi bi-person-plus"></i>
                    Add Technician

                </a>

                <a href="{{ route('manager.reports.index') }}"
                   class="sidebar-link {{ request()->routeIs('manager.reports.*') ? 'active' : '' }}">

                    <i class="bi bi-bar-chart"></i>
                    Reports

                </a>


            {{-- TECHNICIAN NAVIGATION --}}
            @elseif(auth()->user()->role === 'technician')

                <a href="{{ route('technician.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('technician.dashboard') ? 'active' : '' }}">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>

                <a href="{{ route('technician.dashboard') }}"
                   class="sidebar-link">

                    <i class="bi bi-tools"></i>
                    My Work Orders

                </a>

            @endif


            <!-- Sidebar Footer -->
            <div class="sidebar-footer">
                Service Request Management System
            </div>

        </aside>


        <!-- Page Content -->
        <main class="col-md-9 col-lg-10 srwms-main">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>
