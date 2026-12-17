
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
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
