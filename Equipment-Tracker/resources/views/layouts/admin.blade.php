<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/forms.css') }}">

    @yield('page-css')

    <title>@yield('title', 'Admin Dashboard') - E-Tracker</title>

</head>

<body>

    <!-- Top Navigation -->
    <nav class="top-navbar">

        <a href="{{ route('admin.dashboard') }}" class="brand">
            E-Tracker
        </a>

        <div class="nav-links">

            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.employees.index') }}"
                class="{{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                Employees List
            </a>

            <!-- Administrator Dropdown -->
            <details class="admin-dropdown">

                <summary>
                    <span>👤</span>
                    {{ auth()->user()->name ?? 'Administrator' }}
                    <span>▾</span>
                </summary>

                <div class="dropdown-menu">

                    <a href="{{ route('admin.list') }}">
                        Admin List
                    </a>

                    <div class="dropdown-divider"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit">
                            Logout
                        </button>
                    </form>

                </div>

            </details>

        </div>

    </nav>

    <!-- Main Content -->
    <div class="main">

        <main class="content">
            @yield('content')
        </main>

    </div>

</body>

</html>
