<!DOCTYPE html>
<html>
<head>
    <title>Notes Module</title>
</head>
<body>

    <h1>My Notes Application</h1>

    <a href="{{ route('notes.index') }}">All Notes</a>
    <br><br>

    <a href="{{ route('notes.create') }}">Create Note</a>
    <br><br>

    <a href="{{ route('notes.show', 1) }}">View Note 1</a>
    <br><br>

    <a href="{{ route('notes.edit', 1) }}">Edit Note 1</a>
    <br><br>

    <a href="{{ route('student.profile') }}">Student Profile</a>

</body>
</html>
