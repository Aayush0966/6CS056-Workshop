<!DOCTYPE html>
<html>
<head>
    <title>Edit Contact</title>
</head>
<body>
    <nav>
        <a href="/students">Students</a> |
        <a href="/courses">Courses</a> |
        <a href="/contacts">Contacts</a>
    </nav>
    <hr>

    <h1>Edit Contact</h1>

    @if($errors->any())
        <div>
            <h3>Please fix the following errors:</h3>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/contacts/{{ $contact->id }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $contact->name) }}">
        </div>
        <br>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $contact->email) }}">
        </div>
        <br>

        <button type="submit">Update Contact</button>
    </form>

    <br>
    <a href="/contacts">Back to Contacts</a>
</body>
</html>
