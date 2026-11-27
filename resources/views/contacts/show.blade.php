<!DOCTYPE html>
<html>
<head>
    <title>Contact Details</title>
</head>
<body>
    <nav>
        <a href="/students">Students</a> |
        <a href="/courses">Courses</a> |
        <a href="/contacts">Contacts</a>
    </nav>
    <hr>

    <h1>Contact Details</h1>

    <p><strong>ID:</strong> {{ $contact->id }}</p>
    <p><strong>Name:</strong> {{ $contact->name }}</p>
    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Created:</strong> {{ $contact->created_at }}</p>
    <p><strong>Updated:</strong> {{ $contact->updated_at }}</p>

    <a href="/contacts/{{ $contact->id }}/edit">Edit Contact</a>
    <br>
    <a href="/contacts">Back to Contacts</a>
</body>
</html>
