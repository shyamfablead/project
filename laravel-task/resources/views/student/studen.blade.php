

<!DOCTYPE html>

<html>
<head>
    <title>Student Management</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>

<body>

<header>
    <h1>Student Management</h1>
</header>

<div class="container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="{{ route('studen.menu.home') }}">Home</a>
        <a href="{{ route('studen.menu.details') }}">Students</a>
        <a href="{{ route('studen.menu.subject') }}">Teacher</a>
    </aside>

    <!-- Main Content -->
    <main class="content">

        
        
         @yield('content')

    </main>

</div>

</body>
</html>