<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes</title>
</head>
<body>
    <h4>Welcome to notes</h4>
<!-- 
    <form action="/addNotes" method="POST">
        @csrf
        <div>
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div>
            <label for="content">Content:</label>
            <textarea id="content" name="content" required></textarea>
        </div>
        <button type="submit">Add Note</button>

    </form>

    <h2>Notes List</h2>
    <ul>
        @foreach($notes as $note)
            <li>
                
                {{ $note->title }}
                {{ $note->content }}
                <p><a href="/edit-note/{{$note->id}}">Edit</a></p>
                <form action="/delete-note/{{$note->id}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button>Delete </button>
                </form>

            </li>
        @endforeach
    </ul> -->


</body>
</html>