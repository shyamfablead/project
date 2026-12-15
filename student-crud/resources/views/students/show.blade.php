<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

<h1>Student Details</h1>

<p>ID: {{ $student->id }}</p>

<p>Name: {{ $student->name }}</p>

<p>Email: {{ $student->email }}</p>

<p>Age: {{ $student->age }}</p>

<a href="{{ route('students.index') }}">
    Back to Students
</a>

</body>
</html>