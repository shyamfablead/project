<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
</head>
<body>

<h1>Student Management System</h1>

<a href="{{ route('students.create') }}">
    Add New Student
</a>

@if(session('success'))
    <p style="color: green">
        {{ session('success') }}
    </p>
@endif

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Action</th>
    </tr>

    @forelse($students as $student)

    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->age }}</td>

        <td>

            <a href="{{ route('students.show', $student->id) }}">
                View
            </a>

            <a href="{{ route('students.edit', $student->id) }}">
                Edit
            </a>

            <form action="{{ route('students.destroy', $student->id) }}"
                  method="POST">

                @csrf
                @method('DELETE')

                <button type="submit">Delete</button>

            </form>

        </td>
    </tr>

    @empty

    <tr>
        <td colspan="5">No students found.</td>
    </tr>

    @endforelse

</table>

</body>
</html>