
<!DOCTYPE html>
<html lang="en">

<head>

    <title>Create Note</title>

    <link rel="stylesheet" href="{{ asset('css/notes.css') }}">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

    <div class="container">

        <div class="note-card">

            <h1>Create New Note</h1>

            <p class="subtitle">
                Add your important notes here.
            </p>

            @if(session('success'))

                <div class="success-message">
                    {{ session('success') }}
                </div>

            @endif

            <form action="{{ route('notes.store') }}" method="POST" id="noteForm">

                <div class="form-group">

                    <label for="title">Note Title</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Enter note title"
                    >

                    @error('title')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="description">Description</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        maxlength="500"
                        placeholder="Write your note here..."
                    >{{ old('description') }}</textarea>

                    <!-- jQuery Character Counter -->
                    <p id="charCount" class="counter">
                        0 / 500 characters
                    </p>

                    @error('description')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>

                <button type="submit" class="submit-btn">
                    Save Note
                </button>

            </form>

        </div>

    </div>

    <script>

        $(document).ready(function () {

            $('#description').on('input', function () {

                let totalCharacters = $(this).val().length;

                $('#charCount').text(
                    totalCharacters + ' / 500 characters'
                );

                if (totalCharacters > 450) {

                    $('#charCount').addClass('limit-warning');

                } else {

                    $('#charCount').removeClass('limit-warning');

                }

            });

            $('#description').trigger('input');

        });

    </script>

</body>

</html>
