<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h1>Edit Student</h1>

<form action="{{ route('students.update', $student->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <label>Name:</label>

    <input type="text" name="name"
           value="{{ old('name', $student->name) }}">

    @error('name')
        <p>{{ $message }}</p>
    @enderror

    <br><br>

    <label>Email:</label>

    <input type="email" name="email"
           value="{{ old('email', $student->email) }}">

    @error('email')
        <p>{{ $message }}</p>
    @enderror

    <br><br>

    <label>Age:</label>

    <input type="number" name="age"
           value="{{ old('age', $student->age) }}">

    @error('age')
        <p>{{ $message }}</p>
    @enderror

    <br><br>

    <button type="submit">Update Student</button>

</form>

<a href="{{ route('students.index') }}">Back</a>

</body>
</html>