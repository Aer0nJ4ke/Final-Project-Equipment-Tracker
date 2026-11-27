<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Employee Dashboard') - E-Tracker</title>

    <link rel="stylesheet" href="{{ asset('css/user.css') }}">

    @yield('page-css')
</head>

<body>

    <!-- Employee Navigation -->
    <nav class="top-navbar">

        <a href="{{ route('dashboard') }}" class="brand">
            E-Tracker
        </a>

        <details class="user-dropdown">

            <summary>
                <span>👤</span>
                {{ auth()->user()->name ?? 'Employee' }}
                <span>▾</span>
            </summary>

            <div class="dropdown-menu">

                <a href="{{ route('user.status') }}">
                    My Status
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

    </nav>

    <!-- Main Content -->
    <div class="main">
        <main class="content">
            @yield('content')
        </main>
    </div>

</body>

</html>
