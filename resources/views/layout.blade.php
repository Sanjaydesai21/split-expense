<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Split Expense Tracker</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f6f7fb;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        nav {
            background-color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d2d2d;
            text-decoration: none;
        }

        .nav-items {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-items li {
            list-style: none;
        }

        .nav-link,
        .logout-button {
            color: #2d2d2d;
            text-decoration: none;
            font-size: 1rem;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.4rem 0.6rem;
            transition: color 0.3s, background 0.3s;
        }

        .nav-link:hover,
        .logout-button:hover {
            color: #fff;
            background-color: #007BFF;
            border-radius: 4px;
        }

        .welcome-text {
            font-size: 1rem;
            font-weight: 500;
            color: #444;
        }

        main {
            flex: 1;
            padding: 2rem;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .nav-items {
                flex-direction: column;
                align-items: flex-start;
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <nav>
        <a class="navbar-brand" href="{{ url('/') }}">Split Expense Tracker</a>

        <ul class="nav-items">
            @auth
            <li class="welcome-text">Welcome, {{ Auth::user()->name }}</li>
            <li><a class="nav-link" href="{{ url('/groups') }}">Groups</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
            </li>
            @else
            <li><a class="nav-link" href="{{ route('login') }}">Login</a></li>
            <li><a class="nav-link" href="{{ route('register') }}">Register</a></li>
            @endauth
        </ul>
    </nav>

    <main>
        @yield('content')
    </main>
</body>

</html>