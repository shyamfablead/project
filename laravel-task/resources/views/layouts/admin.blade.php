
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        header {
            background: #222;
            color: white;
            padding: 15px;
        }

        .container {
            display: flex;
            min-height: 80vh;
        }

        aside {
            width: 200px;
            background: #333;
            padding: 20px;
        }

        aside a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 0;
        }

        main {
            flex: 1;
            padding: 25px;
        }

        .note {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

    <header>
        <h2>My Admin Panel</h2>
        <p>Welcome, Admin</p>
    </header>

    <div class="container">

        <aside>
            <h3 style="color:white">Menu</h3>

            <a href="{{ route('admin.notes.index') }}">Notes</a>
            <a href="#">Dashboard</a>
            <a href="{{ route('admin.notes.user') }}">Users</a>
            <a href="#">Settings</a>
        </aside>

        <main>
            @yield('content')
        </main>

    </div>

    <footer>
        <p>Copyright 2026</p>
    </footer>

</body>
</html>
