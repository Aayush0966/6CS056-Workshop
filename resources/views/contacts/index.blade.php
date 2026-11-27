<!DOCTYPE html>
<html>
<head>
    <title>Contacts</title>
</head>
<body>
    <nav>
        <a href="/students">Students</a> |
        <a href="/courses">Courses</a> |
        <a href="/contacts">Contacts</a>
    </nav>
    <hr>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <h1>Contacts</h1>

    <a href="/contacts/create">Create Contact</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $contact)
                <tr>
                    <td>{{ $contact->id }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>
                        <a href="/contacts/{{ $contact->id }}">View</a>
                        <a href="/contacts/{{ $contact->id }}/edit">Edit</a>

                        <form action="/contacts/{{ $contact->id }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No contacts found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
