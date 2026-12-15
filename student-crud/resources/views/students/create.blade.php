<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h1>Add New Student</h1>

<form action="{{ route('students.store') }}" method="POST">

    @csrf

    <label>Name:</label>
    <input type="text" name="name"
           value="{{ old('name') }}">
    @error('name')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <label>Email:</label>
    <input type="email" name="email"
           value="{{ old('email') }}">
    @error('email')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <label>Age:</label>
    <input type="number" name="age"
           value="{{ old('age') }}">
    @error('age')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <button type="submit">Save Student</button>

</form>

<a href="{{ route('students.index') }}">Back</a>

</body>
</html>