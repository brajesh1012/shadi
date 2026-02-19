<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Bairagi Vaishnav Samaj</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-size: 14px;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #1e293b;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar .nav-link:hover {
            background: #334155;
            color: #fff;
        }

        .sidebar .nav-link.active {
            background: #2563eb;
            color: #fff !important;
        }

        .submenu a {
            font-size: 13px;
            padding-left: 30px !important;
        }

        .content-area {
            flex: 1;
            padding: 20px;
        }

        .transition-icon {
            transition: transform 0.3s ease;
        }

        .rotate {
            transform: rotate(180deg);
        }

        .navbar-brand {
            font-weight: 600;
        }
    </style>
</head>
<body>

@php
    $isMasterOpen = request()->routeIs(
		'admin.gotra.*',
		'admin.education.*',
		'admin.occupation.*',
		'admin.state.*',
		'admin.city.*'
	);
@endphp

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-3">
    <div class="container-fluid">

        <!-- Logo Left -->
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            BVS Admin
        </a>

        <!-- Profile Dropdown Right -->
        <div class="dropdown ms-auto">
            <a class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
               href="#"
               role="button"
               data-bs-toggle="dropdown">

                <i class="bi bi-person-circle fs-5 me-2"></i>
                {{ auth()->guard('admin')->user()->name ?? 'Admin' }}
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li>
                    <a class="dropdown-item" href="{{ route('admin.profile') }}">
                        <i class="bi bi-person me-2"></i> My Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</nav>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar p-3">

        <ul class="nav flex-column">

            <!-- Dashboard -->
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <!-- Master Menu -->
            <li class="nav-item">

                <a class="nav-link d-flex justify-content-between align-items-center {{ $isMasterOpen ? 'active' : '' }}"
                   data-bs-toggle="collapse"
                   href="#masterMenu"
                   role="button"
                   aria-expanded="{{ $isMasterOpen ? 'true' : 'false' }}">

                    <span>
                        <i class="bi bi-collection me-2"></i> Master
                    </span>

                    <i class="bi bi-chevron-down transition-icon {{ $isMasterOpen ? 'rotate' : '' }}"></i>
                </a>

                <div class="collapse submenu {{ $isMasterOpen ? 'show' : '' }}" id="masterMenu">

                    <a href="{{ route('admin.gotra.index') }}"
                       class="nav-link {{ request()->routeIs('admin.gotra.*') ? 'active' : '' }}">
                        Gotra
                    </a>

                   <a href="{{ route('admin.education.index') }}"
					   class="nav-link {{ request()->routeIs('admin.education.*') ? 'active' : '' }}">
						Education
					</a>

                    <a href="{{ route('admin.occupation.index') }}"
					   class="nav-link {{ request()->routeIs('admin.occupation.*') ? 'active' : '' }}">
						Occupation
					</a>
					
					<a href="{{ route('admin.state.index') }}"
					   class="nav-link {{ request()->routeIs('admin.state.*') ? 'active' : '' }}">
						State
					</a>
					
					<a href="{{ route('admin.city.index') }}"
					   class="nav-link {{ request()->routeIs('admin.city.*') ? 'active' : '' }}">
						City
					</a>

                </div>
            </li>

            <!-- Profiles -->
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-people me-2"></i> Manage Profiles
                </a>
            </li>

            <!-- Interests -->
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-heart me-2"></i> Interests
                </a>
            </li>

        </ul>

    </div>

    <!-- Main Content -->
    <div class="content-area bg-light">
        @yield('content')
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
