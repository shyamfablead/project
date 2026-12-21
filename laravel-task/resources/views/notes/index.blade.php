<!DOCTYPE html>
<html>
<head>
    <title>Notes Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }

        h1 {
            text-align: center;
        }

        .note {
            background: white;
            padding: 20px;
            margin: 15px auto;
            max-width: 600px;
            border-radius: 8px;
        }

        .category {
            color: green;
        }
    </style>
</head>
<body>

    <h1>My Notes Management System</h1>

    @forelse($notes as $note)

        <div class="note">

            <h2>{{ $note->title }}</h2>

            <p>{{ $note->description }}</p>

            <p class="category">
                Category:
                {{ $note->category->name ?? 'No Category' }}
            </p>

            <p>
                Status:
                {{ $note->is_completed ? 'Completed' : 'Pending' }}
            </p>

        </div>

    @empty

        <h3 style="text-align:center">
            No notes found!
        </h3>

    @endforelse

</body>
</html>
