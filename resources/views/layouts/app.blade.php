<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lead Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-brand {
            font-weight: bold;
        }
        .nav-link.active {
            font-weight: bold;
            background-color: rgba(255,255,255,0.1);
            border-radius: 0.375rem;
        }
        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #f8f9fa;
        }
        .content {
            min-height: calc(100vh - 56px);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-chart-line me-2"></i>Lead Management
            </a>
            <div class="navbar-nav ms-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active text-primary' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('main-leads.*') ? 'active text-primary' : '' }}" href="{{ route('main-leads.index') }}">
                        <i class="fas fa-users me-2"></i>Main Leads
                    </a>
                    <a class="nav-link {{ request()->routeIs('converted-bookings.*') ? 'active text-primary' : '' }}" href="{{ route('converted-bookings.index') }}">
                        <i class="fas fa-calendar-check me-2"></i>Converted Bookings
                    </a>
                    <a class="nav-link {{ request()->routeIs('arrival-dates.*') ? 'active text-primary' : '' }}" href="{{ route('arrival-dates.index') }}">
                        <i class="fas fa-plane me-2"></i>Arrival Dates
                    </a>
                    <a class="nav-link {{ request()->routeIs('dead-leads.*') ? 'active text-primary' : '' }}" href="{{ route('dead-leads.index') }}">
                        <i class="fas fa-ban me-2"></i>Dead Leads
                    </a>
                    @if(auth()->user()->is_admin)
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active text-primary' : '' }}" href="{{ route('users.index') }}">
                        <i class="fas fa-users-cog me-2"></i>User Management
                    </a>
                    @endif
                </nav>
            </div>

            <!-- Main content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="container-fluid py-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmAction(message) {
            return confirm(message || 'Are you sure?');
        }
    </script>
</body>
</html>