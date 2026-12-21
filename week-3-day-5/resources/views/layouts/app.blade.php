
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Blog')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
            line-height: 1.6;
        }

        header {
            background: #243b55;
            color: white;
            padding: 20px 8%;
        }

        header h2 {
            display: inline-block;
        }

        nav {
            float: right;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        h1, h2 {
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            background: #243b55;
            color: white;
            padding: 9px 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            margin: 5px 3px;
        }

        .btn-danger {
            background: #d9534f;
        }

        .btn-edit {
            background: #2878a5;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            margin: 7px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        label {
            font-weight: bold;
        }

        .error {
            color: #d9534f;
            font-size: 14px;
            margin-top: -10px;
            margin-bottom: 12px;
        }

        .success {
            background: #dff0d8;
            color: #3c763d;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .post-content {
            white-space: pre-line;
            margin: 15px 0;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        @media (max-width: 600px) {
            header h2, nav {
                float: none;
                display: block;
            }

            nav {
                margin-top: 10px;
            }

            nav a {
                margin-left: 0;
                margin-right: 15px;
            }
        }
    </style>
</head>
<body>

    <header>
        <h2>My Laravel Blog</h2>

        <nav>
            <a href="{{ route('posts.index') }}">Home</a>
            <a href="{{ route('posts.create') }}">Create Post</a>
        </nav>
    </header>

    <main class="container">

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        <p>Laravel Blog CRUD Application</p>
    </footer>

</body>
</html>
