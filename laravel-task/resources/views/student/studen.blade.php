

<!DOCTYPE html>

<html>
<head>
    <title>Student Management</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
    }

    /* Header */
    header {
        background: #243447;
        color: white;
        padding: 20px;
    }

    header h1 {
        font-size: 26px;
    }

    /* Main Layout */
    .container {
        display: flex;
        min-height: 90vh;
    }

    /* Sidebar */
    .sidebar {
        width: 220px;
        background: #34495e;
        padding: 20px;
    }

    .sidebar a {
        display: block;
        color: white;
        text-decoration: none;
        padding: 12px;
        margin-bottom: 10px;
        border-radius: 5px;
    }

    .sidebar a:hover {
        background: #1abc9c;
    }

    /* Content */
    .content {
        flex: 1;
        padding: 30px;
    }

    .content h2 {
        margin-bottom: 20px;
    }

    /* Student Table */
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    th, td {
        padding: 14px;
        border: 1px solid #ddd;
        text-align: left;
    }

    th {
        background: #243447;
        color: white;
    }

    tr:hover {
        background: #f1f1f1;
    }
</style>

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