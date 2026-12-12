<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        header, footer {
            background: #333;
            color: white;
            padding: 15px;
            text-align: center;
        }

        nav {
            background: #555;
            padding: 10px;
            text-align: center;
        }

        nav a {
            color: white;
            margin: 10px;
            text-decoration: none;
        }

        main {
            padding: 25px;
            min-height: 300px;
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <header>
        <h1>Laravel Basics Project</h1>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Week 3 - Day 2 Laravel Task</p>
    </footer>

</body>
</html>