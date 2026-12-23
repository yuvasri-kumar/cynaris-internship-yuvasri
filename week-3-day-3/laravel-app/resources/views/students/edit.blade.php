
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 40px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #ffc107;
            color: black;
            padding: 10px 18px;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Edit Student</h1>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name"
               value="{{ old('name', $student->name) }}" required>

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email', $student->email) }}" required>

        <label>Phone</label>
        <input type="text" name="phone"
               value="{{ old('phone', $student->phone) }}">

        <label>Course</label>
        <input type="text" name="course"
               value="{{ old('course', $student->course) }}" required>

        <button type="submit">Update Student</button>
    </form>

    <br>

    <a href="{{ route('students.index') }}">Back to Students</a>

</div>

</body>
</html>
